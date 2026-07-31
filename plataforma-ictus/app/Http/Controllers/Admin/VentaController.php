<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\View\View;

class VentaController extends Controller
{
    public function index(): View
    {
        $ventas = Venta::query()->orderByDesc('created_at')->paginate(25);

        return view('admin.ventas.index', compact('ventas'));
    }

    public function show(Venta $venta): View
    {
        return view('admin.ventas.show', compact('venta'));
    }
}
