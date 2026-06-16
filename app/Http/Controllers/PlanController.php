<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlanController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Plans/Index', [
            'plans' => Plan::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'courses_limit' => 'required|integer',
            'description' => 'nullable',
            'benefits' => 'nullable|array',
        ]);

        if ($request->has('benefits') && is_array($request->benefits)) {
            $val['description'] = json_encode(array_values(array_filter($request->benefits)));
        }

        Plan::create($val);
        return back();
    }

    public function update(Request $request, Plan $plan)
    {
        $val = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'courses_limit' => 'required|integer',
            'description' => 'nullable',
            'benefits' => 'nullable|array',
        ]);

        if ($request->has('benefits') && is_array($request->benefits)) {
            $val['description'] = json_encode(array_values(array_filter($request->benefits)));
        }

        $plan->update($val);
        return back();
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return back();
    }
}
