<?php

namespace App\Http\Middleware;

use App\Models\VisitorLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class LogVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ne log que les pages publiques, pas les requêtes Inertia internes
        // ni les assets, ni l'admin
        $path = $request->path();

        $publicPrefixes = ['/', 'formations', 'Client/login', 'Client/register', 'contact'];

        $shouldLog = $path === '/'
            || str_starts_with($path, 'formations')
            || str_starts_with($path, 'contact')
            || str_starts_with($path, 'Client/login')
            || str_starts_with($path, 'Client/register');

        if ($shouldLog && !$request->ajax() && !$request->inertia()) {
            $ip = $request->ip();
            $sixHoursAgo = now()->subHours(6);

            $existing = VisitorLog::where('ip_address', $ip)
                ->where('visited_at', '>=', $sixHoursAgo)
                ->first();

            if ($existing) {
                $existing->update(['visited_at' => now()]);
            } else {
                $geo = ['country' => null, 'city' => null];
                try {
                    $response = Http::timeout(2)->get("http://ip-api.com/json/{$ip}?fields=country,city");
                    if ($response->successful()) {
                        $geo = $response->json();
                    }
                } catch (\Exception) {
                    // Timeout ou échec — on ignore
                }

                VisitorLog::create([
                    'ip_address' => $ip,
                    'country' => $geo['country'] ?? null,
                    'city' => $geo['city'] ?? null,
                    'user_agent' => $request->userAgent(),
                    'page_url' => $request->fullUrl(),
                    'visited_at' => now(),
                ]);
            }
        }

        return $next($request);
    }
}
