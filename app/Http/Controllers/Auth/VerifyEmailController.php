<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // If the email is already verified, redirect to frontend
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->to(config('app.frontend_url') . '/homeuser?verified=1');
        }

        // Mark the email as verified
        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
            Mail::to($request->user()->email)->send(new WelcomeMail($request->user()->email));
        }

        // After verification, redirect to frontend (React app)
        return redirect()->to(config('app.frontend_url') . '/homeuser?verified=1');
    }
}
