<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Book;
use App\Models\BorrowRequest;
use App\Models\ContactMessage;
use App\Models\Report;
use App\Models\SupportUs;
use App\Models\User;
use App\Services\BookQueryService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SupportCommunityApiController extends Controller
{
    private const SUPPORT_ACCOUNT_NUMBERS = [
        'bkash' => '01576690638',
        'nagad' => '01576690638',
        'rocket' => '015766906386',
    ];

    public function __construct(
        private BookQueryService $bookQueryService,
        private NotificationService $notificationService,
    ) {
    }

    public function home(Request $request): JsonResponse
    {
        $userId = $request->session()->get('user_id');

        $newestBooks = Book::query()
            ->with('owner')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get()
            ->map(fn (Book $book) => $this->bookQueryService->formatBookForApi($book))
            ->values();

        $availableBooks = Book::query()->where('status', 'available')->count();
        $activeAnnouncements = Announcement::query()->active()->count();

        $leaderboard = User::query()
            ->whereNotNull('boipoka_position')
            ->orderBy('boipoka_position', 'asc')
            ->limit(5)
            ->get(['id', 'name', 'department', 'session', 'boipoka_position', 'boipoka_badge', 'profile_pic'])
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'department' => $user->department,
                    'session' => $user->session,
                    'position' => (int) ($user->boipoka_position ?? 0),
                    'badge' => (int) ($user->boipoka_badge ?? 0),
                    'profile_image_url' => $user->profile_image_url,
                ];
            })
            ->values();

        $unreadNotifications = 0;
        $myPendingRequests = 0;

        if ($userId) {
            $unreadNotifications = $this->notificationService->unreadCount((string) $userId);
            $myPendingRequests = BorrowRequest::query()
                ->where('borrower_id', (string) $userId)
                ->whereIn('status', ['pending', 'approved', 'pending_return'])
                ->count();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'available_books' => $availableBooks,
                    'active_announcements' => $activeAnnouncements,
                    'unread_notifications' => $unreadNotifications,
                    'my_active_requests' => $myPendingRequests,
                ],
                'newest_books' => $newestBooks,
                'leaderboard_preview' => $leaderboard,
            ],
        ]);
    }

    public function leaderboard(Request $request): JsonResponse
    {
        $limit = max(1, min(100, (int) $request->query('limit', 50)));

        $topUsers = User::query()
            ->whereNotNull('boipoka_position')
            ->orderBy('boipoka_position', 'asc')
            ->limit($limit)
            ->get(['id', 'name', 'department', 'session', 'boipoka_position', 'boipoka_badge', 'profile_pic'])
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'department' => $user->department,
                    'session' => $user->session,
                    'position' => (int) ($user->boipoka_position ?? 0),
                    'badge' => (int) ($user->boipoka_badge ?? 0),
                    'profile_image_url' => $user->profile_image_url,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'leaderboard' => $topUsers,
            'total' => $topUsers->count(),
        ]);
    }

    public function storeContactMessage(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        ContactMessage::create([
            'id' => 'msg_' . uniqid(),
            'user_id' => $request->session()->get('user_id'),
            'name' => trim((string) $request->input('name')),
            'email' => trim((string) $request->input('email')),
            'subject' => trim((string) $request->input('subject')),
            'message' => trim((string) $request->input('message')),
            'status' => 'unread',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Contact message submitted successfully.',
        ], 201);
    }

    public function storeReport(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'type' => ['required', Rule::in(['bug', 'user', 'book', 'suggestion', 'other'])],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        Report::create([
            'id' => 'rep_' . uniqid(),
            'user_id' => $request->session()->get('user_id'),
            'name' => trim((string) $request->input('name')),
            'email' => trim((string) $request->input('email')),
            'type' => (string) $request->input('type'),
            'subject' => trim((string) $request->input('subject')),
            'message' => trim((string) $request->input('message')),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Report submitted successfully.',
        ], 201);
    }

    public function storeSupportUs(Request $request): JsonResponse
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return response()->json([
                'success' => false,
                'message' => 'Please log in to submit support transactions.',
            ], 401);
        }

        $user = User::query()
            ->select('id', 'name', 'email', 'phone', 'department', 'session', 'room_number')
            ->find((string) $userId);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'provider' => ['required', 'in:' . implode(',', array_keys(self::SUPPORT_ACCOUNT_NUMBERS))],
            'amount' => ['required', 'string'],
            'transaction_id' => ['required', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $amount = str_replace(',', '', (string) $request->input('amount'));

        if (! is_numeric($amount) || (float) $amount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid amount.',
                'errors' => [
                    'amount' => ['Please enter a valid amount.'],
                ],
            ], 422);
        }

        $provider = (string) $request->input('provider');

        $support = SupportUs::create([
            'id' => strtoupper('SUP' . substr(uniqid('', true), -12)),
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_phone' => $user->phone,
            'user_department' => $user->department,
            'user_session' => $user->session,
            'user_room' => $user->room_number,
            'provider' => $provider,
            'account_number' => self::SUPPORT_ACCOUNT_NUMBERS[$provider],
            'amount' => number_format((float) $amount, 2, '.', ''),
            'transaction_id' => trim((string) $request->input('transaction_id')),
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Support transaction submitted successfully.',
            'data' => [
                'id' => $support->id,
                'status' => $support->status,
                'provider' => $support->provider,
                'amount' => (float) $support->amount,
                'submitted_at' => $support->submitted_at?->toISOString(),
            ],
        ], 201);
    }
}
