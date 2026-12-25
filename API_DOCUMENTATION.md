# Ana Muslim API

A read-mostly REST API for the Quran and for hadith collections, built with Laravel 11 and Laravel Sanctum.

- Base URL in development: `http://localhost:8000/api`
- All responses are JSON, UTF-8, with Arabic characters left unescaped.
- No authentication is required for reading. Writing hadiths requires a Sanctum token.

## Response envelope

Every successful response has the same shape:

```json
{
  "success": true,
  "message": "All Surahs retrieved successfully",
  "data": { },
  "status": 200
}
```

Every error has the same shape, with the HTTP status repeated in `status`:

```json
{
  "success": false,
  "message": "Surah not found: البقرة",
  "data": null,
  "status": 404
}
```

Requests that fail authentication return Laravel's own JSON body, not this envelope:

```json
{ "message": "Unauthenticated." }
```

## Authentication

Registration and login are open. Both take and return JSON.

| Method | Endpoint | Auth | Body |
|---|---|---|---|
| POST | `/register` | no | `user_name`, `age`, `password` |
| POST | `/login` | no | `user_name`, `password` |
| POST | `/logout` | token | none |
| GET | `/user` | token | none |

`user_name` is the only identifier: there is no email column, no verification and no password reset.

Register:

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"user_name":"ahmed","age":20,"password":"secret123"}'
```

```json
{
  "message": "User registered successfully",
  "user": { "user_name": "ahmed", "age": 20, "updated_at": "...", "created_at": "..." }
}
```

Login returns a Sanctum token. Tokens do not expire.

```json
{ "message": "Login successful", "token": "3|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" }
```

Send it as `Authorization: Bearer <token>` on the protected routes. Logout revokes the token that made the call:

```json
{ "message": "Logout successful" }
```

## Quran endpoints

All open, no authentication. Surahs can be addressed by their numeric id (1 to 114) or by their Arabic name.

| Method | Endpoint | What it returns |
|---|---|---|
| GET | `/surahs/list` | All 114 surahs with number, name, ayah count |
| GET | `/surah/{id}` | One surah with all of its ayahs |
| GET | `/surah/name/{surahName}` | The ayahs of a surah, looked up by Arabic name |
| GET | `/surah/{surahName}/ayahs/paginated` | The ayahs of a surah, paginated (`page`, `per_page`, default 10, max 100) |
| GET | `/ayah/{surahName}/{ayahNumber}` | One ayah by surah name and ayah number |
| GET | `/search/ayahs` | Text search across ayah text (`q`, at least 2 characters; `limit`, default 50, max 100) |
| GET | `/quran/statistics` | Totals, plus the longest and shortest surah |
| GET | `/juz-with-suras` | All 30 juz, each with its surahs |
| GET | `/juz-with-suras-ayahs` | All 30 juz with their surahs and every ayah nested inside |
| GET | `/juz/{juzNumber}/surahs` | The surahs inside one juz (1 to 30) |
| GET | `/juz/{juzNumber}/ayahs` | Every ayah inside one juz (1 to 30) |

`GET /api/surahs/list`

```json
{
  "success": true,
  "message": "All Surahs retrieved successfully",
  "data": {
    "total_surahs": 114,
    "surahs": [
      { "surah_id": 1, "surah_number": 1, "surah_name": "الفاتحة", "surah_name_arabic": "الفاتحة", "total_ayahs": 7, "revelation_type": "Meccan" }
    ]
  },
  "status": 200
}
```

`GET /api/surah/1`

```json
{
  "success": true,
  "message": "Surah retrieved successfully",
  "data": {
    "surah_id": 1,
    "surah_number": 1,
    "surah_name": "الفاتحة",
    "surah_name_arabic": "الفاتحة",
    "total_ayahs": 7,
    "revelation_type": "Meccan",
    "ayahs": [
      { "ayah_id": 1, "ayah_number": 1, "text": "بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ", "juz_number": 1, "page_number": "Unknown" }
    ]
  },
  "status": 200
}
```

`GET /api/ayah/{surahName}/{ayahNumber}`

```json
{
  "success": true,
  "message": "Ayah retrieved successfully",
  "data": {
    "surah_id": 1,
    "surah_number": 1,
    "surah_name": "الفاتحة",
    "surah_name_arabic": "الفاتحة",
    "ayah_id": 1,
    "ayah_number": 1,
    "text": "بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ"
  },
  "status": 200
}
```

`GET /api/search/ayahs?q=الرحمن`

```json
{
  "success": true,
  "message": "Search results retrieved successfully",
  "data": {
    "search_query": "الرحمن",
    "total_results": 1,
    "limit_applied": 50,
    "results": [
      {
        "surah_id": 1,
        "surah_name": "الفاتحة",
        "ayah_id": 1,
        "ayah_number": 1,
        "text": "بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ",
        "juz_number": 1,
        "full_reference": "الفاتحة 1"
      }
    ]
  },
  "status": 200
}
```

`GET /api/juz/1/ayahs`

```json
{
  "success": true,
  "message": "Ayahs in Juz 1 retrieved successfully",
  "data": {
    "juz_id": 1,
    "juz_number": "1",
    "total_ayahs": 293,
    "total_suras": 2,
    "ayahs": [
      { "surah_id": 1, "surah_name": "الفاتحة", "ayah_id": 1, "ayah_number": 1, "text": "بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ", "juz_number": "1", "full_reference": "الفاتحة 1" }
    ]
  },
  "status": 200
}
```

`GET /api/quran/statistics`

```json
{
  "success": true,
  "message": "Quran statistics retrieved successfully",
  "data": {
    "total_surahs": 114,
    "total_ayahs": 6236,
    "total_juz": 30,
    "longest_surah": { "surah_id": 2, "surah_name": "البقرة", "total_ayahs": 286 },
    "shortest_surah": { "surah_id": 103, "surah_name": "العصر", "total_ayahs": 3 },
    "surahs_breakdown": [
      { "surah_id": 1, "surah_name": "الفاتحة", "total_ayahs": 7 }
    ]
  },
  "status": 200
}
```

## Hadith endpoints

Reading is open. Collections group hadiths; the seeded data has ten collections, one of which (40 Hadith Nawawi) holds 42 hadiths.

| Method | Endpoint | What it returns |
|---|---|---|
| GET | `/hadiths` | All hadiths, paginated (`page`, `per_page`, default 10, max 100) |
| GET | `/hadiths/{id}` | One hadith in full |
| GET | `/hadiths/random` | A random hadith |
| GET | `/hadiths/daily` | The hadith of the day, chosen by day of year |
| GET | `/hadiths/search` | Text search in the hadith body (`q`, at least 2 characters) |
| GET | `/hadiths/narrator/{narratorName}` | Hadiths by narrator, partial match |
| GET | `/hadiths/statistics` | Totals, the largest collection, and the most frequent narrators |
| GET | `/collections` | All collections with their hadith counts |
| GET | `/collections/{id}` | One collection with a preview of its hadiths |
| GET | `/collections/name/{name}` | One collection by its slug, for example `40-hadith-nawawi` |
| GET | `/collections/{collectionId}/hadiths` | The hadiths of a collection, paginated |
| GET | `/collections/{collectionId}/hadiths/paginated` | The same, with an explicit pagination envelope |
| GET | `/collections/name/{collectionName}/hadiths` | The hadiths of a collection addressed by slug |

`GET /api/hadiths?per_page=1`

```json
{
  "success": true,
  "message": "Hadiths retrieved successfully",
  "data": {
    "total_hadiths": 42,
    "current_page": 1,
    "per_page": 1,
    "last_page": 42,
    "hadiths": [
      { "id": 1, "hadith_preview": "الحديث الأول …", "narrator": "أبو حفص عمر بن الخطاب", "reference": "Various Sources", "created_at": "2026-12-25 19:13:40" }
    ]
  },
  "status": 200
}
```

`GET /api/hadiths/random`

```json
{
  "success": true,
  "message": "Random hadith retrieved successfully",
  "data": {
    "id": 6,
    "hadith": "الحديث السادس …",
    "description_preview": "شرح وفوائد الحديث …",
    "narrator": "النعمان بن بشير",
    "reference": "البخاري ومسلم"
  },
  "status": 200
}
```

`GET /api/hadiths/daily` adds `day_of_year` and returns the full `hadith` and `description` of that day's hadith.

`GET /api/hadiths/statistics`

```json
{
  "success": true,
  "message": "Hadith statistics retrieved successfully",
  "data": {
    "total_hadiths": 42,
    "total_collections": 10,
    "largest_collection": { "collection_id": 1, "collection_name": "40-hadith-nawawi", "arabic_name": "الأربعون النووية", "total_hadiths": 42 },
    "collections_breakdown": [ { "collection_id": 1, "collection_name": "40-hadith-nawawi", "arabic_name": "الأربعون النووية", "total_hadiths": 42 } ],
    "top_narrators": [ { "narrator": "أبو هريرة", "hadith_count": 9 } ]
  },
  "status": 200
}
```

`GET /api/collections`

```json
{
  "success": true,
  "message": "Collections retrieved successfully",
  "data": {
    "total_collections": 10,
    "collections": [
      { "id": 1, "name": "40-hadith-nawawi", "english_name": "40 Hadith Nawawi", "arabic_name": "الأربعون النووية", "description": "A compilation of forty hadiths …", "total_hadiths": 42 }
    ]
  },
  "status": 200
}
```

### Writing hadiths (token required)

| Method | Endpoint | Body |
|---|---|---|
| POST | `/hadiths` | `collection_id` (must exist), `hadith`, `description`, optional `narrator`, `reference` |
| PUT | `/hadiths/{id}` | Any of `collection_id`, `hadith`, `description`, `narrator`, `reference` |
| DELETE | `/hadiths/{id}` | none |

```bash
curl -X POST http://localhost:8000/api/hadiths \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"collection_id":1,"hadith":"…","description":"…","narrator":"…","reference":"…"}'
```

Any authenticated user can write: there are no roles or admin accounts in the schema.

## Status codes

| Code | Meaning |
|---|---|
| 200 | Success |
| 201 | Created (register, create hadith) |
| 400 | Bad request, including a failed validation in the Quran and hadith search endpoints |
| 401 | Missing or revoked token |
| 404 | Surah, ayah, collection or hadith not found |
| 422 | Validation error from `register` and `login` |
| 500 | Unexpected server error |

## Notes on the data

- **Search is diacritics-sensitive.** The ayah text is stored with full tashkeel, so `q=الرحمن` will not match `الرَّحْمَنِ`. Search for the vocalised form, or search a fragment without diacritics where the text has none.
- **`juz_number` is resolved, not stored.** The ayahs table has no juz column, so every ayah's juz comes from the juz table's ayah ranges. That covers `/search/ayahs`, `/surah/{id}`, `/surah/name/{name}`, the paginated ayah list and `/ayah/{surahName}/{ayahNumber}`.
- **`revelation_type` is derived from `place`.** The surahs table stores Mecca or Medina in `place`; `revelation_type` returns `"Meccan"` or `"Medinan"` from it. 86 surahs are Meccan and 28 Medinan.
- **`page_number` comes back as `"Unknown"`.** Mushaf page numbers are not in the data.
- **Nine of the ten seeded collections have no hadiths.** Only 40 Hadith Nawawi is populated, with 42 hadiths.
- The seeded Quran is complete: 114 surahs, 6236 ayahs, 30 juz.
