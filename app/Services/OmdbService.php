<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OmdbService
{
    // OMDb API base URL from config.
    private string $baseUrl;

    // OMDb API key from config/.env.
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.omdb.base_url', 'http://www.omdbapi.com/');
        $this->apiKey = (string) config('services.omdb.api_key', '');
    }

    public function searchByTerm(string $term, array $filters = []): array
    {
        // OMDb "s" parameter = broad search list.
        return $this->request(array_merge([
            's' => $term,
        ], $this->normalizeFilters($filters)));
    }

    public function searchByTitle(string $title, array $filters = []): array
    {
        // OMDb "t" parameter = exact title search.
        return $this->request(array_merge([
            't' => $title,
            'plot' => 'full',
        ], $this->normalizeFilters($filters, false)));
    }

    public function fetchByImdbId(string $imdbId): array
    {
        // OMDb "i" parameter = exact IMDb ID lookup.
        return $this->request([
            'i' => $imdbId,
            'plot' => 'full',
        ]);
    }

    private function request(array $query): array
    {
        // Guard against missing credentials in local setup.
        if ($this->apiKey === '') {
            return [
                'success' => false,
                'error' => 'Missing OMDb API key. Set OMDB_API_KEY in your .env file.',
            ];
        }

        // Send HTTP request with timeout + small retry for reliability.
        $response = Http::timeout(12)
            ->retry(2, 200)
            ->get($this->baseUrl, array_merge($query, ['apikey' => $this->apiKey]));

        if (! $response->ok()) {
            return [
                'success' => false,
                'error' => 'OMDb request failed with status '.$response->status().'.',
            ];
        }

        // Convert JSON response to PHP array.
        $payload = $response->json();

        if (! is_array($payload)) {
            return [
                'success' => false,
                'error' => 'OMDb returned an invalid response.',
            ];
        }

        // OMDb uses Response=False for logical "not found" errors.
        if (($payload['Response'] ?? 'False') === 'False') {
            return [
                'success' => false,
                'error' => $payload['Error'] ?? 'No movie found.',
            ];
        }

        return [
            'success' => true,
            'data' => $payload,
        ];
    }

    private function normalizeFilters(array $filters, bool $includePage = true): array
    {
        // Keep only supported optional filters.
        $normalized = [];

        if (! empty($filters['type'])) {
            $normalized['type'] = $filters['type'];
        }

        if (! empty($filters['year'])) {
            $normalized['y'] = $filters['year'];
        }

        if ($includePage && ! empty($filters['page'])) {
            $normalized['page'] = $filters['page'];
        }

        return $normalized;
    }
}
