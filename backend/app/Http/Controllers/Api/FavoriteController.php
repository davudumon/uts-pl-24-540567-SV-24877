<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $request->user()->favoriteBooks()->pluck('books.id'),
        ]);
    }

    public function store(Request $request, Book $book): JsonResponse
    {
        return DB::transaction(function () use ($request, $book): JsonResponse {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->id);

            if ($user->favoriteBooks()->whereKey($book->id)->exists()) {
                return response()->json([
                    'message' => 'Buku sudah ada di favorit.',
                ], 409);
            }

            if ($user->favoriteBooks()->count() >= 5) {
                return response()->json([
                    'message' => 'Maksimal lima buku dapat ditambahkan ke favorit.',
                ], 422);
            }

            $user->favoriteBooks()->attach($book->id);

            return response()->json([
                'message' => 'Buku ditambahkan ke favorit.',
            ], 201);
        });
    }

    public function destroy(Request $request, Book $book): JsonResponse
    {
        $favorites = $request->user()->favoriteBooks();

        if (! $favorites->whereKey($book->id)->exists()) {
            return response()->json([
                'message' => 'Buku bukan favorit pengguna.',
            ], 422);
        }

        $favorites->detach($book->id);

        return response()->noContent();
    }
}
