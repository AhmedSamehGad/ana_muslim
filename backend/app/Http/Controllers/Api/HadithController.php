<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Hadith;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HadithController extends Controller
{
    // ==================== COLLECTION ENDPOINTS ====================
    
    /**
     * Get all collections
     */
    public function getAllCollections()
    {
        try {
            $collections = Collection::orderBy('name')->get();
            
            return $this->successResponse([
                'total_collections' => $collections->count(),
                'collections' => $collections->map(function ($collection) {
                    return [
                        'id' => $collection->id,
                        'name' => $collection->name,
                        'english_name' => $collection->english_name,
                        'arabic_name' => $collection->arabic_name,
                        'description' => $collection->description,
                        'total_hadiths' => $collection->hadiths->count(),
                    ];
                })
            ], 'Collections retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve collections: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get a specific collection by ID
     */
    public function getCollectionById($id)
    {
        try {
            $collection = Collection::with('hadiths')->find($id);
            
            if (!$collection) {
                return $this->errorResponse('Collection not found', 404);
            }

            return $this->successResponse([
                'id' => $collection->id,
                'name' => $collection->name,
                'english_name' => $collection->english_name,
                'arabic_name' => $collection->arabic_name,
                'description' => $collection->description,
                'total_hadiths' => $collection->hadiths->count(),
                'hadiths_preview' => $collection->hadiths->take(3)->map(function ($hadith) {
                    return [
                        'id' => $hadith->id,
                        'hadith_preview' => $this->truncateText($hadith->hadith, 100),
                    ];
                })
            ], 'Collection retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve collection: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get collection by name
     */
    public function getCollectionByName($name)
    {
        try {
            $collection = Collection::with('hadiths')
                ->where('name', $name)
                ->orWhere('english_name', 'LIKE', '%' . $name . '%')
                ->orWhere('arabic_name', 'LIKE', '%' . $name . '%')
                ->first();
            
            if (!$collection) {
                return $this->errorResponse('Collection not found', 404);
            }

            return $this->successResponse([
                'id' => $collection->id,
                'name' => $collection->name,
                'english_name' => $collection->english_name,
                'arabic_name' => $collection->arabic_name,
                'description' => $collection->description,
                'total_hadiths' => $collection->hadiths->count()
            ], 'Collection retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve collection: ' . $e->getMessage(), 500);
        }
    }

    // ==================== HADITH ENDPOINTS ====================
    
    /**
     * Get all hadiths with pagination
     */
    public function getAllHadiths(Request $request)
    {
        try {
            $perPage = $request->query('per_page', 20);
            $page = $request->query('page', 1);
            
            if ($perPage > 100) {
                $perPage = 100;
            }

            // Remove with('collection') temporarily to test
            $hadiths = Hadith::orderBy('id')
                ->paginate($perPage, ['*'], 'page', $page);

            return $this->successResponse([
                'total_hadiths' => $hadiths->total(),
                'current_page' => $hadiths->currentPage(),
                'per_page' => $hadiths->perPage(),
                'last_page' => $hadiths->lastPage(),
                'hadiths' => $hadiths->map(function ($hadith) {
                    return [
                        'id' => $hadith->id,
                        'hadith_preview' => $this->truncateText($hadith->hadith, 150),
                        'narrator' => $hadith->narrator,
                        'reference' => $hadith->reference,
                        'created_at' => $hadith->created_at->format('Y-m-d H:i:s'),
                    ];
                })
            ], 'Hadiths retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve hadiths: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get hadith by ID
     */
    public function getHadithById($id)
    {
        try {
            $hadith = Hadith::find($id);
            
            if (!$hadith) {
                return $this->errorResponse('Hadith not found', 404);
            }

            return $this->successResponse([
                'id' => $hadith->id,
                'hadith' => $hadith->hadith,
                'description' => $hadith->description,
                'narrator' => $hadith->narrator,
                'reference' => $hadith->reference,
                'created_at' => $hadith->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $hadith->updated_at->format('Y-m-d H:i:s'),
            ], 'Hadith retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve hadith: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get hadiths by collection ID
     */
    public function getHadithsByCollectionId($collectionId)
    {
        try {
            $collection = Collection::find($collectionId);
            
            if (!$collection) {
                return $this->errorResponse('Collection not found', 404);
            }

            $hadiths = Hadith::where('collection_id', $collectionId)
                ->orderBy('id')
                ->get();

            return $this->successResponse([
                'collection' => [
                    'id' => $collection->id,
                    'name' => $collection->name,
                    'arabic_name' => $collection->arabic_name,
                    'english_name' => $collection->english_name,
                    'description' => $collection->description,
                ],
                'total_hadiths' => $hadiths->count(),
                'hadiths' => $hadiths->map(function ($hadith) {
                    return [
                        'id' => $hadith->id,
                        'hadith_preview' => $this->truncateText($hadith->hadith, 200),
                        'narrator' => $hadith->narrator,
                        'reference' => $hadith->reference,
                    ];
                })
            ], 'Hadiths retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve hadiths: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get hadiths by collection name
     */
    public function getHadithsByCollectionName($collectionName)
    {
        try {
            $collection = Collection::where('name', $collectionName)
                ->orWhere('english_name', 'LIKE', '%' . $collectionName . '%')
                ->orWhere('arabic_name', 'LIKE', '%' . $collectionName . '%')
                ->first();
            
            if (!$collection) {
                return $this->errorResponse('Collection not found', 404);
            }

            $hadiths = Hadith::where('collection_id', $collection->id)
                ->orderBy('id')
                ->get();

            return $this->successResponse([
                'collection' => [
                    'id' => $collection->id,
                    'name' => $collection->name,
                    'arabic_name' => $collection->arabic_name,
                    'english_name' => $collection->english_name,
                ],
                'total_hadiths' => $hadiths->count(),
                'hadiths' => $hadiths->map(function ($hadith) {
                    return [
                        'id' => $hadith->id,
                        'hadith' => $hadith->hadith,
                        'description' => $hadith->description,
                        'narrator' => $hadith->narrator,
                        'reference' => $hadith->reference,
                    ];
                })
            ], 'Hadiths retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve hadiths: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get paginated hadiths by collection
     */
    public function getHadithsByCollectionPaginated($collectionId, Request $request)
    {
        try {
            $collection = Collection::find($collectionId);
            
            if (!$collection) {
                return $this->errorResponse('Collection not found', 404);
            }

            $perPage = $request->query('per_page', 10);
            $page = $request->query('page', 1);
            
            if ($perPage > 50) {
                $perPage = 50;
            }

            $hadiths = Hadith::where('collection_id', $collectionId)
                ->orderBy('id')
                ->paginate($perPage, ['*'], 'page', $page);

            return $this->successResponse([
                'collection' => [
                    'id' => $collection->id,
                    'name' => $collection->name,
                    'arabic_name' => $collection->arabic_name,
                ],
                'total_hadiths' => $hadiths->total(),
                'current_page' => $hadiths->currentPage(),
                'per_page' => $hadiths->perPage(),
                'last_page' => $hadiths->lastPage(),
                'hadiths' => $hadiths->map(function ($hadith) {
                    return [
                        'id' => $hadith->id,
                        'hadith' => $hadith->hadith,
                        'description_preview' => $this->truncateText($hadith->description, 100),
                        'narrator' => $hadith->narrator,
                        'reference' => $hadith->reference,
                    ];
                })
            ], 'Hadiths retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve hadiths: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Search hadiths by text
     */
    public function searchHadiths(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:3',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Search query is required and must be at least 3 characters', 400);
        }

        $keyword = $request->query('q');
        $limit = min($request->query('limit', 50), 100);

        try {
            $hadiths = Hadith::where('hadith', 'LIKE', '%' . $keyword . '%')
                ->orWhere('description', 'LIKE', '%' . $keyword . '%')
                ->orWhere('narrator', 'LIKE', '%' . $keyword . '%')
                ->limit($limit)
                ->get();

            return $this->successResponse([
                'search_query' => $keyword,
                'total_results' => $hadiths->count(),
                'limit_applied' => $limit,
                'results' => $hadiths->map(function ($hadith) {
                    return [
                        'id' => $hadith->id,
                        'hadith_preview' => $this->truncateText($hadith->hadith, 200),
                        'description_preview' => $this->truncateText($hadith->description, 100),
                        'narrator' => $hadith->narrator,
                        'reference' => $hadith->reference,
                    ];
                })
            ], 'Search results retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to search hadiths: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Search hadiths by narrator
     */
    public function searchByNarrator($narratorName)
    {
        try {
            $hadiths = Hadith::where('narrator', 'LIKE', '%' . $narratorName . '%')
                ->get();

            return $this->successResponse([
                'search_narrator' => $narratorName,
                'total_results' => $hadiths->count(),
                'results' => $hadiths->map(function ($hadith) {
                    return [
                        'id' => $hadith->id,
                        'hadith_preview' => $this->truncateText($hadith->hadith, 150),
                        'narrator' => $hadith->narrator,
                        'reference' => $hadith->reference,
                    ];
                })
            ], 'Hadiths by narrator retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to search hadiths by narrator: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get random hadith
     */
    public function getRandomHadith()
    {
        try {
            $hadith = Hadith::inRandomOrder()->first();
            
            if (!$hadith) {
                return $this->errorResponse('No hadiths found', 404);
            }

            return $this->successResponse([
                'id' => $hadith->id,
                'hadith' => $hadith->hadith,
                'description_preview' => $this->truncateText($hadith->description, 150),
                'narrator' => $hadith->narrator,
                'reference' => $hadith->reference,
            ], 'Random hadith retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve random hadith: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get daily hadith (based on date)
     */
    public function getDailyHadith()
    {
        try {
            // Use day of year to get consistent daily hadith
            $dayOfYear = date('z') + 1;
            $totalHadiths = Hadith::count();
            
            if ($totalHadiths === 0) {
                return $this->errorResponse('No hadiths found', 404);
            }
            
            // Calculate hadith index based on day of year
            $hadithIndex = ($dayOfYear % $totalHadiths) + 1;
            
            $hadith = Hadith::skip($hadithIndex - 1)
                ->first();

            if (!$hadith) {
                $hadith = Hadith::first();
            }

            return $this->successResponse([
                'day_of_year' => $dayOfYear,
                'id' => $hadith->id,
                'hadith' => $hadith->hadith,
                'description' => $hadith->description,
                'narrator' => $hadith->narrator,
                'reference' => $hadith->reference,
            ], 'Daily hadith retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve daily hadith: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get statistics about hadiths
     */
    public function getHadithStatistics()
    {
        try {
            $totalHadiths = Hadith::count();
            $totalCollections = Collection::count();
            
            $collectionsWithCount = Collection::withCount('hadiths')
                ->orderBy('hadiths_count', 'desc')
                ->get()
                ->map(function ($collection) {
                    return [
                        'collection_id' => $collection->id,
                        'collection_name' => $collection->name,
                        'arabic_name' => $collection->arabic_name,
                        'total_hadiths' => $collection->hadiths_count,
                    ];
                });

            $topNarrators = Hadith::select('narrator')
                ->selectRaw('COUNT(*) as hadith_count')
                ->whereNotNull('narrator')
                ->where('narrator', '!=', 'Unknown Narrator')
                ->groupBy('narrator')
                ->orderBy('hadith_count', 'desc')
                ->limit(10)
                ->get();

            return $this->successResponse([
                'total_hadiths' => $totalHadiths,
                'total_collections' => $totalCollections,
                'largest_collection' => $collectionsWithCount->first(),
                'collections_breakdown' => $collectionsWithCount,
                'top_narrators' => $topNarrators,
            ], 'Hadith statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve hadith statistics: ' . $e->getMessage(), 500);
        }
    }

    // ==================== CRUD ENDPOINTS (Admin) ====================
    
    /**
     * Create new hadith (Admin only)
     */
    public function createHadith(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'collection_id' => 'required|exists:collections,id',
            'hadith' => 'required|string',
            'description' => 'required|string',
            'narrator' => 'nullable|string',
            'reference' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 400);
        }

        try {
            $hadith = Hadith::create([
                'collection_id' => $request->collection_id,
                'hadith' => $request->hadith,
                'description' => $request->description,
                'narrator' => $request->narrator,
                'reference' => $request->reference,
            ]);

            return $this->successResponse([
                'id' => $hadith->id,
                'hadith' => $hadith->hadith,
                'description' => $hadith->description,
                'narrator' => $hadith->narrator,
                'reference' => $hadith->reference,
                'collection_id' => $hadith->collection_id,
                'created_at' => $hadith->created_at->format('Y-m-d H:i:s'),
            ], 'Hadith created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create hadith: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update hadith (Admin only)
     */
    public function updateHadith(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'collection_id' => 'nullable|exists:collections,id',
            'hadith' => 'nullable|string',
            'description' => 'nullable|string',
            'narrator' => 'nullable|string',
            'reference' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 400);
        }

        try {
            $hadith = Hadith::find($id);
            
            if (!$hadith) {
                return $this->errorResponse('Hadith not found', 404);
            }

            $hadith->update($request->only(['collection_id', 'hadith', 'description', 'narrator', 'reference']));

            return $this->successResponse([
                'id' => $hadith->id,
                'hadith' => $hadith->hadith,
                'description' => $hadith->description,
                'narrator' => $hadith->narrator,
                'reference' => $hadith->reference,
                'collection_id' => $hadith->collection_id,
                'updated_at' => $hadith->updated_at->format('Y-m-d H:i:s'),
            ], 'Hadith updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update hadith: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete hadith (Admin only)
     */
    public function deleteHadith($id)
    {
        try {
            $hadith = Hadith::find($id);
            
            if (!$hadith) {
                return $this->errorResponse('Hadith not found', 404);
            }

            $hadith->delete();

            return $this->successResponse(null, 'Hadith deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete hadith: ' . $e->getMessage(), 500);
        }
    }

    // ==================== HELPER METHODS ====================
    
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

    /**
     * Safe text truncation without strip_tags
     */
    private function truncateText($text, $length = 100)
    {
        if (empty($text)) {
            return '';
        }
        
        // Remove any HTML tags safely
        $cleanText = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Truncate to specified length
        if (mb_strlen($cleanText) > $length) {
            return mb_substr($cleanText, 0, $length) . '...';
        }
        
        return $cleanText;
    }
}