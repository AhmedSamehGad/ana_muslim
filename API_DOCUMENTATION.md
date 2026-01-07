# 📚 Ana Muslim API Documentation
        
**Version**: 1.0.0  
**Base URL**: `http://localhost:8000/api`  
**Last Updated**: 2026-01-07

## 🔐 Authentication

| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
| `POST` | `/register` | `Api\UserController@register` | Register a new user | No | email, password, name |
| `POST` | `/login` | `Api\UserController@login` | Login existing user | No | email, password |
| `GET` | `/user` | `None` | Get authenticated user info (Sanctum) | Required | None |

## 📖 Quran Endpoints

| Method | Endpoint | Controller | Description | Parameters |
|--------|----------|------------|-------------|------------|
| `GET` | `/juz-with-suras` | `Api\SuraController@getJuzWithSuras` | Get all Juz with their Surahs | None |
| `GET` | `/juz-with-suras-ayahs` | `Api\SuraController@getJuzWithSurasAyahs` | Get all Juz with Surahs and Ayahs | None |
| `GET` | `/juz/{juzNumber}/surahs` | `Api\SuraController@getSurahsInJuz` | Get all Surahs in a specific Juz | juzNumber (1-30) |
| `GET` | `/juz/{juzNumber}/ayahs` | `Api\SuraController@getAyahsInJuz` | Get all Ayahs in a specific Juz | juzNumber (1-30) |
| `GET` | `/surah/{id}` | `Api\SuraController@getSurahById` | Get Surah by ID | id (1-114) |
| `GET` | `/surah/name/{surahName}` | `Api\SuraController@getAyahsInSurah` | Get Ayahs in Surah by name | surahName (e.g., 'Al-Fatihah') |
| `GET` | `/surah/{surahName}/ayahs/paginated` | `Api\SuraController@getAyahsInSurahPaginated` | Get paginated Ayahs in Surah | surahName, ?per_page=10, ?page=1 |
| `GET` | `/surahs/list` | `Api\SuraController@getAllSurahs` | Get list of all Surahs | None |
| `GET` | `/ayah/{surahName}/{ayahNumber}` | `Api\SuraController@getAyah` | Get specific Ayah by Surah & Ayah number | surahName, ayahNumber |
| `GET` | `/search/ayahs` | `Api\SuraController@searchAyahs` | Search Ayahs by Arabic text | ?q=search_term |
| `GET` | `/quran/statistics` | `Api\SuraController@getQuranStatistics` | Get Quran statistics | None |

## 📜 Hadith Endpoints

### Collections
| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
| `GET` | `/collections` | `Api\HadithController@getAllCollections` | Get all hadith collections | No | None |
| `GET` | `/collections/{id}` | `Api\HadithController@getCollectionById` | Get collection by ID | No | id |
| `GET` | `/collections/name/{name}` | `Api\HadithController@getCollectionByName` | Get collection by name | No | name (e.g., 'bukhari', 'muslim') |
| `GET` | `/collections/{collectionId}/hadiths` | `Api\HadithController@getHadithsInCollection` | Get all hadiths in a collection | No | collectionId |
| `GET` | `/collections/{collectionId}/hadiths/paginated` | `Api\HadithController@getHadithsInCollectionPaginated` | Get paginated hadiths in collection | No | collectionId, ?per_page=10, ?page=1 |
| `GET` | `/collections/name/{collectionName}/hadiths` | `Api\HadithController@getHadithsByCollectionName` | Get hadiths by collection name | No | collectionName |

### Public Hadiths
| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
| `GET` | `/hadiths` | `Api\HadithController@getAllHadiths` | Get all hadiths (paginated) | No | ?per_page=10, ?page=1 |
| `GET` | `/hadiths/{id}` | `Api\HadithController@getHadithById` | Get specific hadith by ID | No | id |
| `GET` | `/hadiths/random` | `Api\HadithController@getRandomHadith` | Get random hadith | No | None |
| `GET` | `/hadiths/daily` | `Api\HadithController@getDailyHadith` | Get daily hadith (changes daily) | No | None |
| `GET` | `/hadiths/search` | `Api\HadithController@searchHadiths` | Search hadiths by text | No | ?q=search_term |
| `GET` | `/hadiths/narrator/{narratorName}` | `Api\HadithController@searchHadithsByNarrator` | Search hadiths by narrator | No | narratorName |
| `GET` | `/hadiths/statistics` | `Api\HadithController@getHadithStatistics` | Get hadith statistics | No | None |

### Admin Hadiths (Protected)
| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
| `POST` | `/hadiths` | `Api\HadithController@createHadith` | Create new hadith (Admin only) | Required | JSON body: text, narrator, collection_id, etc. |
| `PUT` | `/hadiths/{id}` | `Api\HadithController@updateHadith` | Update existing hadith (Admin only) | Required | id, JSON body |
| `DELETE` | `/hadiths/{id}` | `Api\HadithController@deleteHadith` | Delete hadith (Admin only) | Required | id |

## 📋 Status Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request - Invalid parameters |
| 401 | Unauthorized - Authentication required |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource not found |
| 422 | Validation Error - Invalid input data |
| 500 | Internal Server Error |
