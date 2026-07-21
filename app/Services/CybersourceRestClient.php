<?php

namespace App\Services;

use App\Support\AppSettings;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class CybersourceRestClient
{
    public function get(string $path): Response
    {
        return Http::withHeaders($this->headers('get', $path, '', 'application/json'))
            ->get($this->url($path));
    }

    public function post(string $path, array $payload): Response
    {
        return $this->postWithAccept($path, $payload, 'application/hal+json;charset=utf-8');
    }

    public function postJwt(string $path, array $payload): Response
    {
        return $this->postWithAccept($path, $payload, 'application/jwt');
    }

    private function postWithAccept(string $path, array $payload, string $accept = 'application/json'): Response
    {
        $body = json_encode($payload, JSON_UNESCAPED_SLASHES);

        return Http::withHeaders($this->headers('post', $path, $body, $accept))
            ->withBody($body, 'application/json')
            ->post($this->url($path));
    }

    private function headers(string $method, string $path, string $body, string $accept = 'application/json'): array
    {
        $credentials = $this->credentials();
        $host = $credentials['host'];
        $date = gmdate('D, d M Y H:i:s \G\M\T');
        $target = strtolower($method) . ' ' . $path;

        if (strtolower($method) !== 'get') {
            $digest = 'SHA-256=' . base64_encode(hash('sha256', $body, true));
            $signedHeaders = [
                'host' => $host,
                'date' => $date,
                'request-target' => $target,
                'digest' => $digest,
                'v-c-merchant-id' => $credentials['merchant_id'],
            ];
        } else {
            $signedHeaders = [
                'host' => $host,
                'date' => $date,
                'request-target' => $target,
                'v-c-merchant-id' => $credentials['merchant_id'],
            ];
        }

        $signatureString = collect($signedHeaders)
            ->map(fn (string $value, string $key): string => $key . ': ' . $value)
            ->implode("\n");

        $signature = base64_encode(hash_hmac(
            'sha256',
            $signatureString,
            base64_decode($credentials['shared_secret_key']),
            true
        ));

        return [
            'Accept' => $accept,
            'Content-Type' => 'application/json;charset=utf-8',
            'Host' => $host,
            'Date' => $date,
            'v-c-merchant-id' => $credentials['merchant_id'],
            'v-c-client-id' => 'cybs-rest-client-php-0.0.69',
            'Signature' => sprintf(
                'keyid="%s", algorithm="HmacSHA256", headers="%s", signature="%s"',
                $credentials['api_key_id'],
                implode(' ', array_keys($signedHeaders)),
                $signature
            ),
        ] + (isset($digest) ? ['Digest' => $digest] : []);
    }

    private function url(string $path): string
    {
        return 'https://' . $this->credentials()['host'] . $path;
    }

    private function credentials(): array
    {
        return AppSettings::cybersourceCredentials();
    }
}
