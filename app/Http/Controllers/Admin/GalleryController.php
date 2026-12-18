<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(20);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'images' => 'required|array',
            'images.*' => 'file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480',
            'date' => 'nullable|date'
        ]);

        $title_ja = null;
        $description_ja = null;
        try {
            
            if ($request->title) {
                $title_ja = \App\Services\GeminiTranslator::translate($request->title);
            }
            if ($request->description) {
                $description_ja = \App\Services\GeminiTranslator::translate($request->description);
            }
        } catch (\Exception $e) {
            $title_ja = $request->title;
            $description_ja = $request->description;
        }

        $files = $request->file('images');
        $savedFiles = [];
        $coverPath = null;
        
        foreach ($files as $index => $file) {
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = 'galleries/' . time() . '_' . uniqid() . '.' . $extension;
            
            // Check if it's a video or image
            if (in_array($extension, ['mp4', 'mov', 'avi'])) {
                Storage::disk('public')->putFileAs('', $file, $filename);
                $imagePath = $filename;
            } else {
                $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                $image = $manager->read($file);
                $image->scale(width: 1000);
                Storage::disk('public')->put($filename, (string) $image->toJpeg(80));
                $imagePath = $filename;
            }
            
            $savedFiles[] = $imagePath;
            if ($index === 0) {
                $coverPath = $imagePath;
            }
        }

        Gallery::create([
            'title' => $request->title,
            'title_ja' => $title_ja,
            'description' => $request->description,
            'description_ja' => $description_ja,
            'image_path' => $coverPath,
            'images' => $savedFiles,
            'date' => $request->date,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Media berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'date' => 'nullable|date'
        ]);

        $title_ja = $gallery->title_ja;
        if ($request->title && $request->title !== $gallery->title) {
            try {
                
                $title_ja = \App\Services\GeminiTranslator::translate($request->title);
            } catch (\Exception $e) {
                $title_ja = $request->title;
            }
        }

        $data = [
            'title' => $request->title,
            'title_ja' => $title_ja,
            'date' => $request->date,
        ];

        if ($request->hasFile('image')) {
            $oldCover = $gallery->image_path;

            $file = $request->file('image');
            $filename = 'galleries/' . time() . '_' . $file->hashName();
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->read($file);
            $image->scale(width: 1000);
            Storage::disk('public')->put($filename, (string) $image->toJpeg(80));
            $data['image_path'] = $filename;

            // Sinkronkan gambar pertama di array $gallery->images agar tidak menunjuk ke file lama yang sudah dihapus
            $images = is_array($gallery->images) ? $gallery->images : [];
            if (count($images) > 0) {
                $images[0] = $filename;
            } else {
                $images = [$filename];
            }
            $data['images'] = $images;

            // Hapus file lama hanya jika sudah tidak dipakai di array images
            if ($oldCover && !in_array($oldCover, $images, true)) {
                Storage::disk('public')->delete($oldCover);
            }
        }

        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Foto berhasil dihapus.');
    }
}


