<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professional;
use App\Models\SpecialtyTopic;
use App\Models\SpecialtyYoutubeVideo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SpecialtyYoutubeVideoController extends Controller
{
    public function index()
    {
        $videos = SpecialtyYoutubeVideo::query()
            ->with(['topic.area', 'professional'])
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('admin.youtube-videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.youtube-videos.form', [
            'video' => new SpecialtyYoutubeVideo(['is_active' => true]),
            'topics' => $this->topicOptions(),
            'professionals' => $this->professionalOptions(),
        ]);
    }

    public function store(Request $request)
    {
        SpecialtyYoutubeVideo::create($this->validated($request));

        return redirect()->route('admin.youtube-videos.index')->with('status', 'Video agregado.');
    }

    public function edit(SpecialtyYoutubeVideo $youtubeVideo)
    {
        return view('admin.youtube-videos.form', [
            'video' => $youtubeVideo,
            'topics' => $this->topicOptions(),
            'professionals' => $this->professionalOptions(),
        ]);
    }

    public function update(Request $request, SpecialtyYoutubeVideo $youtubeVideo)
    {
        $youtubeVideo->update($this->validated($request, $youtubeVideo));

        return redirect()->route('admin.youtube-videos.index')->with('status', 'Video actualizado.');
    }

    public function destroy(SpecialtyYoutubeVideo $youtubeVideo)
    {
        $youtubeVideo->delete();

        return redirect()->route('admin.youtube-videos.index')->with('status', 'Video eliminado.');
    }

    /** @return array<int, string> */
    private function topicOptions(): array
    {
        $options = SpecialtyTopic::query()
            ->with('area')
            ->where('is_active', true)
            ->orderBy('specialty_area_id')
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(fn (SpecialtyTopic $t): array => [
                $t->id => ($t->area->title ?? '').' — '.$t->title,
            ])
            ->all();

        return ['' => '— Sin tema —'] + $options;
    }

    /** @return array<int, string> */
    private function professionalOptions(): array
    {
        return ['' => '— Ninguno —'] + Professional::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?SpecialtyYoutubeVideo $existing = null): array
    {
        $youtubeIdRule = Rule::unique('specialty_youtube_videos', 'youtube_id');
        if ($existing) {
            $youtubeIdRule = $youtubeIdRule->ignore($existing->id);
        }

        return $request->validate([
            'specialty_topic_id' => 'nullable|exists:specialty_topics,id',
            'professional_id' => 'nullable|exists:professionals,id',
            'youtube_id' => ['required', 'string', 'size:11', 'regex:/^[a-zA-Z0-9_-]+$/', $youtubeIdRule],
            'title' => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
            'specialty_topic_id' => $request->input('specialty_topic_id') ?: null,
            'professional_id' => $request->input('professional_id') ?: null,
        ];
    }
}
