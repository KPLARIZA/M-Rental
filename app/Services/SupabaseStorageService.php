<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class SupabaseStorageService
{
    public function isConfigured(): bool
    {
        return filled(config('supabase.url')) && filled(config('supabase.service_key'));
    }

    /**
     * Upload a gown image to Supabase Storage and return the public URL.
     */
    public function uploadGownImage(UploadedFile $file): string
    {
        $this->ensureConfigured();

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $path = 'gowns/'.Str::uuid().'.'.strtolower($extension);
        $mime = $file->getMimeType() ?: 'application/octet-stream';

        try {
            $response = Http::connectTimeout(10)
                ->timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer '.config('supabase.service_key'),
                    'apikey' => config('supabase.service_key'),
                    'Content-Type' => $mime,
                    'x-upsert' => 'true',
                ])->withBody(file_get_contents($file->getRealPath()), $mime)
                ->post($this->objectUrl($path));
        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Cannot reach Supabase at '.config('supabase.url').'. '
                .'Check SUPABASE_URL in .env matches Project URL in Supabase Dashboard → Settings → API. '
                .'Original error: '.$e->getMessage()
            );
        }

        if (! $response->successful()) {
            $body = $response->body();

            if (str_contains($body, 'row-level security')) {
                throw new RuntimeException(
                    'Supabase rejected the upload (RLS policy). Replace SUPABASE_SERVICE_KEY with the '
                    .'secret service_role key from Dashboard → Settings → API → Secret keys — not the publishable key.'
                );
            }

            throw new RuntimeException('Supabase upload failed: '.$body);
        }

        return $this->publicUrl($path);
    }

    /**
     * Delete an image from Supabase when given its public URL.
     */
    public function deleteByPublicUrl(?string $publicUrl): void
    {
        if (! $publicUrl || ! $this->isConfigured()) {
            return;
        }

        $path = $this->pathFromPublicUrl($publicUrl);

        if (! $path) {
            return;
        }

        Http::withHeaders([
            'Authorization' => 'Bearer '.config('supabase.service_key'),
            'apikey' => config('supabase.service_key'),
        ])->delete($this->objectUrl($path));
    }

    public function isSupabaseUrl(?string $url): bool
    {
        if (! $url || ! $this->isConfigured()) {
            return false;
        }

        return str_starts_with($url, rtrim(config('supabase.url'), '/').'/storage/v1/object/public/');
    }

    private function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException(
                'Supabase is not configured. Set SUPABASE_URL and SUPABASE_SERVICE_KEY in .env'
            );
        }

        $key = config('supabase.service_key');

        if (str_starts_with($key, 'sb_publishable_')) {
            throw new RuntimeException(
                'SUPABASE_SERVICE_KEY is a publishable key. Use the secret service_role key from '
                .'Supabase Dashboard → Settings → API → Secret keys (sb_secret_... or eyJ... JWT). '
                .'Publishable keys cannot upload files because of row-level security.'
            );
        }
    }

    private function objectUrl(string $path): string
    {
        return rtrim(config('supabase.url'), '/')
            .'/storage/v1/object/'
            .config('supabase.bucket')
            .'/'
            .$path;
    }

    private function publicUrl(string $path): string
    {
        return rtrim(config('supabase.url'), '/')
            .'/storage/v1/object/public/'
            .config('supabase.bucket')
            .'/'
            .$path;
    }

    private function pathFromPublicUrl(string $publicUrl): ?string
    {
        $prefix = rtrim(config('supabase.url'), '/')
            .'/storage/v1/object/public/'
            .config('supabase.bucket')
            .'/';

        if (! str_starts_with($publicUrl, $prefix)) {
            return null;
        }

        return substr($publicUrl, strlen($prefix));
    }
}
