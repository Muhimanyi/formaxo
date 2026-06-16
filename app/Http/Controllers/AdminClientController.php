<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Formation;
use App\Models\Plan;
use App\Notifications\FormationUnlockedNotification;
use App\Notifications\PlanUpdatedNotification;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminClientController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Clients/Index', [
            'clients' => Client::with(['plan', 'formations'])->latest()->get(),
            'plans' => Plan::all(),
            'allFormations' => Formation::select('id', 'title')->get(), // Pour le menu déroulant
        ]);
    }

    public function assignFormation(Request $request, Client $client)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id'
        ]);

        $formation = Formation::find($request->formation_id);
        $client->formations()->syncWithoutDetaching([
            $formation->id => ['payment_method' => 'manual'],
        ]);
        $client->notify(new FormationUnlockedNotification($formation));

        return back()->with('message', 'Formation débloquée pour ce client !');
    }

    public function removeFormation(Client $client, Formation $formation)
    {
        $client->formations()->detach($formation->id);
        return back()->with('message', 'Accès retiré.');
    }

    public function updatePlan(Request $request, Client $client)
    {
        $request->validate([
            'plan_id' => 'nullable|exists:plans,id'
        ]);

        $client->plan_id = $request->plan_id;
        $client->save();

        if ($request->plan_id) {
            $client->notify(new PlanUpdatedNotification());
        }

        return back();
    }
}
