<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware Role-Based Access Control.
 * Membatasi akses route hanya untuk peran tertentu.
 *
 * Contoh pemakaian di routes: ->middleware('role:dokter')
 * atau beberapa peran: ->middleware('role:dokter,staf_administrasi')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login -> arahkan ke halaman login.
        if (! $user) {
            return redirect()->route('login');
        }

        // Peran tidak diizinkan -> tolak akses (403).
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
