<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserExists
{
  public function handle(Request $request, Closure $next)
  {
    if (Auth::id() && !Auth::user()) {
      Auth::logout();
      $request->session()->invalidate();
      return redirect()->route('login')->with('error', 'Account not found.');
    }

    return $next($request);
  }
}
