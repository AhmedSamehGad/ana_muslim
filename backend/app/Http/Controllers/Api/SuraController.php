<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Juz;
use App\Models\Sura;
use App\Models\Ayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SuraController extends Controller
{
    // ==================== JUZ ENDPOINTS ====================
    
    /**
     * Get all Juz with their Surahs
     */
    public function getJuzWithSuras()
    {
        try {
            $juzWithSuras = Juz::with('suras')->orderBy('juz_number')->get();

            $result = $juzWithSuras->map(function ($juz) {
                return [
                    'juz_id' => $juz->id,
                    'juz_number' => $juz->juz_number,
                    'total_suras' => $juz->suras->count(),
                    'suras' => $juz->suras->map(function ($sura) {
                        return [
                            'surah_id' => $sura->id,
                            'surah_name' => $sura->name,
                            'surah_name_arabic' => $sura->arabic_name ?? $sura->name,
                        ];
                    }),
                ];
            });

            return $this->successResponse($result, 'Juz with Surahs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Juz data', 500);
        }
    }

    /**
     * Get all Juz with Surahs and their Ayahs
     */
    public function getJuzWithSuraAndSuraWithAyahs()
    {
        try {
            $juzWithSurasAndAyahs = Juz::with(['suras.ayahs' => function($query) {
                $query->orderBy('ayah_number');
            }])->orderBy('juz_number')->get();

            $result = $juzWithSurasAndAyahs->map(function ($juz) {
                return [
                    'juz_id' => $juz->id,
                    'juz_number' => $juz->juz_number,
                    'total_suras' => $juz->suras->count(),
                    'total_ayahs' => $juz->suras->sum(function($sura) {
                        return $sura->ayahs->count();
                    }),
                    'suras' => $juz->suras->map(function ($sura) {
                        return [
                            'surah_id' => $sura->id,
                            'surah_name' => $sura->name,
                            'total_ayahs_in_surah' => $sura->ayahs->count(),
                            'sample_ayahs' => $sura->ayahs->take(3)->map(function ($ayah) {
                                return [
                                    'ayah_number' => $ayah->ayah_number,
                                    'text' => $ayah->text,
                                ];
                            }),
                        ];
                    }),
                ];
            });

            return $this->successResponse($result, 'Juz with Surahs and Ayahs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Juz data', 500);
        }
    }

    /**
     * Get all Surahs in a specific Juz
     */
    public function getSurahsInJuz($juzNumber)
    {
        // Validate juz number
        if (!is_numeric($juzNumber) || $juzNumber < 1 || $juzNumber > 30) {
            return $this->errorResponse('Invalid juz number. Please provide a number between 1 and 30.', 400);
        }

        try {
            $juz = Juz::with(['suras' => function($query) {
                $query->orderBy('id');
            }])->where('juz_number', $juzNumber)->first();

            if (!$juz) {
                return $this->errorResponse('Juz not found', 404);
            }

            $result = [
                'juz_id' => $juz->id,
                'juz_number' => $juz->juz_number,
                'total_suras' => $juz->suras->count(),
                'suras' => $juz->suras->map(function ($sura) {
                    return [
                        'surah_id' => $sura->id,
                        'surah_number' => $sura->surah_number ?? $sura->id,
                        'surah_name' => $sura->name,
                        'surah_name_arabic' => $sura->arabic_name ?? $sura->name,
                        'total_ayahs' => $sura->ayahs_count ?? $sura->ayahs->count(),
                    ];
                }),
            ];

            return $this->successResponse($result, 'Surahs in Juz ' . $juzNumber . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Surahs data', 500);
        }
    }

    /**
     * Get all Ayahs in a specific Juz
     */
    public function getAyahsInJuz($juzNumber)
    {
        // Validate juz number
        if (!is_numeric($juzNumber) || $juzNumber < 1 || $juzNumber > 30) {
            return $this->errorResponse('Invalid juz number. Please provide a number between 1 and 30.', 400);
        }

        try {
            $juz = Juz::with(['suras.ayahs' => function($query) {
                $query->orderBy('ayah_number');
            }])->where('juz_number', $juzNumber)->first();

            if (!$juz) {
                return $this->errorResponse('Juz not found', 404);
            }

            $ayahs = [];
            foreach ($juz->suras as $sura) {
                foreach ($sura->ayahs as $ayah) {
                    $ayahs[] = [
                        'surah_id' => $sura->id,
                        'surah_name' => $sura->name,
                        'ayah_id' => $ayah->id,
                        'ayah_number' => $ayah->ayah_number,
                        'text' => $ayah->text,
                        'juz_number' => $juzNumber,
                        'full_reference' => $sura->name . ' ' . $ayah->ayah_number,
                    ];
                }
            }

            $result = [
                'juz_id' => $juz->id,
                'juz_number' => $juzNumber,
                'total_ayahs' => count($ayahs),
                'total_suras' => $juz->suras->count(),
                'ayahs' => $ayahs,
            ];

            return $this->successResponse($result, 'Ayahs in Juz ' . $juzNumber . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Ayahs data', 500);
        }
    }

    // ==================== SURAH ENDPOINTS ====================
    
    /**
     * Get Surah by ID
     */
    public function getSurahById($id)
    {
        try {
            $surah = Sura::with(['ayahs' => function($query) {
                $query->orderBy('ayah_number');
            }])->find($id);

            if (!$surah) {
                return $this->errorResponse('Surah not found', 404);
            }

            $juzNumberFor = $this->juzNumberResolver();

            $result = [
                'surah_id' => $surah->id,
                'surah_number' => $surah->surah_number ?? $surah->id,
                'surah_name' => $surah->name,
                'surah_name_arabic' => $surah->arabic_name ?? $surah->name,
                'total_ayahs' => $surah->ayahs->count(),
                'revelation_type' => $surah->revelation_type ?? 'Unknown',
                'ayahs' => $surah->ayahs->map(function ($ayah) use ($juzNumberFor) {
                    return [
                        'ayah_id' => $ayah->id,
                        'ayah_number' => $ayah->ayah_number,
                        'text' => $ayah->text,
                        'juz_number' => $juzNumberFor($ayah) ?? 'Unknown',
                        'page_number' => $ayah->page_number ?? 'Unknown',
                    ];
                }),
            ];

            return $this->successResponse($result, 'Surah retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Surah data', 500);
        }
    }

    /**
     * Get all Ayahs in a Surah by name
     */
    public function getAyahsInSurah($surahName)
    {
        $decodedSurahName = urldecode($surahName);
        
        try {
            $surah = Sura::with(['ayahs' => function($query) {
                $query->orderBy('ayah_number');
            }])
            ->whereRaw('LOWER(name) = ?', [strtolower($decodedSurahName)])
            ->orWhere('name', 'LIKE', '%' . $decodedSurahName . '%')
            ->first();

            if (!$surah) {
                return $this->errorResponse('Surah not found: ' . $decodedSurahName, 404);
            }

            $juzNumberFor = $this->juzNumberResolver();

            $result = [
                'surah_id' => $surah->id,
                'surah_number' => $surah->surah_number ?? $surah->id,
                'surah_name' => $surah->name,
                'surah_name_arabic' => $surah->arabic_name ?? $surah->name,
                'total_ayahs' => $surah->ayahs->count(),
                'revelation_type' => $surah->revelation_type ?? 'Unknown',
                'ayahs' => $surah->ayahs->map(function ($ayah) use ($juzNumberFor) {
                    return [
                        'ayah_id' => $ayah->id,
                        'ayah_number' => $ayah->ayah_number,
                        'text' => $ayah->text,
                        'juz_number' => $juzNumberFor($ayah) ?? 'Unknown',
                        'page_number' => $ayah->page_number ?? 'Unknown',
                    ];
                }),
            ];

            return $this->successResponse($result, 'Ayahs in ' . $surah->name . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Ayahs data', 500);
        }
    }

    /**
     * Get paginated Ayahs in a Surah
     */
    public function getAyahsInSurahPaginated($surahName, Request $request)
    {
        $decodedSurahName = urldecode($surahName);
        $perPage = $request->query('per_page', 20);
        $page = $request->query('page', 1);
        
        // Validate per_page
        if ($perPage > 100) {
            $perPage = 100;
        }

        try {
            $surah = Sura::whereRaw('LOWER(name) = ?', [strtolower($decodedSurahName)])
                         ->orWhere('name', 'LIKE', '%' . $decodedSurahName . '%')
                         ->first();

            if (!$surah) {
                return $this->errorResponse('Surah not found: ' . $decodedSurahName, 404);
            }

            $ayahs = Ayah::where('sura_id', $surah->id)
                         ->orderBy('ayah_number')
                         ->paginate($perPage, ['*'], 'page', $page);

            $juzNumberFor = $this->juzNumberResolver();

            $result = [
                'surah_id' => $surah->id,
                'surah_number' => $surah->surah_number ?? $surah->id,
                'surah_name' => $surah->name,
                'surah_name_arabic' => $surah->arabic_name ?? $surah->name,
                'total_ayahs' => $ayahs->total(),
                'current_page' => $ayahs->currentPage(),
                'per_page' => $ayahs->perPage(),
                'last_page' => $ayahs->lastPage(),
                'ayahs' => $ayahs->map(function ($ayah) use ($juzNumberFor) {
                    return [
                        'ayah_id' => $ayah->id,
                        'ayah_number' => $ayah->ayah_number,
                        'text' => $ayah->text,
                        'juz_number' => $juzNumberFor($ayah) ?? 'Unknown',
                        'page_number' => $ayah->page_number ?? 'Unknown',
                    ];
                }),
            ];

            return $this->successResponse($result, 'Paginated Ayahs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve paginated Ayahs', 500);
        }
    }

    /**
     * Get all Surahs list
     */
    public function getAllSurahs()
    {
        try {
            $surahs = Sura::orderBy('id')->get(['id', 'name', 'place', 'total_ayahs']);

            $result = [
                'total_surahs' => $surahs->count(),
                'surahs' => $surahs->map(function ($surah) {
                    return [
                        'surah_id' => $surah->id,
                        'surah_number' => $surah->surah_number ?? $surah->id,
                        'surah_name' => $surah->name,
                        'surah_name_arabic' => $surah->arabic_name ?? $surah->name,
                        'total_ayahs' => $surah->total_ayahs ?? 0,
                        'revelation_type' => $surah->revelation_type ?? 'Unknown',
                    ];
                }),
            ];

            return $this->successResponse($result, 'All Surahs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Surahs list', 500);
        }
    }

    // ==================== AYAH ENDPOINTS ====================
    
    /**
     * Get specific Ayah by Surah name and Ayah number
     */
    public function getAyah($surahName, $ayahNumber)
    {
        $decodedSurahName = urldecode($surahName);
        
        if (!is_numeric($ayahNumber) || $ayahNumber < 1) {
            return $this->errorResponse('Invalid ayah number', 400);
        }

        try {
            $surah = Sura::whereRaw('LOWER(name) = ?', [strtolower($decodedSurahName)])
                         ->first();

            if (!$surah) {
                return $this->errorResponse('Surah not found: ' . $decodedSurahName, 404);
            }

            $ayah = Ayah::where('sura_id', $surah->id)
                        ->where('ayah_number', $ayahNumber)
                        ->first();

            if (!$ayah) {
                return $this->errorResponse('Ayah not found in ' . $surah->name, 404);
            }

            $juzNumberFor = $this->juzNumberResolver();

            $result = [
                'surah_id' => $surah->id,
                'surah_number' => $surah->surah_number ?? $surah->id,
                'surah_name' => $surah->name,
                'surah_name_arabic' => $surah->arabic_name ?? $surah->name,
                'ayah_id' => $ayah->id,
                'ayah_number' => $ayah->ayah_number,
                'text' => $ayah->text,
                'juz_number' => $juzNumberFor($ayah) ?? 'Unknown',
                'page_number' => $ayah->page_number ?? 'Unknown',
                'full_reference' => $surah->name . ' ' . $ayah->ayah_number,
            ];

            return $this->successResponse($result, 'Ayah retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Ayah', 500);
        }
    }

    /**
     * Search Ayahs by text
     */
    public function searchAyahs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Search query is required and must be at least 2 characters', 400);
        }

        $keyword = $request->query('q');
        $limit = min($request->query('limit', 50), 100);

        try {
            $ayahs = Ayah::with('sura')
                         ->where('text', 'LIKE', '%' . $keyword . '%')
                         ->limit($limit)
                         ->get();

            // A juz is a range of ayah numbers, so resolve each ayah's juz from
            // the juz table instead of reading a juz_number the ayahs do not have.
            $juzRanges = Juz::orderBy('juz_number')
                             ->get(['juz_number', 'start_ayah_id', 'end_ayah_id']);

            $result = [
                'search_query' => $keyword,
                'total_results' => $ayahs->count(),
                'limit_applied' => $limit,
                'results' => $ayahs->map(function ($ayah) use ($juzRanges) {
                    $globalNumber = $ayah->global_ayah_number ?? $ayah->id;
                    $juz = $juzRanges->first(function ($range) use ($globalNumber) {
                        return $globalNumber >= $range->start_ayah_id
                            && $globalNumber <= $range->end_ayah_id;
                    });

                    return [
                        'surah_id' => $ayah->sura->id,
                        'surah_name' => $ayah->sura->name,
                        'ayah_id' => $ayah->id,
                        'ayah_number' => $ayah->ayah_number,
                        'text' => $ayah->text,
                        'juz_number' => $juz->juz_number ?? null,
                        'full_reference' => $ayah->sura->name . ' ' . $ayah->ayah_number,
                    ];
                }),
            ];

            return $this->successResponse($result, 'Search results retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to search Ayahs', 500);
        }
    }

    // ==================== STATISTICS ENDPOINTS ====================
    
    /**
     * Get Quran statistics
     */
    public function getQuranStatistics()
    {
        try {
            $totalSurahs = Sura::count();
            $totalAyahs = Ayah::count();
            $totalJuz = Juz::count();
            
            $surahsWithAyahCount = Sura::withCount('ayahs')
                                       ->orderBy('id')
                                       ->get()
                                       ->map(function ($surah) {
                                           return [
                                               'surah_id' => $surah->id,
                                               'surah_name' => $surah->name,
                                               'total_ayahs' => $surah->ayahs_count
                                           ];
                                       });

            $longestSurah = Sura::withCount('ayahs')
                                ->orderBy('ayahs_count', 'desc')
                                ->first();

            $shortestSurah = Sura::withCount('ayahs')
                                 ->orderBy('ayahs_count', 'asc')
                                 ->first();

            $result = [
                'total_surahs' => $totalSurahs,
                'total_ayahs' => $totalAyahs,
                'total_juz' => $totalJuz,
                'longest_surah' => [
                    'surah_id' => $longestSurah->id,
                    'surah_name' => $longestSurah->name,
                    'total_ayahs' => $longestSurah->ayahs_count,
                ],
                'shortest_surah' => [
                    'surah_id' => $shortestSurah->id,
                    'surah_name' => $shortestSurah->name,
                    'total_ayahs' => $shortestSurah->ayahs_count,
                ],
                'surahs_breakdown' => $surahsWithAyahCount,
            ];

            return $this->successResponse($result, 'Quran statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve Quran statistics', 500);
        }
    }

    // ==================== HELPER METHODS ====================

    /**
     * A juz is a range of ayah numbers, so an ayah's juz is resolved from the
     * juz table instead of a juz_number the ayahs do not carry. Returns a
     * callable that maps one ayah to its juz number, or null when no range
     * covers it.
     */
    private function juzNumberResolver()
    {
        $juzRanges = Juz::orderBy('juz_number')
                         ->get(['juz_number', 'start_ayah_id', 'end_ayah_id']);

        return function ($ayah) use ($juzRanges) {
            $globalNumber = $ayah->global_ayah_number ?? $ayah->id;

            $juz = $juzRanges->first(function ($range) use ($globalNumber) {
                return $globalNumber >= $range->start_ayah_id
                    && $globalNumber <= $range->end_ayah_id;
            });

            return $juz->juz_number ?? null;
        };
    }

    /**
     * Format successful response
     */
    private function successResponse($data, $message = 'Success', $statusCode = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'status' => $statusCode,
        ], $statusCode, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Format error response
     */
    private function errorResponse($message, $statusCode = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'status' => $statusCode,
        ], $statusCode, [], JSON_UNESCAPED_UNICODE);
    }
}