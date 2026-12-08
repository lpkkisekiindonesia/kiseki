<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        Testimonial::ensureTableAndSeed();
        $testimonials = Testimonial::latest()->paginate(20);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        Testimonial::ensureTableAndSeed();
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        Testimonial::ensureTableAndSeed();

        $request->validate([
            'name' => 'required|string|max:255',
            'period' => 'nullable|string|max:255',
            'role' => 'required|string|max:255',
            'role_ja' => 'nullable|string|max:255',
            'quote' => 'required|string|max:5000',
            'quote_ja' => 'nullable|string|max:5000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $data = $request->only(['name', 'period', 'role', 'role_ja', 'quote', 'quote_ja']);
        $data['rating'] = (int) ($request->input('rating', 5));
        $data['is_active'] = $request->has('is_active');

        try {
            if (empty($data['role_ja']) && !empty($data['role'])) {
                $data['role_ja'] = \App\Services\GeminiTranslator::translate($data['role']);
            }
            if (empty($data['quote_ja']) && !empty($data['quote'])) {
                $data['quote_ja'] = \App\Services\GeminiTranslator::translate($data['quote']);
            }
        } catch (\Throwable $e) {
            $data['role_ja'] = $data['role_ja'] ?: $data['role'];
            $data['quote_ja'] = $data['quote_ja'] ?: $data['quote'];
        }

        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $data['photo_path'] = $this->storePhoto($request->file('photo'));
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni alumni berhasil ditambahkan!');
    }

    public function edit(Testimonial $testimonial)
    {
        Testimonial::ensureTableAndSeed();
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        Testimonial::ensureTableAndSeed();

        $request->validate([
            'name' => 'required|string|max:255',
            'period' => 'nullable|string|max:255',
            'role' => 'required|string|max:255',
            'role_ja' => 'nullable|string|max:255',
            'quote' => 'required|string|max:5000',
            'quote_ja' => 'nullable|string|max:5000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $data = $request->only(['name', 'period', 'role', 'role_ja', 'quote', 'quote_ja']);
        $data['rating'] = (int) ($request->input('rating', 5));
        $data['is_active'] = $request->has('is_active');

        try {
            if (empty($data['role_ja']) && !empty($data['role'])) {
                $data['role_ja'] = \App\Services\GeminiTranslator::translate($data['role']);
            }
            if (empty($data['quote_ja']) && !empty($data['quote'])) {
                $data['quote_ja'] = \App\Services\GeminiTranslator::translate($data['quote']);
            }
        } catch (\Throwable $e) {
            $data['role_ja'] = $data['role_ja'] ?: $testimonial->role_ja;
            $data['quote_ja'] = $data['quote_ja'] ?: $testimonial->quote_ja;
        }

        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            // Hapus foto lama di storage jika ada (jangan hapus aset bawaan public/images/)
            if ($testimonial->photo_path && !str_starts_with($testimonial->photo_path, 'images/')) {
                Storage::disk('public')->delete($testimonial->photo_path);
            }
            $data['photo_path'] = $this->storePhoto($request->file('photo'));
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni alumni berhasil diperbarui!');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->photo_path && !str_starts_with($testimonial->photo_path, 'images/')) {
            Storage::disk('public')->delete($testimonial->photo_path);
        }
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni alumni berhasil dihapus.');
    }

    protected function storePhoto($file): string
    {
        if (!Storage::disk('public')->exists('testimonials')) {
            Storage::disk('public')->makeDirectory('testimonials');
        }

        try {
            $filename = 'testimonials/' . time() . '_' . uniqid() . '.jpg';
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->read($file);
            $image->scale(width: 800);
            Storage::disk('public')->put($filename, (string) $image->toJpeg(82));
            return $filename;
        } catch (\Throwable $e) {
            return $file->store('testimonials', 'public');
        }
    }
}
