<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\FavoriteStoreRequest;
use App\Http\Resources\User\FavoriteResource;
use App\Models\Favorite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = $request->user()
            ->favorites()
            ->with('book')
            ->latest()
            ->get();

        return FavoriteResource::collection($favorites);
    }

    public function store(FavoriteStoreRequest $request): FavoriteResource
    {
        $user = $request->user();
        $bookId = $request->validated('book_id');

        $favorite = $user->favorites()->firstOrCreate([
            'book_id' => $bookId,
        ]);

        return new FavoriteResource($favorite->load('book'));
    }

    public function destroy(Favorite $favorite): JsonResponse
    {
        // تأكد إنو المفضلة تبع المستخدم الحالي
        if ($favorite->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $favorite->delete();

        return response()->json(['message' => 'Removed from favorites']);
    }
}