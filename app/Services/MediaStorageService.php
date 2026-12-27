<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MediaStorageService
{
    public static function upload(UploadedFile $file, string $folder): string
    {
        $supabaseUrl = rtrim((string) env('SUPABASE_URL', ''), '/');
        $supabaseKey = (string) env('SUPABASE_SERVICE_KEY', '');
        $bucket = (string) env('SUPABASE_STORAGE_BUCKET', 'library-uploads');

        if ($supabaseUrl !== '' && $supabaseKey !== '') {
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $objectPath = trim($folder, '/') . '/' . Str::uuid() . '.' . $extension;

            $response = Http::withHeaders([
                'apikey' => $supabaseKey,
                'Authorization' => 'Bearer ' . $supabaseKey,
                'Content-Type' => $file->getMimeType() ?: 'application/octet-stream',
                'x-upsert' => 'true',
            ])->withBody($file->get(), $file->getMimeType() ?: 'application/octet-stream')
                ->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

            if ($response->successful()) {
                return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
            }
        }

        return $file->store($folder, 'public');
    }
}
