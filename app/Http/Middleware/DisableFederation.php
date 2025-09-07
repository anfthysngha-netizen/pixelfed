<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DisableFederation
{
    /**
     * Handle an incoming request.
     * Block all federation-related requests in centralized mode.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // List of federation-related routes to block
        $federationRoutes = [
            'f/inbox',
            'users/*/inbox',
            'users/*/outbox',
            'users/*/followers',
            'users/*/following',
            '.well-known/webfinger',
            '.well-known/nodeinfo',
            '.well-known/host-meta',
            'api/nodeinfo/2.0.json',
        ];

        $currentPath = $request->path();
        
        // Check if current request matches any federation route
        foreach ($federationRoutes as $route) {
            if (fnmatch($route, $currentPath)) {
                return response()->json([
                    'error' => 'Federation disabled',
                    'message' => 'This instance operates in centralized mode only'
                ], 404);
            }
        }

        // Also block requests with ActivityPub content types
        $contentType = $request->header('Content-Type');
        $accept = $request->header('Accept');
        
        $activityPubTypes = [
            'application/activity+json',
            'application/ld+json',
            'application/json; profile="https://www.w3.org/ns/activitystreams"'
        ];

        foreach ($activityPubTypes as $type) {
            if (str_contains($contentType, $type) || str_contains($accept, $type)) {
                return response()->json([
                    'error' => 'Federation disabled',
                    'message' => 'ActivityPub not supported in centralized mode'
                ], 404);
            }
        }

        return $next($request);
    }
}