<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Treat every API request as a JSON request.
 *
 * Without this, a client that sends no Accept header gets a redirect attempt to
 * a web login route that this API does not have, which surfaces as a 500. With
 * it, Laravel answers 401 for unauthenticated calls and always renders errors
 * as JSON.
 */
class ForceJsonRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
