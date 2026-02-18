# CineScope

CineScope is a Laravel movie search web app powered by the OMDb API.

## Features

- Live AJAX search (no search button needed)
- Search by:
  - Any keyword
  - Exact title
  - Actor name
  - IMDb ID
- Optional filters:
  - Type (`movie`, `series`, `episode`)
  - Year
- Responsive UI for desktop and mobile
- Trailer button for each result (opens YouTube trailer search)
- Broken poster fallback image handling
- Search history saved to MySQL (`movie_searches` table)

## Tech Stack

- Laravel 12
- PHP
- MySQL
- Blade + vanilla JavaScript (AJAX)
- OMDb API

## Project Structure (Custom Files)

- `app/Http/Controllers/MovieSearchController.php`
- `app/Services/OmdbService.php`
- `app/Models/MovieSearch.php`
- `database/migrations/2026_02_18_034500_create_movie_searches_table.php`
- `resources/views/movies/index.blade.php`
- `routes/web.php`

## Setup

1. Install dependencies:

```bash
composer install
```

2. Create env file:

```bash
cp .env.example .env
```

3. Set environment values in `.env`:

```env
APP_NAME=CineScope
APP_URL=http://localhost:8000

DB_CONNECTION=
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

OMDB_BASE_URL=http://www.omdbapi.com/
OMDB_API_KEY=YOUR_OMDB_API_KEY
```

4. Generate app key:

```bash
php artisan key:generate
```

5. Run migrations:

```bash
php artisan migrate
```

6. Start server:

```bash
php artisan serve
```

## API Note

This app uses the OMDb API for movie data.

Example API format:

```text
http://www.omdbapi.com/?i=tt3896198&apikey=YOUR_OMDB_API_KEY
```

## Search History Table

Saved fields in `movie_searches`:

- `query`
- `search_by`
- `year`
- `type`
- `result_count`
- timestamps

## Tests

```bash
php artisan test
```
