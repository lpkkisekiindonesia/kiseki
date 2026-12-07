<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Schema\Blueprint;

class LokerController extends Controller
{
    /**
     * Pastikan tabel lokers beserta kolom Bahasa Jepang tersedia di database (auto-migration untuk cPanel/Dewaweb).
     */
    protected function ensureTableSchema(): void
    {
        try {
            if (!Schema::hasTable('lokers')) {
                Schema::create('lokers', function (Blueprint $table) {
                    $table->id();
                    $table->string('title');
                    $table->string('title_ja')->nullable();
                    $table->string('company')->nullable();
                    $table->string('location')->nullable();
                    $table->string('location_ja')->nullable();
                    $table->string('type')->default('Full-time');
                    $table->string('salary')->nullable();
                    $table->text('description');
                    $table->text('description_ja')->nullable();
                    $table->text('requirements')->nullable();
                    $table->text('requirements_ja')->nullable();
                    $table->boolean('is_active')->default(true);
                    $table->timestamps();
                });
                return;
            }

            Schema::table('lokers', function (Blueprint $table) {
                if (!Schema::hasColumn('lokers', 'title_ja')) {
                    $table->string('title_ja')->nullable()->after('title');
                }
                if (!Schema::hasColumn('lokers', 'location_ja')) {
                    $table->string('location_ja')->nullable()->after('location');
                }
                if (!Schema::hasColumn('lokers', 'description_ja')) {
                    $table->text('description_ja')->nullable()->after('description');
                }
                if (!Schema::hasColumn('lokers', 'requirements_ja')) {
                    $table->text('requirements_ja')->nullable()->after('requirements');
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Schema auto-migration notice in LokerController: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $this->ensureTableSchema();
        $lokers = Loker::latest()->paginate(20);
        return view('admin.lokers.index', compact('lokers'));
    }

    public function create()
    {
        $this->ensureTableSchema();
        return view('admin.lokers.create');
    }

    public function store(Request $request)
    {
        $this->ensureTableSchema();

        $request->validate([
            'title' => 'required|string|max:255',
            'title_ja' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'location_ja' => 'nullable|string|max:255',
            'type' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_ja' => 'nullable|string',
            'requirements' => 'nullable|string',
            'requirements_ja' => 'nullable|string',
        ]);

        $data = $request->only([
            'title', 'title_ja', 'company', 'location', 'location_ja',
            'type', 'salary', 'description', 'description_ja', 'requirements', 'requirements_ja'
        ]);
        $data['is_active'] = $request->has('is_active') ? true : false;

        try {
            if (empty($data['title_ja']) && !empty($data['title'])) {
                $data['title_ja'] = \App\Services\GeminiTranslator::translate($data['title']);
            }
            if (empty($data['location_ja']) && !empty($data['location'])) {
                $data['location_ja'] = \App\Services\GeminiTranslator::translate($data['location']);
            }
            if (empty($data['description_ja']) && !empty($data['description'])) {
                $data['description_ja'] = \App\Services\GeminiTranslator::translate($data['description']);
            }
            if (empty($data['requirements_ja']) && !empty($data['requirements'])) {
                $data['requirements_ja'] = \App\Services\GeminiTranslator::translate($data['requirements']);
            }
        } catch (\Throwable $e) {
            Log::warning('Loker auto-translation fallback: ' . $e->getMessage());
        }

        Loker::create($data);

        return redirect()->route('admin.lokers.index')->with('success', 'Info loker berhasil ditambahkan.');
    }

    public function edit(Loker $loker)
    {
        $this->ensureTableSchema();
        return view('admin.lokers.edit', compact('loker'));
    }

    public function update(Request $request, Loker $loker)
    {
        $this->ensureTableSchema();

        $request->validate([
            'title' => 'required|string|max:255',
            'title_ja' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'location_ja' => 'nullable|string|max:255',
            'type' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_ja' => 'nullable|string',
            'requirements' => 'nullable|string',
            'requirements_ja' => 'nullable|string',
        ]);

        $data = $request->only([
            'title', 'title_ja', 'company', 'location', 'location_ja',
            'type', 'salary', 'description', 'description_ja', 'requirements', 'requirements_ja'
        ]);
        $data['is_active'] = $request->has('is_active') ? true : false;

        try {
            if (empty($data['title_ja']) && !empty($data['title'])) {
                $data['title_ja'] = ($data['title'] !== $loker->title || empty($loker->title_ja))
                    ? \App\Services\GeminiTranslator::translate($data['title'])
                    : $loker->title_ja;
            }
            if (empty($data['location_ja']) && !empty($data['location'])) {
                $data['location_ja'] = ($data['location'] !== $loker->location || empty($loker->location_ja))
                    ? \App\Services\GeminiTranslator::translate($data['location'])
                    : $loker->location_ja;
            }
            if (empty($data['description_ja']) && !empty($data['description'])) {
                $data['description_ja'] = ($data['description'] !== $loker->description || empty($loker->description_ja))
                    ? \App\Services\GeminiTranslator::translate($data['description'])
                    : $loker->description_ja;
            }
            if (empty($data['requirements_ja']) && !empty($data['requirements'])) {
                $data['requirements_ja'] = ($data['requirements'] !== $loker->requirements || empty($loker->requirements_ja))
                    ? \App\Services\GeminiTranslator::translate($data['requirements'])
                    : $loker->requirements_ja;
            }
        } catch (\Throwable $e) {
            Log::warning('Loker update auto-translation fallback: ' . $e->getMessage());
        }

        $loker->update($data);

        return redirect()->route('admin.lokers.index')->with('success', 'Info loker berhasil diperbarui.');
    }

    public function destroy(Loker $loker)
    {
        $loker->delete();
        return redirect()->route('admin.lokers.index')->with('success', 'Info loker berhasil dihapus.');
    }
}
