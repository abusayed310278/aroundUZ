<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckProfileCompletion
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->hasRole('guide') || $user->hasRole('agency')) {

            if ($user->profile_completion_status === 'incomplete') {
                if (!$request->routeIs('profile.complete.*')) {
                    return redirect()->route('profile.complete.show')
                        ->with('warning', 'Please complete your profile to continue.');
                }
            }

            if ($user->profile_completion_status === 'profile_filled') {
                if (!$request->routeIs('profile.upload.*')) {
                    return redirect()->route('profile.upload.show')
                        ->with('warning', 'Please upload your photos to complete registration.');
                }
            }

            if ($user->profile_completion_status === 'pending_approval') {
                if (!$request->routeIs('profile.awaiting.*')) {
                    return redirect()->route('profile.awaiting.approval')
                        ->with('info', 'Your profile is awaiting admin approval.');
                }
            }
        }

        return $next($request);
    }
}
