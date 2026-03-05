<?php

namespace App\Http\Controllers;

use App\Models\MovieSearch;
use App\Services\OmdbService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MovieSearchController extends Controller
{
    // Injects the OMDb service used for all external API calls.
    public function __construct(private readonly OmdbService $omdb)
    {
    }

    public function index()
    {
        // Returns the main search page.
        return view('movies.index');
    }

    public function search(Request $request): JsonResponse
    {
        // Validate and sanitize incoming search options.
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:120'],
            'search_by' => ['nullable', 'in:any,title,imdb_id,actor'],
            'type' => ['nullable', 'in:movie,series,episode'],
            'year' => ['nullable', 'digits:4', 'integer', 'between:1888,'.(date('Y') + 1)],
            'page' => ['nullable', 'integer', 'between:1,100'],
        ]);

        $query = trim($validated['query']);
        $searchBy = $validated['search_by'] ?? 'any';
        // Common optional filters.
        $filters = [
            'type' => $validated['type'] ?? null,
            'year' => $validated['year'] ?? null,
            'page' => $validated['page'] ?? 1,
        ];

        // Route request to the selected search mode.
        $result = match ($searchBy) {
            'imdb_id' => $this->searchByImdbId($query),
            'title' => $this->searchByExactTitle($query, $filters),
            'actor' => $this->searchByActor($query, $filters),
            default => $this->searchByAny($query, $filters),
        };

        // Persist search activity in MySQL.
        $this->storeSearch($query, $searchBy, $filters['year'], $filters['type'], $result['count'] ?? 0);

        if (! ($result['success'] ?? false)) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Search failed.',
                'results' => [],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'mode' => $searchBy,
            'count' => $result['count'],
            'results' => $result['results'],
            'message' => $result['message'] ?? null,
        ]);
    }

    private function searchByImdbId(string $query): array
    {
        // Direct lookup by unique IMDb ID.
        $response = $this->omdb->fetchByImdbId($query);

        if (! $response['success']) {
            return ['success' => false, 'message' => $response['error']];
        }

        return [
            'success' => true,
            'count' => 1,
            'results' => [$response['data']],
        ];
    }

    private function searchByExactTitle(string $query, array $filters): array
    {
        // Exact title lookup.
        $response = $this->omdb->searchByTitle($query, $filters);

        if (! $response['success']) {
            return ['success' => false, 'message' => $response['error']];
        }

        return [
            'success' => true,
            'count' => 1,
            'results' => [$response['data']],
        ];
    }

    private function searchByAny(string $query, array $filters): array
    {
        // Broad OMDb search (title matches) then enrich with details.
        $response = $this->omdb->searchByTerm($query, $filters);

        if (! $response['success']) {
            return ['success' => false, 'message' => $response['error']];
        }

        $items = $response['data']['Search'] ?? [];
        $enriched = $this->enrichResults($items);

        return [
            'success' => true,
            'count' => count($enriched),
            'results' => $enriched,
            'message' => 'Showing matches from OMDb search options.',
        ];
    }

    private function searchByActor(string $query, array $filters): array
    {
        // OMDb has no direct actor endpoint; start with title candidates.
        $terms = array_values(array_unique([$query, strtok($query, ' ') ?: $query]));
        $candidateItems = [];

        foreach ($terms as $term) {
            $response = $this->omdb->searchByTerm($term, $filters);

            if (! $response['success']) {
                continue;
            }

            foreach (($response['data']['Search'] ?? []) as $item) {
                $imdbId = $item['imdbID'] ?? null;
                if ($imdbId) {
                    $candidateItems[$imdbId] = $item;
                }
            }
        }

        if ($candidateItems === []) {
            return [
                'success' => false,
                'message' => 'No candidate titles found for actor filtering.',
            ];
        }

        // Pull detail records and filter by Actors field.
        $details = $this->enrichResults(array_values($candidateItems), 15);
        $filtered = array_values(array_filter($details, function (array $movie) use ($query): bool {
            return stripos((string) ($movie['Actors'] ?? ''), $query) !== false;
        }));

        if ($filtered === []) {
            return [
                'success' => false,
                'message' => 'No movies found for that actor in current OMDb results.',
            ];
        }

        return [
            'success' => true,
            'count' => count($filtered),
            'results' => $filtered,
            'message' => 'Actor search is filtered from OMDb title results.',
        ];
    }

    private function enrichResults(array $items, int $limit = 10): array
    {
        // Converts list/search items into richer movie detail records.
        $enriched = [];

        foreach (array_slice($items, 0, $limit) as $item) {
            $imdbId = $item['imdbID'] ?? null;

            if (! $imdbId) {
                continue;
            }

            $detailResponse = $this->omdb->fetchByImdbId($imdbId);
            if ($detailResponse['success']) {
                $enriched[] = $detailResponse['data'];
                continue;
            }

            $enriched[] = $item;
        }

        return $enriched;
    }

    private function storeSearch(string $query, string $searchBy, ?string $year, ?string $type, int $count): void
    {
        // Save one search row for analytics/history.
        MovieSearch::create([
            'query' => $query,
            'search_by' => $searchBy,
            'year' => $year,
            'type' => $type,
            'result_count' => $count,
        ]);
    }
}
