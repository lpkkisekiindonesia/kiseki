<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Jangan lacak kunjungan ke halaman admin, login/auth, switch bahasa, atau sitemap
            if ($request->is('admin*') || $request->is('login') || $request->is('logout') || $request->is('lang/*') || $request->is('sitemap.xml')) {
                return $next($request);
            }

            $ip = $request->ip() ?? '127.0.0.1';
            $date = today()->toDateString();

            $visitor = \App\Models\Visitor::firstOrCreate(
                ['ip_address' => $ip, 'visit_date' => $date]
            );
            
            if (!$visitor->wasRecentlyCreated) {
                $visitor->increment('hits');
            }
        } catch (\Throwable $e) {
            // Lacak error ke log tanpa mengganggu pengalaman pengunjung website
            report($e);
        }

        return $next($request);
    }
}
