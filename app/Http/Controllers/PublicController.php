<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Plan;
use App\Models\Formation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Pagination\Paginator;

class PublicController extends Controller
{
    public function welcome()
    {
        $latestFormations = \App\Models\Formation::latest()->limit(10)->get()->map(function ($f) {
            $f->image_url = $f->image
                ? (str_starts_with($f->image, 'uploads/') ? asset($f->image) : url('media/' . $f->image))
                : null;
            return $f;
        });

        return Inertia::render('Welcome', [
            'plans' => \App\Models\Plan::all(),
            'categories' => \App\Models\Category::all(),
            'latestFormations' => $latestFormations,
        ]);
    }

    public function vip()
    {
        return Inertia::render('VIP', [
            'plans' => \App\Models\Plan::all(),
        ]);
    }

    public function contact()
    {
        return Inertia::render('Contact');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        ContactMessage::create($validated);

        return back()->with('message', 'Message envoyé avec succès !');
    }
}
