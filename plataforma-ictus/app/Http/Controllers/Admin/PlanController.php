<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $plans = Plan::query()->orderBy('sort_order')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.form', ['plan' => new Plan(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $data['image_path'] = $this->storeSiteImage($request->file('image'), 'planes') ?? $data['image_path'] ?? null;
        Plan::create($data);

        return redirect()->route('admin.planes.index')->with('status', 'Plan agregado.');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $data = $this->validated($request);
        if ($path = $this->storeSiteImage($request->file('image'), 'planes')) {
            $data['image_path'] = $path;
        }
        $plan->update($data);

        return redirect()->route('admin.planes.index')->with('status', 'Plan actualizado.');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();

        return redirect()->route('admin.planes.index')->with('status', 'Plan eliminado.');
    }

    private function validated(Request $request): array
    {
        $includes = array_values(array_filter(array_map('trim', explode("\n", $request->input('includes_text', '')))));

        return $request->validate([
            'slug' => 'nullable|string|max:120',
            'title' => 'required|string|max:180',
            'badge' => 'nullable|string|max:80',
            'doctor_name' => 'nullable|string|max:120',
            'price_label' => 'nullable|string|max:80',
            'price_amount' => 'nullable|string|max:80',
            'image_path' => 'nullable|string|max:255',
            'flow_plan_id' => 'nullable|string|max:120',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'includes' => $includes,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}
