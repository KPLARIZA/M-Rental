<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetAppUrlFromRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $rootUrl = rtrim($request->getSchemeAndHttpHost().$request->getBaseUrl(), '/');

        if ($rootUrl !== '') {
            URL::forceRootUrl($rootUrl);
        }

        if ($request->secure()) {
            URL::forceScheme('https');
        }

        $basePath = $request->getBaseUrl();
        if ($basePath !== '' && $basePath !== '/') {
            config(['session.path' => $basePath]);
        }

        return $next($request);
    }
}
