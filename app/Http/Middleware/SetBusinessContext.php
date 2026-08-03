<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Loads the authenticated business owner's business into request context
 * and shares it with all views so controllers and views can access it easily.
 */
class SetBusinessContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isBusinessOwner()) {
            $business = $user->ownedBusiness()->with(['loyaltyProgram', 'primaryBranch', 'plan'])->first();

            if ($business) {
                $request->merge(['_business' => $business]);
                View::share('currentBusiness', $business);
                app()->instance('currentBusiness', $business);
            }
        }

        return $next($request);
    }
}
