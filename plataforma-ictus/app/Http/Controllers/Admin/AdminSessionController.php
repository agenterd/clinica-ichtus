<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSessionController extends Controller
{
    public function keepAlive(Request $request): JsonResponse
    {
        $request->session()->forget('admin_tab_boot');
        $request->session()->put('admin_last_activity', now()->timestamp);

        return response()->json(['ok' => true]);
    }

    public function close(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true]);
    }
}
