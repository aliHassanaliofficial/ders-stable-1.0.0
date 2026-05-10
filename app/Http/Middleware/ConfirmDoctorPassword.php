<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class ConfirmDoctorPassword
{
    /**
     * Require the doctor to confirm their password before continuing.
     * Reads `_password` from the request body and validates it.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $doctor = Auth::user();

        if (! $request->filled('_password')) {
            return back()->withErrors([
                '_password' => 'Your password is required to perform this action.',
            ])->withInput();
        }

        if (! Hash::check($request->input('_password'), $doctor->password)) {
            return back()->withErrors([
                '_password' => 'The password you entered is incorrect.',
            ])->withInput();
        }

        return $next($request);
    }
}
