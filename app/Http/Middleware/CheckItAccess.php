<?php

namespace App\Http\Middleware;

use App\Http\Controllers\LoginController;
use App\Support\AppErrorLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckItAccess
{
    /**
     * Batasi akses halaman IT hanya untuk NIP whitelist yang masih aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (
            !$user
            || !LoginController::isItAdmin($user->nip)
            || !is_null($user->delete_at)
        ) {
            abort(403, 'Anda tidak memiliki akses ke halaman log IT.');
        }

        return $next($request);
    }
}
