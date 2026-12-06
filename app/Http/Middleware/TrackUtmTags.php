<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackUtmTags
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->hasAny(['utm_source', 'utm_campaign'])) {
            session([
                'utm_source' => $request->query('utm_source'),
                'utm_medium' => $request->query('utm_medium'),
                'utm_campaign' => $request->query('utm_campaign'),
                'utm_content' => $request->query('utm_content'),
            ]);
        }

        return $next($request);
    }
}
