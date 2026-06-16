<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use App\Models\Category;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Inertia\Inertia;

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::with(['chapters' => function ($q) {
            $q->orderBy('order', 'asc');
        }])->latest()->get()->map(function ($f) {
            $f->image_url = $f->image
                ? (str_starts_with($f->image, 'uploads/') ? asset($f->image) : url('media/' . $f->image))
                : null;
            return $f;
        });

        return Inertia::render('Admin/Formations/Index', [
            'formations' => $formations,
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'price' => 'required|numeric',
            'category' => 'required', // C'est le NOM de la catégorie
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        // Slug Unique
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Formation::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        // Image
        $imagePath = null;
        if ($request->hasFile('image')) {
            $fileName = $slug . '-' . time() . '.' . $request->file('image')->getClientOriginalExtension();
            File::ensureDirectoryExists(public_path('uploads/formations'));
            $request->file('image')->move(public_path('uploads/formations'), $fileName);
            $imagePath = 'uploads/formations/' . $fileName;
        }

        $formation = Formation::create(array_merge($validated, [
            'slug' => $slug,
            'image' => $imagePath
        ]));

        if ($request->has('chapters')) {
            foreach ($request->chapters as $index => $chapter) {
                $formation->chapters()->create([
                    'title' => $chapter['title'],
                    'description' => $chapter['description'],
                    'order' => $index
                ]);
            }
        }
        return back()->with('success', 'Formation créée !');
    }

    public function update(Request $request, $id)
    {
        $formation = Formation::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'price' => 'required|numeric',
            'category' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $formation->image;
        if ($request->hasFile('image')) {
            $fileName = $formation->slug . '-' . time() . '.' . $request->file('image')->getClientOriginalExtension();
            File::ensureDirectoryExists(public_path('uploads/formations'));
            $request->file('image')->move(public_path('uploads/formations'), $fileName);
            $imagePath = 'uploads/formations/' . $fileName;
        }

        $formation->update([
            'title' => $request->title,
            'price' => $request->price,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        // Sync Chapters (Simple delete/re-create)
        $formation->chapters()->delete();
        if ($request->has('chapters')) {
            foreach ($request->chapters as $index => $chapter) {
                $formation->chapters()->create([
                    'title' => $chapter['title'],
                    'description' => $chapter['description'],
                    'order' => $index
                ]);
            }
        }

        return back()->with('success', 'Mise à jour réussie !');
    }

    public function show(Formation $formation)
    {
        $formation->load('chapters');

        $formation->image_url = $formation->image
            ? (str_starts_with($formation->image, 'uploads/') ? asset($formation->image) : url('media/' . $formation->image))
            : null;

        return Inertia::render('Formation', [
            'formation' => $formation,
        ]);
    }

    public function destroy($id)
    {
        Formation::findOrFail($id)->delete();
        return back();
    }
    public function catalogue(Request $request)
    {
        $query = \App\Models\Formation::query();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $formations = $query->latest()->paginate(9)->withQueryString();
        $formations->getCollection()->transform(function ($f) {
            $f->image_url = $f->image
                ? (str_starts_with($f->image, 'uploads/') ? asset($f->image) : url('media/' . $f->image))
                : null;
            return $f;
        });

        return Inertia::render('Catalogue', [
            'formations' => $formations,
            'categories' => \App\Models\Category::all(),
            'currentCategory' => $request->category,
        ]);
    }
}
