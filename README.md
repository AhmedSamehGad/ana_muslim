# Ana Muslim API

A Laravel API for the Quran and for hadith collections: the full Quran text with tashkeel, surah by surah and ayah by ayah, the thirty juz, ten hadith collections, search, pagination, and token authentication for the write endpoints.

It is the back end for a mobile app called Ana Muslim. There is no front end in this repository: the only page it serves is Laravel's welcome screen, and everything useful is under `/api`.

- Full API reference with request and response examples: [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- Stack: PHP 8.2+, Laravel 11, Laravel Sanctum
- Data: 114 surahs, 6236 ayahs, 30 juz, 10 hadith collections, 42 hadiths

## What works

- **Quran.** List the surahs, read one surah with all its ayahs, read a single ayah, search the ayah text, and walk the thirty juz with their surahs and ayahs. Statistics include the totals and the longest and shortest surah.
- **Hadith.** List and paginate hadiths, read one in full, get a random hadith or the hadith of the day, search the text, search by narrator, and browse collections with their counts.
- **Auth.** Register, log in and log out with Sanctum tokens. Reading needs no token; writing hadiths does.
- **Seeding.** The seeders load the whole Quran, the juz boundaries, the surah-to-juz mapping, the ten collection records and the forty-two Nawawi hadiths, in Arabic.

## What is not built

- No front end, no mobile app in this repository.
- No roles: any authenticated user can create, edit and delete hadiths.
- Nine of the ten collections are named but empty; only 40 Hadith Nawawi has hadiths.
- No password reset (there is no email column), no email verification, no rate limiting.
- Mushaf page numbers are not in the data, so `page_number` comes back as `"Unknown"`. `revelation_type` is derived from the surah's `place` (Meccan or Medinan) and each ayah's `juz_number` is resolved from the juz ranges.

## Requirements

- PHP 8.2 or newer with the usual Laravel extensions (`mbstring`, `pdo`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- Composer 2
- MySQL, or SQLite for a quick local run

## Getting started

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Point the database at MySQL by editing `DB_*` in `.env`, or use SQLite for a throwaway database:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

Create the schema and load the data, then serve:

```bash
touch database/database.sqlite   # SQLite only
php artisan migrate --seed
php artisan serve                # http://localhost:8000
```

Seeding takes a few seconds and loads 114 surahs, 6236 ayahs, 30 juz, 10 collections and 42 hadiths.

Check it is alive:

```bash
curl http://localhost:8000/api/quran/statistics
curl http://localhost:8000/api/surahs/list
curl http://localhost:8000/api/hadiths/random
```

## Project layout

```
API_DOCUMENTATION.md      full endpoint reference with examples
backend/
  app/Http/Controllers/Api/
    SuraController.php    every Quran endpoint
    HadithController.php  hadiths, collections, statistics, writes
    UserController.php    register, login, logout
  app/Models/             Sura, Ayah, Juz, Collection, Hadith, User
  database/migrations/    users, tokens, suras, ayahs, juz, collections, hadiths
  database/seeders/       the Quran and hadith seeders, one file per surah
  routes/api.php          all thirty routes
  quran-text-main/        upstream Quran text dataset, kept as a reference copy
```

## Data

The Quran text is seeded from `backend/database/seeders/Suras/`, one seeder per surah, plus `SuraSeeder` for the surah records and `JuzTableSeeder` for the thirty juz ranges. The hadith text is seeded from `CollectionsTableSeeder` and `HadithsTableSeeder`. The `quran-text-main` folder is a third-party dataset kept alongside for reference; it carries its own licence and is not read at runtime.

## Licence

MIT. See [LICENSE](LICENSE).
