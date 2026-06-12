<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::orderBy('created_at', 'desc')->get();

        return view('documents.index', [
            'documents' => $documents,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:3|max:100',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ], [
            'title.required' => 'Judul dokumen wajib diisi.',
            'title.min' => 'Judul dokumen minimal 3 karakter.',
            'title.max' => 'Judul dokumen maksimal 100 karakter.',
            'file.required' => 'File wajib diupload.',
            'file.file' => 'Upload harus berupa file.',
            'file.mimes' => 'Format file tidak diizinkan. Hanya PDF, DOC, DOCX, JPG, dan PNG.',
            'file.max' => 'Ukuran file terlalu besar. Maksimal file yang diizinkan adalah 2MB.',
        ]);

        if ($validator->fails()) {
            Log::warning('Upload dokumen gagal', [
                'user_id' => Auth::id(),
                'errors' => $validator->errors()->all(),
            ]);

            return redirect()
                ->route('documents.index')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();

        $safeFileName = Str::random(30) . '.' . $extension;

        $path = $file->storeAs('documents', $safeFileName, 'public');

        Document::create([
            'user_id' => Auth::id(),
            'title' => strip_tags($validated['title']),
            'file_path' => $path,
            'original_name' => $originalName,
        ]);

        Log::info('Upload dokumen berhasil', [
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'file_name' => $originalName,
        ]);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen berhasil diupload.');
    }
}