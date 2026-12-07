<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Schema\Blueprint;

class AchievementController extends Controller
{
    /**
     * Ensure table schema has all required columns (for production hosting environments like cPanel/Dewaweb).
     */
    protected function ensureTableSchema(): void
    {
        try {
            if (!Schema::hasTable('achievements')) {
                return;
            }

            if (!Schema::hasColumn('achievements', 'image_path')) {
                Schema::table('achievements', function (Blueprint $table) {
                    $table->string('image_path')->nullable()->after('year');
                });
            }

            if (!Schema::hasColumn('achievements', 'images')) {
                Schema::table('achievements', function (Blueprint $table) {
                    $table->longText('images')->nullable()->after('image_path');
                });
            }

            if (!Schema::hasColumn('achievements', 'title_ja')) {
                Schema::table('achievements', function (Blueprint $table) {
                    $table->string('title_ja')->nullable();
                    $table->text('description_ja')->nullable();
                });
            }
        } catch (\Throwable $e) {
            Log::warning('Schema auto-migration notice in AchievementController: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $this->ensureTableSchema();
        $achievements = Achievement::latest()->paginate(20);
        return view('admin.achievements.index', compact('achievements'));
    }

    public function create()
    {
        $this->ensureTableSchema();
        return view('admin.achievements.create');
    }

    public function store(Request $request)
    {
        $this->ensureTableSchema();

        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'year' => 'nullable',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
            'image' => 'nullable|image|max:5120'
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'year' => $request->year,
        ];
        
        try {
            $data['title_ja'] = \App\Services\GeminiTranslator::translate($request->title);
            if ($request->description) {
                $data['description_ja'] = \App\Services\GeminiTranslator::translate($request->description);
            }
        } catch (\Throwable $e) {
            $data['title_ja'] = $request->title;
            $data['description_ja'] = $request->description;
        }

        try {
            if (!Storage::disk('public')->exists('achievements')) {
                Storage::disk('public')->makeDirectory('achievements');
            }

            $uploadedImages = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    if ($file && $file->isValid()) {
                        $uploadedImages[] = $file->store('achievements', 'public');
                    }
                }
            } elseif ($request->hasFile('image')) {
                $uploadedImages[] = $request->file('image')->store('achievements', 'public');
            }

            $hasImagesCol = Schema::hasColumn('achievements', 'images');

            if (!empty($uploadedImages)) {
                if ($hasImagesCol) {
                    $data['images'] = $uploadedImages;
                }
                $data['image_path'] = $uploadedImages[0];
            } else {
                if ($hasImagesCol) {
                    $data['images'] = null;
                }
                $data['image_path'] = null;
            }

            Achievement::create($data);

            return redirect()->route('admin.achievements.index')->with('success', 'Pencapaian berhasil ditambahkan.');
        } catch (\Throwable $e) {
            Log::error('Error storing achievement: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit(Achievement $achievement)
    {
        $this->ensureTableSchema();
        return view('admin.achievements.edit', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $this->ensureTableSchema();

        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'year' => 'nullable',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
            'image' => 'nullable|image|max:5120',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'string'
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'year' => $request->year,
        ];
        
        try {
            if ($request->title !== $achievement->title) {
                $data['title_ja'] = \App\Services\GeminiTranslator::translate($request->title);
            }
            if ($request->description !== $achievement->description) {
                $data['description_ja'] = $request->description ? \App\Services\GeminiTranslator::translate($request->description) : null;
            }
        } catch (\Throwable $e) {
            $data['title_ja'] = $request->title;
            $data['description_ja'] = $request->description;
        }

        try {
            if (!Storage::disk('public')->exists('achievements')) {
                Storage::disk('public')->makeDirectory('achievements');
            }

            $currentImages = $achievement->all_images;
            
            // Check which existing images the user decided to keep
            if ($request->has('existing_images')) {
                $keptImages = (array) $request->input('existing_images', []);
            } elseif ($request->has('delete_images')) {
                $deleteList = (array) $request->input('delete_images', []);
                $keptImages = array_values(array_diff($currentImages, $deleteList));
            } else {
                // If neither is present, keep existing unless replaced by single image input
                $keptImages = $request->hasFile('image') ? [] : $currentImages;
            }

            // Delete removed images from storage
            $filesToDelete = array_diff($currentImages, $keptImages);
            foreach ($filesToDelete as $fileToDelete) {
                if ($fileToDelete && Storage::disk('public')->exists($fileToDelete)) {
                    Storage::disk('public')->delete($fileToDelete);
                }
            }

            // Upload any newly selected images
            $newUploadedImages = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    if ($file && $file->isValid()) {
                        $newUploadedImages[] = $file->store('achievements', 'public');
                    }
                }
            } elseif ($request->hasFile('image')) {
                $newUploadedImages[] = $request->file('image')->store('achievements', 'public');
            }

            $allImages = array_values(array_merge($keptImages, $newUploadedImages));

            $hasImagesCol = Schema::hasColumn('achievements', 'images');

            if ($hasImagesCol) {
                $data['images'] = !empty($allImages) ? $allImages : null;
            }
            $data['image_path'] = !empty($allImages) ? $allImages[0] : null;

            $achievement->update($data);

            return redirect()->route('admin.achievements.index')->with('success', 'Pencapaian berhasil diperbarui.');
        } catch (\Throwable $e) {
            Log::error('Error updating achievement: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Achievement $achievement)
    {
        try {
            foreach ($achievement->all_images as $path) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
            if ($achievement->image_path && Storage::disk('public')->exists($achievement->image_path)) {
                Storage::disk('public')->delete($achievement->image_path);
            }
            $achievement->delete();
            return redirect()->route('admin.achievements.index')->with('success', 'Pencapaian berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::error('Error deleting achievement: ' . $e->getMessage());
            return redirect()->route('admin.achievements.index')->with('error', 'Gagal menghapus pencapaian: ' . $e->getMessage());
        }
    }
}


