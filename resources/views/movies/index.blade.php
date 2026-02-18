<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies Search</title>
    <style>
        /* Design tokens used across the page. */
        :root {
            --bg: #0b1220;
            --panel: #131d33;
            --panel-2: #1b2946;
            --accent: #00c2ff;
            --accent-2: #00e196;
            --text: #f4f7ff;
            --muted: #9db0d1;
            --danger: #ff6b6b;
            --radius: 14px;
        }

        /* Consistent sizing model. */
        * { box-sizing: border-box; }

        /* Full-page background and base typography. */
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: radial-gradient(circle at 20% 20%, #142b54, var(--bg) 55%);
            min-height: 100vh;
        }

        /* Main layout wrapper. */
        .container {
            width: min(1120px, 94vw);
            margin: 0 auto;
            padding: 28px 0 36px;
        }

        /* Header block above the search form. */
        .hero {
            display: grid;
            gap: 10px;
            margin-bottom: 22px;
        }

        h1 {
            margin: 0;
            font-size: clamp(1.7rem, 3vw, 2.4rem);
            letter-spacing: 0.4px;
        }

        /* Brand title row + icon. */
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            letter-spacing: 0.8px;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(145deg, var(--accent), var(--accent-2));
            box-shadow: 0 8px 20px rgba(0, 194, 255, 0.35);
        }

        .sub {
            color: var(--muted);
            margin: 0;
            max-width: 66ch;
        }

        /* Search form card. */
        .panel {
            background: linear-gradient(170deg, var(--panel), var(--panel-2));
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: var(--radius);
            padding: 16px;
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.3);
        }

        /* Responsive form layout. */
        .form-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr 1fr 0.8fr;
            gap: 10px;
            align-items: end;
        }

        .field {
            display: grid;
            gap: 6px;
        }

        label {
            font-size: 0.86rem;
            color: var(--muted);
        }

        /* Reusable input/select look. */
        input, select {
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: #0f1a30;
            color: var(--text);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.95rem;
        }

        input:focus, select:focus {
            outline: 2px solid rgba(0, 194, 255, 0.35);
            border-color: var(--accent);
        }

        /* Live feedback text (ready/error/searching). */
        .status {
            margin-top: 12px;
            min-height: 22px;
            color: var(--muted);
            font-size: 0.93rem;
        }

        .status.error { color: var(--danger); }

        /* Search results grid. */
        .results {
            margin-top: 16px;
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        }

        /* Individual movie card. */
        .card {
            background: rgba(9, 17, 32, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            display: grid;
            grid-template-rows: 330px auto;
        }

        /* Poster area with fallback background. */
        .poster {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background: #0f1a2e;
        }

        .content {
            padding: 12px;
            display: grid;
            gap: 8px;
        }

        .title {
            margin: 0;
            font-size: 1rem;
            line-height: 1.35;
        }

        .meta {
            color: var(--muted);
            font-size: 0.88rem;
        }

        .plot {
            margin: 0;
            font-size: 0.9rem;
            color: #d4dff6;
            line-height: 1.45;
        }

        .actions {
            margin-top: 4px;
        }

        /* Trailer button styling. */
        .trailer-link {
            display: inline-block;
            text-decoration: none;
            background: linear-gradient(130deg, var(--accent), #25edca);
            color: #05101f;
            font-weight: 700;
            border-radius: 9px;
            padding: 8px 10px;
            font-size: 0.84rem;
        }

        /* Tablet layout adjustments. */
        @media (max-width: 980px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }

            .form-grid .field:first-child {
                grid-column: 1 / -1;
            }

            .card {
                grid-template-rows: 280px auto;
            }
        }

        /* Mobile layout adjustments. */
        @media (max-width: 640px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .card {
                grid-template-rows: 250px auto;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Branding + product summary -->
    <header class="hero">
        <h1 class="brand"><span class="brand-mark"></span> CineScope</h1>
        <p class="sub">Search by movie title, IMDb ID, actor name, or broad keyword. Results come from OMDb and each search is stored in your MySQL database.</p>
    </header>

    <!-- Search controls and result area -->
    <section class="panel">
        <form id="search-form" class="form-grid">
            <div class="field">
                <label for="query">Keyword / Title / Actor / IMDb ID</label>
                <input id="query" name="query" type="text" placeholder="e.g. Interstellar, Keanu Reeves, tt0816692" required>
            </div>

            <div class="field">
                <label for="search_by">Search By</label>
                <select id="search_by" name="search_by">
                    <option value="any">Any (OMDb options)</option>
                    <option value="title">Exact Title</option>
                    <option value="actor">Actor Name</option>
                    <option value="imdb_id">IMDb ID</option>
                </select>
            </div>

            <div class="field">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">All</option>
                    <option value="movie">Movie</option>
                    <option value="series">Series</option>
                    <option value="episode">Episode</option>
                </select>
            </div>

            <div class="field">
                <label for="year">Year</label>
                <input id="year" name="year" type="number" min="1888" max="2100" placeholder="2024">
            </div>

        </form>

        <div id="status" class="status">Ready.</div>
        <div id="results" class="results"></div>
    </section>
</div>

<script>
    // DOM references.
    const form = document.getElementById('search-form');
    const statusEl = document.getElementById('status');
    const resultsEl = document.getElementById('results');
    const fallbackPoster = 'https://placehold.co/600x900/0f1a2e/8ea3cb?text=No+Poster';

    // Backend endpoint and client-side request controls.
    const endpoint = "{{ route('movies.search') }}";
    let debounceTimer = null;
    let activeController = null;

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        triggerSearch(true);
    });

    form.addEventListener('input', () => {
        triggerSearch(false);
    });

    form.addEventListener('change', () => {
        triggerSearch(true);
    });

    // Debounced trigger for typing; immediate trigger for select changes.
    function triggerSearch(immediate = false) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => runSearch(), immediate ? 0 : 350);
    }

    async function runSearch() {
        // Build query params from non-empty form fields.
        const formData = new FormData(form);
        const params = new URLSearchParams();

        for (const [key, value] of formData.entries()) {
            const trimmed = String(value).trim();
            if (trimmed !== '') {
                params.append(key, trimmed);
            }
        }

        // If query is empty, reset state and stop searching.
        if (!params.get('query')) {
            if (activeController) {
                activeController.abort();
                activeController = null;
            }
            setStatus('Start typing to search movies, actors, or IMDb IDs.');
            resultsEl.innerHTML = '';
            return;
        }

        // Avoid noisy requests for very short input.
        if (params.get('query').length < 2) {
            setStatus('Type at least 2 characters...');
            resultsEl.innerHTML = '';
            return;
        }

        // Cancel previous in-flight request to avoid stale UI updates.
        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        setLoading(true);
        setStatus('Searching OMDb...');

        // Fetch live results from Laravel JSON endpoint.
        try {
            const response = await fetch(`${endpoint}?${params.toString()}`, {
                method: 'GET',
                signal: activeController.signal,
                headers: {
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                setStatus(data.message || 'Search failed.', true);
                return;
            }

            renderResults(data.results || []);
            setStatus(`Found ${data.count} result(s). ${data.message || ''}`.trim());
        } catch (error) {
            // Ignore intentionally aborted requests.
            if (error.name === 'AbortError') {
                return;
            }
            setStatus('Network error while searching. Please try again.', true);
        } finally {
            activeController = null;
            setLoading(false);
        }
    }

    // Loading hook (kept simple; can be expanded for spinners later).
    function setLoading(state) {
        statusEl.dataset.loading = state ? '1' : '0';
    }

    // Update status text and optionally mark as error.
    function setStatus(message, isError = false) {
        statusEl.textContent = message;
        statusEl.classList.toggle('error', isError);
    }

    // Convert API results into card HTML.
    function renderResults(movies) {
        if (!movies.length) {
            resultsEl.innerHTML = '<p class="meta">No results to display.</p>';
            return;
        }

        const sortedMovies = [...movies].sort((a, b) => {
            return Number(hasRealPoster(b)) - Number(hasRealPoster(a));
        });

        resultsEl.innerHTML = sortedMovies.map((movie) => {
            // OMDb may return "N/A" for poster; use a fallback image then.
            const poster = movie.Poster && movie.Poster !== 'N/A'
                ? movie.Poster
                : fallbackPoster;

            const title = escapeHtml(movie.Title || 'Untitled');
            const rawTitle = movie.Title || 'Untitled';
            const rawYear = movie.Year || '';
            const year = escapeHtml(movie.Year || 'N/A');
            const type = escapeHtml(movie.Type || 'N/A');
            const imdb = escapeHtml(movie.imdbID || 'N/A');
            const actors = escapeHtml(movie.Actors || 'N/A');
            const plot = escapeHtml(movie.Plot || 'No plot available.');
            const genre = escapeHtml(movie.Genre || 'N/A');
            const rating = escapeHtml(movie.imdbRating || 'N/A');
            const trailerUrl = makeTrailerUrl(rawTitle, rawYear);

            return `
                <article class="card">
                    <img class="poster" src="${poster}" alt="${title} poster" loading="lazy" onerror="handlePosterError(event)">
                    <div class="content">
                        <h3 class="title">${title}</h3>
                        <div class="meta">${year} • ${type.toUpperCase()} • IMDb: ${imdb}</div>
                        <div class="meta">Genre: ${genre} | Rating: ${rating}</div>
                        <div class="meta">Actors: ${actors}</div>
                        <p class="plot">${plot}</p>
                        <div class="actions">
                            <a class="trailer-link" href="${trailerUrl}" target="_blank" rel="noopener noreferrer">Watch Trailer</a>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    }

    // True when OMDb gives a usable poster URL.
    function hasRealPoster(movie) {
        return Boolean(movie?.Poster && movie.Poster !== 'N/A');
    }

    // Opens YouTube search results for the movie trailer.
    function makeTrailerUrl(title, year) {
        const query = `${title} ${year} official trailer`.trim();
        return `https://www.youtube.com/results?search_query=${encodeURIComponent(query)}`;
    }

    // Swaps broken poster URLs with a safe placeholder image.
    function handlePosterError(event) {
        const img = event.target;
        if (img.src === fallbackPoster) {
            return;
        }
        img.onerror = null;
        img.src = fallbackPoster;
    }

    // Escapes dynamic text before injecting into HTML.
    function escapeHtml(value) {
        return value
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
    }
</script>
</body>
</html>
