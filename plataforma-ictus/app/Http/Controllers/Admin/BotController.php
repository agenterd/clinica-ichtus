<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bot;
use App\Services\BotAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BotController extends Controller
{
    public function index()
    {
        $entries = Bot::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.bot.index', compact('entries'));
    }

    public function create()
    {
        return view('admin.bot.form', ['bot' => new Bot(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        Bot::query()->create($this->validated($request));

        return redirect()->route('admin.bot.index')->with('status', 'Respuesta del bot agregada.');
    }

    public function edit(Bot $bot)
    {
        return view('admin.bot.form', compact('bot'));
    }

    public function update(Request $request, Bot $bot)
    {
        $bot->update($this->validated($request));

        return redirect()->route('admin.bot.index')->with('status', 'Respuesta del bot actualizada.');
    }

    public function destroy(Bot $bot)
    {
        $bot->delete();

        return redirect()->route('admin.bot.index')->with('status', 'Respuesta del bot eliminada.');
    }

    public function ask(Request $request, BotAssistant $assistant): JsonResponse
    {
        $query = trim((string) $request->input('q', ''));

        $match = $assistant->findBestMatch($query);

        if ($match) {
            return response()->json([
                'ok' => true,
                'matched' => true,
                'question' => $match->question,
                'answer' => $match->answer,
            ]);
        }

        return response()->json([
            'ok' => true,
            'matched' => false,
            'answer' => 'No encontré una guía exacta para eso. Prueba con otra palabra clave o elige una pregunta sugerida abajo. También puedes editar las respuestas en **Ayuda del bot**.',
            'suggestions' => $assistant->suggestions(6)->pluck('question'),
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:10000',
            'keywords' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}
