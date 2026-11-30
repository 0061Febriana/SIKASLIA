<?php

namespace App\Libraries;

/**
 * SupabaseStorage
 *
 * Mengunggah dan menghapus file media (foto produk & gambar QRIS)
 * ke Supabase Storage REST API agar tidak hilang pada container ephemeral.
 */
class SupabaseStorage
{
    private string $url;
    private string $serviceKey;
    private string $bucket;

    public function __construct()
    {
        $this->url        = rtrim((string) ($this->getEnvValue('supabase.url', 'SUPABASE_URL') ?? ''), '/');
        $this->serviceKey = trim((string) ($this->getEnvValue('supabase.serviceKey', 'SUPABASE_SERVICE_KEY') ?? ''));
        $this->bucket     = trim((string) ($this->getEnvValue('supabase.bucket', 'SUPABASE_BUCKET') ?? 'sikaslia-media'));
        if ($this->bucket === '') {
            $this->bucket = 'sikaslia-media';
        }
    }

    public function isConfigured(): bool
    {
        return $this->url !== '' && $this->serviceKey !== '' && function_exists('curl_init');
    }

    /**
     * Unggah file lokal ke Supabase Storage.
     *
     * @return string|null Public URL jika berhasil, null jika gagal.
     */
    public function upload(string $localFilePath, string $objectPath, string $mimeType): ?string
    {
        if (! $this->isConfigured() || ! is_file($localFilePath)) {
            return null;
        }

        $objectPath = ltrim($objectPath, '/');
        $endpoint   = "{$this->url}/storage/v1/object/{$this->bucket}/{$objectPath}";
        $binary     = file_get_contents($localFilePath);

        if ($binary === false) {
            return null;
        }

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $binary,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->serviceKey,
                'apikey: ' . $this->serviceKey,
                'Content-Type: ' . $mimeType,
                'x-upsert: true',
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return "{$this->url}/storage/v1/object/public/{$this->bucket}/{$objectPath}";
        }

        log_message('error', 'SupabaseStorage upload gagal ({code}): {err} {resp}', [
            'code' => $httpCode,
            'err'  => $curlErr,
            'resp' => (string) $response,
        ]);

        return null;
    }

    /**
     * Hapus file dari Supabase Storage berdasarkan public URL.
     */
    public function delete(string $publicUrl): void
    {
        if (! $this->isConfigured() || $publicUrl === '') {
            return;
        }

        $marker = "/storage/v1/object/public/{$this->bucket}/";
        $pos    = strpos($publicUrl, $marker);

        if ($pos === false) {
            return;
        }

        $objectPath = substr($publicUrl, $pos + strlen($marker));
        if ($objectPath === '') {
            return;
        }

        $endpoint = "{$this->url}/storage/v1/object/{$this->bucket}/{$objectPath}";

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => 'DELETE',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->serviceKey,
                'apikey: ' . $this->serviceKey,
            ],
        ]);

        curl_exec($ch);
        curl_close($ch);
    }

    private function getEnvValue(string $dotKey, string $upperKey): ?string
    {
        $val = env($dotKey);
        if ($val !== null && $val !== '') {
            return (string) $val;
        }

        $val = env($upperKey);
        if ($val !== null && $val !== '') {
            return (string) $val;
        }

        $sys = getenv($upperKey);
        return $sys !== false && $sys !== '' ? $sys : null;
    }
}
