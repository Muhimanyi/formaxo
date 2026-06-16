<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientLoginLog;
use App\Models\Formation;
use App\Models\VisitorLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFormations = Formation::count();
        $totalClients = Client::count();
        $totalVisitors = VisitorLog::count();

        // Connexions journalières sur les 30 derniers jours
        $dailyLogins = ClientLoginLog::where('logged_in_at', '>=', Carbon::now()->subDays(30))
            ->select(DB::raw('DATE(logged_in_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date')
            ->toArray();

        // Remplir les jours sans connexion avec 0
        $loginChart = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $loginChart[] = [
                'date' => $date,
                'count' => (int) ($dailyLogins[$date]['count'] ?? 0),
            ];
        }

        // Formations payées manuellement (avec infos client)
        $manualPayments = DB::table('client_formation')
            ->join('clients', 'client_formation.client_id', '=', 'clients.id')
            ->join('formations', 'client_formation.formation_id', '=', 'formations.id')
            ->where('client_formation.payment_method', 'manual')
            ->select(
                'client_formation.created_at as paid_at',
                'clients.full_name',
                'clients.email',
                'formations.title as formation_title',
                'formations.price'
            )
            ->orderBy('client_formation.created_at', 'desc')
            ->limit(50)
            ->get();

        return Inertia::render('Dashboard', [
            'totalFormations' => $totalFormations,
            'totalClients' => $totalClients,
            'totalVisitors' => $totalVisitors,
            'loginChart' => $loginChart,
            'manualPayments' => $manualPayments,
        ]);
    }
}
