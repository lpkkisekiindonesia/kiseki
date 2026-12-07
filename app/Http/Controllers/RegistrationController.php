<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('frontend.registrations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'program' => 'required|string',
            'message' => 'nullable|string',
            'g-recaptcha-response' => 'required'
        ], [
            'g-recaptcha-response.required' => 'Silakan centang kotak "I\'m not a robot" untuk verifikasi keamanan.'
        ]);

        // Verifikasi reCAPTCHA dengan Google API
        $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY', 'YOUR_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip()
        ]);

        if (!$response->json('success')) {
            return back()->withErrors(['captcha' => 'Verifikasi CAPTCHA gagal. Silakan coba lagi.'])->withInput();
        }

        $registration = Registration::create($request->only(['name', 'email', 'phone', 'program', 'message']));

        \App\Services\AdminNotificationService::notifyNewRegistration($registration);

        return redirect()->back()->with('success', 'Pendaftaran Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }
}
