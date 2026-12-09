<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\BorrowRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WishlistApiController extends Controller
{
    public function __construct(private BorrowRequestService $borrowRequestService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to view your wishlist.');
        }

        $items = Wishlist::query()
            ->with(['book', 'book.owner'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Wishlist $item) {
                $book = $item->book;

                return [
                    'id' => $item->id,
                    'book_id' => $item->book_id,
                    'book_title' => $item->book_title,
                    'notified' => (bool) $item->notified,
                    'created_at' => $item->created_at?->toISOString(),
                    'book' => $book ? [
                        'id' => $book->id,
                        'title' => $book->title,
                        'author' => $book->author,
                        'status' => $book->display_status,
                        'cover_url' => $this->borrowRequestService->thumbCoverUrl((string) ($book->cover_image ?? '')),
                        'owner_id' => $book->owner_id,
                        'owner_name' => $book->owner_name,
                    ] : null,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'wishlist' => $items,
            'total' => $items->count(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to use wishlist.');
        }

        $validator = Validator::make($request->all(), [
            'book_id' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $book = Book::find((string) $request->input('book_id'));

        if (! $book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        if ((string) $book->owner_id === (string) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot wishlist your own book.',
            ], 422);
        }

        if ((string) $book->status === 'available') {
            return response()->json([
                'success' => false,
                'message' => 'Book is already available. Borrow it instead of wishlisting.',
            ], 422);
        }

        $existing = Wishlist::query()
            ->where('book_id', $book->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'message' => 'Book is already in your wishlist.',
                'data' => [
                    'id' => $existing->id,
                    'book_id' => $existing->book_id,
                    'book_title' => $existing->book_title,
                    'notified' => (bool) $existing->notified,
                ],
            ]);
        }

        $item = Wishlist::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'book_title' => $book->title,
            'notified' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book added to wishlist successfully.',
            'data' => [
                'id' => $item->id,
                'book_id' => $item->book_id,
                'book_title' => $item->book_title,
                'notified' => (bool) $item->notified,
            ],
        ], 201);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to update wishlist.');
        }

        $item = Wishlist::query()
            ->where('user_id', $user->id)
            ->where(function ($query) use ($id) {
                $query->where('id', $id)->orWhere('book_id', $id);
            })
            ->first();

        if (! $item) {
            return response()->json([
                'success' => false,
                'message' => 'Wishlist item not found.',
            ], 404);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book removed from wishlist successfully.',
        ]);
    }

    private function currentUser(Request $request): ?User
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return null;
        }

        return User::find((string) $userId);
    }

    private function unauthenticated(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 401);
    }
}
