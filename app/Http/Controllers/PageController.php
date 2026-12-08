<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Achievement;
use App\Models\Contact;
use App\Models\Testimonial;

class PageController extends Controller
{
    public function home()
    {
        $achievements = Achievement::latest()->take(3)->get();
        $galleries = Gallery::latest()->take(3)->get();
        Testimonial::ensureTableAndSeed();
        $testimonials = Testimonial::where('is_active', true)->orderBy('id', 'asc')->get();
        return view('frontend.home', compact('achievements', 'galleries', 'testimonials'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function teachers()
    {
        return view('frontend.teachers');
    }

    public function programs()
    {
        return view('frontend.programs');
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();
        return view('frontend.gallery', compact('galleries'));
    }

    public function showGallery($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('frontend.gallery_show', compact('gallery'));
    }

    public function achievements()
    {
        $achievements = Achievement::latest()->get();
        return view('frontend.achievements', compact('achievements'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function submitContact(Request $request)
    {
        // Honeypot check: bot yang mengisi field tersembunyi diabaikan secara halus
        if ($request->filled('website_url')) {
            return redirect()->back()->with('success', 'Pesan Anda telah berhasil dikirim!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000'
        ]);

        $contact = Contact::create($request->only(['name', 'email', 'subject', 'message']));

        \App\Services\AdminNotificationService::notifyNewContact($contact);

        return redirect()->back()->with('success', 'Pesan Anda telah berhasil dikirim!');
    }

    public function loker()
    {
        $lokers = \Illuminate\Support\Facades\Schema::hasTable('lokers')
            ? \App\Models\Loker::where('is_active', true)->latest()->get()
            : collect();
        return view('frontend.loker', compact('lokers'));
    }

    public function sitemap()
    {
        $articles = \App\Models\Article::orderBy('created_at', 'desc')->get();
        return response()->view('sitemap', [
            'articles' => $articles,
        ])->header('Content-Type', 'text/xml');
    }
}
