<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Permanent uploads via Vercel Blob (REST API, public store).
 *
 * The container filesystem is ephemeral, so uploads must not go to the
 * local "public" disk in production. When BLOB_READ_WRITE_TOKEN is not
 * configured (local development), this falls back to the local public disk
 * so the app keeps working unchanged offline.
 */
class BlobStorage
{
    private const API_URL = 'https://vercel.com/api/blob';

    private const API_VERSION = '13';

    public static function putUploadedFile(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $extension = preg_replace('/[^a-z0-9]/', '', $extension) ?: 'bin';
        $pathname = $folder.'/'.Str::random(40).'.'.$extension;

        if (! self::token()) {
            return $file->storeAs($folder, basename($pathname), 'public');
        }

        $stream = fopen($file->getRealPath(), 'rb');
        if ($stream === false) {
            throw new RuntimeException('Tidak dapat membaca file upload.');
        }

        try {
            $contentType = $file->getMimeType() ?: 'application/octet-stream';

            $response = Http::withHeaders(self::headers([
                'x-vercel-blob-access' => 'public',
                'x-content-type' => $contentType,
                'x-add-random-suffix' => '0',
            ]))->withBody($stream, $contentType)
                ->put(self::API_URL.'/?'.http_build_query(['pathname' => $pathname]));
        } finally {
            fclose($stream);
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                'Upload ke Blob gagal (HTTP '.$response->status().'): '.Str::limit($response->body(), 300)
            );
        }

        return $response->json('pathname') ?? $pathname;
    }

    public static function url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        // Demo placeholders shipped in public/images-demo (seeded with a
        // legacy relative path) are served as normal app assets.
        $demoPos = strpos($path, 'images-demo/');
        if ($demoPos !== false) {
            return url('/'.substr($path, $demoPos));
        }

        $base = env('BLOB_PUBLIC_URL');
        if ($base) {
            return rtrim($base, '/').'/'.ltrim($path, '/');
        }

        $storeId = self::storeId();
        if ($storeId) {
            return 'https://'.strtolower($storeId).'.public.blob.vercel-storage.com/'.ltrim($path, '/');
        }

        return asset('storage/'.$path);
    }

    public static function delete(?string $path): void
    {
        if (! $path || str_contains($path, 'images-demo/') || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        if (! self::token()) {
            Storage::disk('public')->delete($path);

            return;
        }

        try {
            Http::withHeaders(self::headers(['content-type' => 'application/json']))
                ->post(self::API_URL.'/delete', ['urls' => [$path]]);
        } catch (\Throwable $e) {
            Log::warning('Blob delete gagal: '.$e->getMessage(), ['path' => $path]);
        }
    }

    private static function token(): ?string
    {
        $token = env('BLOB_READ_WRITE_TOKEN');

        return $token ? trim($token) : null;
    }

    private static function storeId(): string
    {
        $token = self::token();

        return $token ? (explode('_', $token)[3] ?? '') : '';
    }

    private static function headers(array $extra = []): array
    {
        $headers = [
            'Authorization' => 'Bearer '.self::token(),
            'x-api-version' => self::API_VERSION,
            'x-api-blob-request-id' => self::storeId().':'.(int) (microtime(true) * 1000).':'.bin2hex(random_bytes(6)),
        ];

        if ($storeId = self::storeId()) {
            $headers['x-vercel-blob-store-id'] = $storeId;
        }

        return array_merge($headers, $extra);
    }
}
