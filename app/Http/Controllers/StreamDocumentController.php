<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StreamDocumentController extends Controller
{
    /**
     * Menampilkan file publik.
     */
    public function getPublicFile(string $folder, string $filename)
    {
        return $this->serveFile(
            'public-path',
            $folder,
            $filename,
            false
        );
    }

    /**
     * Mengunduh file publik.
     */
    public function downloadPublicFile(
        Request $request,
        string $folder,
        string $filename
    ) {
        return $this->serveFile(
            'public-path',
            $folder,
            $filename,
            true
        );
    }

    /**
     * Menampilkan atau mengunduh file privat.
     */
    public function getPrivateFile(
        Request $request,
        string $folder,
        string $filename
    ) {
        // Browsers request the preview with GET; only POST is treated as download.
        $isDownload = $request->isMethod('post');

        return $this->serveFile(
            'private-path',
            $folder,
            $filename,
            $isDownload
        );
    }

    /**
     * Core logic untuk stream/download file.
     */
    protected function serveFile(
        string $disk,
        string $folder,
        string $filename,
        bool $download = false
    ) {
        try {
            // Data lama dapat menyimpan folder/filename dengan slash atau prefix disk.
            // Normalisasi keduanya sebelum membentuk path agar file tetap ditemukan.
            $folder = trim(str_replace('\\', '/', $folder), '/');
            $folder = preg_replace('#^(private-path|public-path|public|private)/#i', '', $folder);
            $filename = basename(str_replace('\\', '/', $filename));

            if ($folder === '' || $filename === '' || str_contains($folder, '..') || $filename === '..') {
                abort(404);
            }

            $path = $folder . '/' . $filename;

            // Cek file
            if (!Storage::disk($disk)->exists($path)) {
                abort(404, 'File tidak ditemukan.');
            }

            // Path absolut
            $absolutePath = Storage::disk($disk)->path($path);

            if (!is_file($absolutePath) || !is_readable($absolutePath)) {
                abort(404);
            }

            // MIME berdasarkan ekstensi
            $extension = strtolower(
                pathinfo($filename, PATHINFO_EXTENSION)
            );

            $mimeType = match ($extension) {
                'pdf' => 'application/pdf',
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                default => mime_content_type($absolutePath)
                    ?: 'application/octet-stream',
            };

            // Download
            if ($download) {
                return response()->download(
                    $absolutePath,
                    $filename,
                    [
                        'Content-Type' => $mimeType,
                    ]
                );
            }

            // Preview / tampil
            return response()->file(
                $absolutePath,
                [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="' . addcslashes($filename, '"\\') . '"',
                ]
            );
        } catch (\Throwable $e) {
            report($e);

            abort(404, 'File tidak dapat ditampilkan.');
        }
    }
}