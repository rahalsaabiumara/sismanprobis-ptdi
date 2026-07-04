<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDocumentPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission, ?string $category = null): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Get category from route if not provided
        if (!$category) {
            $category = $request->route('category');
        }

        // Check permission
        if ($permission === 'read') {
            if (!$category || !$user->canRead($category)) {
                abort(403, 'Anda tidak memiliki akses untuk membaca dokumen ini.');
            }
        } elseif ($permission === 'manage') {
            if (!$category || !$user->canManage($category)) {
                abort(403, 'Anda tidak memiliki akses untuk mengelola dokumen ini.');
            }
        }

        return $next($request);
    }
}
