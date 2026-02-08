<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckApprovalStatus
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->hasRole('guide') && $user->guide) {
            if ($user->guide->status === 'pending') {
                return redirect()->route('profile.awaiting.approval')
                    ->with('warning', 'Your guide profile is still pending admin approval.');
            }
        }

        if ($user->hasRole('agency') && $user->agency) {
            if ($user->agency->status === 'pending') {
                return redirect()->route('profile.awaiting.approval')
                    ->with('warning', 'Your agency profile is still pending admin approval.');
            }
        }

        return $next($request);
    }
}
