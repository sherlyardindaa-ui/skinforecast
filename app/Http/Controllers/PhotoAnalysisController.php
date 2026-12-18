<?php

namespace App\Http\Controllers;

use App\Exceptions\PhotoAnalysisException;
use App\Services\SkinPhotoAnalyzer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class PhotoAnalysisController extends Controller
{
    public function create(SkinPhotoAnalyzer $analyzer): View
    {
        return view('photo.create', ['usesAi' => $analyzer->usesAi()]);
    }

    public function store(Request $request, SkinPhotoAnalyzer $analyzer): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'photo.required' => 'Pilih foto wajah terlebih dahulu.',
            'photo.file' => 'Berkas tidak valid.',
            'photo.mimes' => 'Foto harus berformat JPG atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        // Simpan sementara di penyimpanan privat, selalu dihapus setelah analisis
        $path = $request->file('photo')->store('tmp/photo-analysis', 'local');

        try {
            $result = $analyzer->analyze(Storage::disk('local')->path($path));
        } catch (PhotoAnalysisException $e) {
            return back()->withErrors(['photo' => $e->getMessage()]);
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['photo' => 'Analisis gagal diproses. Coba lagi beberapa saat lagi.']);
        } finally {
            Storage::disk('local')->delete($path);
        }

        $request->user()->photoAnalyses()->create($result + ['analyzed_at' => now()]);

        return redirect()->route('photo.show');
    }

    public function show(Request $request): View|RedirectResponse
    {
        $analysis = $request->user()->photoAnalyses()->latest('analyzed_at')->latest('id')->first();

        if (! $analysis) {
            return redirect()->route('photo.create');
        }

        return view('photo.show', ['analysis' => $analysis]);
    }
}