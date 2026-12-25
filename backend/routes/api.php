<?php

use App\Http\Controllers\Api\SuraController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\HadithController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [UserController::class, 'logout']);

// ==================== QURAN ROUTES ====================
// Juz Routes
Route::get('/juz-with-suras', [SuraController::class, 'getJuzWithSuras']);
Route::get('/juz-with-suras-ayahs', [SuraController::class, 'getJuzWithSuraAndSuraWithAyahs']);
Route::get('/juz/{juzNumber}/surahs', [SuraController::class, 'getSurahsInJuz']);
Route::get('/juz/{juzNumber}/ayahs', [SuraController::class, 'getAyahsInJuz']);

// Surah Routes
Route::get('/surah/{id}', [SuraController::class, 'getSurahById']);
Route::get('/surah/name/{surahName}', [SuraController::class, 'getAyahsInSurah']);
Route::get('/surah/{surahName}/ayahs/paginated', [SuraController::class, 'getAyahsInSurahPaginated']);

// Ayah Routes
Route::get('/ayah/{surahName}/{ayahNumber}', [SuraController::class, 'getAyah']);
Route::get('/search/ayahs', [SuraController::class, 'searchAyahs']);

// Statistics and Meta Routes
Route::get('/quran/statistics', [SuraController::class, 'getQuranStatistics']);
Route::get('/surahs/list', [SuraController::class, 'getAllSurahs']);

// ==================== HADITH ROUTES ====================
// Hadith Routes
Route::get('/hadiths', [HadithController::class, 'getAllHadiths']);

// Fixed paths must be declared before /hadiths/{id}, otherwise Laravel matches
// "random", "daily", "search" and "statistics" as the {id} parameter.
Route::get('/hadiths/random', [HadithController::class, 'getRandomHadith']);
Route::get('/hadiths/daily', [HadithController::class, 'getDailyHadith']);
Route::get('/hadiths/search', [HadithController::class, 'searchHadiths']);
Route::get('/hadiths/statistics', [HadithController::class, 'getHadithStatistics']);
Route::get('/hadiths/narrator/{narratorName}', [HadithController::class, 'searchByNarrator']);

Route::get('/hadiths/{id}', [HadithController::class, 'getHadithById']);

// Collection Routes
Route::get('/collections', [HadithController::class, 'getAllCollections']);
Route::get('/collections/{id}', [HadithController::class, 'getCollectionById']);
Route::get('/collections/name/{name}', [HadithController::class, 'getCollectionByName']);

// Collection-Hadith Routes
Route::get('/collections/{collectionId}/hadiths', [HadithController::class, 'getHadithsByCollectionId']);
Route::get('/collections/{collectionId}/hadiths/paginated', [HadithController::class, 'getHadithsByCollectionPaginated']);
Route::get('/collections/name/{collectionName}/hadiths', [HadithController::class, 'getHadithsByCollectionName']);

// Admin CRUD Routes (protected with auth middleware)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/hadiths', [HadithController::class, 'createHadith']);
    Route::put('/hadiths/{id}', [HadithController::class, 'updateHadith']);
    Route::delete('/hadiths/{id}', [HadithController::class, 'deleteHadith']);
});