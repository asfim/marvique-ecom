<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TrackUtmTags
{
    public function handle(Request $request, Closure $next)
    {
        // URL-এ utm_source বা utm_campaign থাকলে সেটা সেশনে সেভ করে নেবে
        if ($request->hasAny(['utm_source', 'utm_campaign'])) {
            session([
                'utm_source'   => $request->query('utm_source'),
                'utm_medium'   => $request->query('utm_medium'),
                'utm_campaign' => $request->query('utm_campaign'),
                'utm_content'  => $request->query('utm_content'),
            ]);
        }
        return $next($request);
    }
}