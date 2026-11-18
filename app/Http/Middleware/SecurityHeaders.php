<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ajoute des en-têtes de sécurité HTTP à chaque réponse web.
 *
 * La Content-Security-Policy (CSP) indique au navigateur les seules sources
 * autorisées. Ici : scripts et styles uniquement depuis notre propre serveur,
 * et AUCUN script « inline ». Même si une faille laissait passer un <script>,
 * le navigateur refuserait de l'exécuter : c'est la défense en profondeur.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $csp = implode(' ', [
            "default-src 'self';",
            "script-src 'self';",
            "style-src 'self';",
            "img-src 'self' data:;",
            "object-src 'none';",
            "base-uri 'self';",
            "form-action 'self';",
            "frame-ancestors 'none';",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        return $response;
    }
}