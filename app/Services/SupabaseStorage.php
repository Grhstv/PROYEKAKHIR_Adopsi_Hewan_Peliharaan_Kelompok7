<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SupabaseStorage
{
    public function upload(UploadedFile $file, string $directory): string
    {
        $path = trim($directory, '/').'/'.$file->hashName();
        $contentType = $file->getMimeType() ?? 'application/octet-stream';

        $this->request()
            ->withBody($file->getContent(), $contentType)
            ->post($this->objectUrl($path))
            ->throw();

        return $path;
    }

    public function download(string $path): Response
    {
        return $this->request()->get($this->objectUrl($path));
    }

    private function request(): PendingRequest
    {
        $key = config('services.supabase_storage.service_role_key');

        if (! is_string($key) || $key === '') {
            throw new RuntimeException('Supabase Storage service role key is not configured.');
        }

        return Http::connectTimeout(3)
            ->timeout(30)
            ->withHeaders([
                'apikey' => $key,
                'Authorization' => 'Bearer '.$key,
            ]);
    }

    private function objectUrl(string $path): string
    {
        $url = config('services.supabase_storage.url');
        $bucket = config('services.supabase_storage.bucket');

        if (! is_string($url) || $url === '' || ! is_string($bucket) || $bucket === '') {
            throw new RuntimeException('Supabase Storage URL and bucket are not configured.');
        }

        $encodedPath = implode('/', array_map('rawurlencode', explode('/', trim($path, '/'))));

        return rtrim($url, '/').'/storage/v1/object/'.rawurlencode($bucket).'/'.$encodedPath;
    }
}
