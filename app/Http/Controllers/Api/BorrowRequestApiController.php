<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BorrowRequest;
use App\Models\User;
use App\Services\BorrowRequestService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BorrowRequestApiController extends Controller
{
    public function __construct(
        private BorrowRequestService $borrowRequestService,
        private NotificationService $notificationService,
    ) {
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to create a borrow request.');
        }

        $input = $request->all();
        if (! isset($input['duration_days']) && isset($input['duration'])) {
            $input['duration_days'] = $input['duration'];
        }

        $validator = Validator::make($input, [
            'book_id' => ['required', 'string'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:90'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return $this->validationFailed($validator->errors());
        }

        $book = Book::find((string) $input['book_id']);
        if (! $book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        if ((string) $book->owner_id === (string) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot borrow your own book.',
            ], 422);
        }

        if ((string) $book->status !== 'available') {
            return response()->json([
                'success' => false,
                'message' => 'Book is not available for borrowing.',
            ], 422);
        }

        if ($this->borrowRequestService->hasPendingRequest($book->id, (string) $user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a pending request for this book.',
            ], 422);
        }

        $owner = User::find((string) $book->owner_id);
        if (! $owner) {
            return response()->json([
                'success' => false,
                'message' => 'Book owner not found.',
            ], 422);
        }

        $durationDays = (int) ($input['duration_days'] ?? 14);
        $message = trim((string) ($input['message'] ?? ''));

        $borrowRequest = $this->borrowRequestService->createRequest(
            $book,
            $user,
            $owner,
            $request->session()->get('user_name', (string) $user->name),
            $durationDays,
            $message,
        );

        return response()->json([
            'success' => true,
            'message' => 'Borrow request created successfully.',
            'data' => $this->borrowRequestPayload($borrowRequest->fresh(['book', 'owner', 'borrower'])),
        ], 201);
    }

    public function my(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to view your requests.');
        }

        $requests = $this->borrowRequestService
            ->getSentRequestsForUser((string) $user->id)
            ->map(fn (BorrowRequest $borrowRequest) => $this->borrowRequestPayload($borrowRequest))
            ->values();

        return response()->json([
            'success' => true,
            'requests' => $requests,
            'total' => $requests->count(),
        ]);
    }

    public function incoming(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to view incoming requests.');
        }

        $requests = $this->borrowRequestService->getReceivedRequestsForUser((string) $user->id);
        $payload = $requests
            ->map(fn (BorrowRequest $borrowRequest) => $this->borrowRequestPayload($borrowRequest))
            ->values();

        return response()->json([
            'success' => true,
            'requests' => $payload,
            'stats' => $this->borrowRequestService->getReceivedStats($requests),
            'total' => $payload->count(),
        ]);
    }

    public function approve(Request $request, string $id): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to approve requests.');
        }

        $borrowRequest = BorrowRequest::find($id);

        if (! $borrowRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Borrow request not found.',
            ], 404);
        }

        if ((string) $borrowRequest->owner_id !== (string) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to approve this request.',
            ], 403);
        }

        if (! $this->borrowRequestService->approveRequest($borrowRequest, (string) $user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Request cannot be approved in its current state.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Borrow request approved successfully.',
            'data' => $this->borrowRequestPayload($borrowRequest->fresh(['book', 'owner', 'borrower'])),
        ]);
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to reject requests.');
        }

        $borrowRequest = BorrowRequest::find($id);

        if (! $borrowRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Borrow request not found.',
            ], 404);
        }

        if ((string) $borrowRequest->owner_id !== (string) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to reject this request.',
            ], 403);
        }

        $input = $request->all();
        if (! isset($input['rejection_reason']) && isset($input['reason'])) {
            $input['rejection_reason'] = $input['reason'];
        }

        $validator = Validator::make($input, [
            'rejection_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        if ($validator->fails()) {
            return $this->validationFailed($validator->errors());
        }

        $reason = trim((string) $input['rejection_reason']);
        if (! $this->borrowRequestService->rejectRequest($borrowRequest, (string) $user->id, $reason)) {
            return response()->json([
                'success' => false,
                'message' => 'Request cannot be rejected in its current state.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Borrow request rejected successfully.',
            'data' => $this->borrowRequestPayload($borrowRequest->fresh(['book', 'owner', 'borrower'])),
        ]);
    }

    public function cancel(Request $request, string $id): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to cancel requests.');
        }

        $borrowRequest = BorrowRequest::find($id);

        if (! $borrowRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Borrow request not found.',
            ], 404);
        }

        if ((string) $borrowRequest->borrower_id !== (string) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only cancel your own requests.',
            ], 403);
        }

        if ((string) $borrowRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending requests can be canceled.',
            ], 422);
        }

        $history = $borrowRequest->history ?? [];
        $history[] = [
            'action' => 'canceled',
            'timestamp' => now()->toDateTimeString(),
            'user_id' => (string) $user->id,
            'user_name' => (string) $user->name,
        ];

        $borrowRequest->update([
            'status' => 'canceled',
            'notes' => trim((string) $request->input('notes', '')),
            'history' => $history,
            'updated_at' => now(),
        ]);

        $hasOtherPending = BorrowRequest::query()
            ->where('book_id', $borrowRequest->book_id)
            ->where('status', 'pending')
            ->where('id', '!=', $borrowRequest->id)
            ->exists();

        if (! $hasOtherPending) {
            Book::where('id', $borrowRequest->book_id)->update([
                'status' => 'available',
                'updated_at' => now(),
            ]);
        }

        $this->notificationService->create(
            $borrowRequest->owner_id,
            'request_canceled',
            'Borrow Request Canceled',
            "{$borrowRequest->borrower_name} canceled the request for '{$borrowRequest->book_title}'.",
            '/requests/?id=' . $borrowRequest->id,
        );

        return response()->json([
            'success' => true,
            'message' => 'Borrow request canceled successfully.',
            'data' => $this->borrowRequestPayload($borrowRequest->fresh(['book', 'owner', 'borrower'])),
        ]);
    }

    public function borrowedMy(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to view your borrowed books.');
        }

        $borrowed = BorrowRequest::query()
            ->with(['book', 'owner'])
            ->where('borrower_id', $user->id)
            ->whereIn('status', ['approved', 'borrowed', 'pending_return'])
            ->orderByDesc('request_date')
            ->get()
            ->map(function (BorrowRequest $borrowRequest) {
                $isOverdue = false;
                $overdueDays = 0;

                if ($borrowRequest->expected_return_date && in_array((string) $borrowRequest->status, ['approved', 'borrowed'], true)) {
                    $dueDate = $borrowRequest->expected_return_date->copy()->startOfDay();
                    $today = now()->startOfDay();
                    if ($dueDate->lt($today)) {
                        $isOverdue = true;
                        $overdueDays = $dueDate->diffInDays($today);
                    }
                }

                return array_merge($this->borrowRequestPayload($borrowRequest), [
                    'book_cover_url' => $this->borrowRequestService->thumbCoverUrl((string) ($borrowRequest->book_cover ?? $borrowRequest->book?->cover_image)),
                    'is_overdue' => $isOverdue,
                    'overdue_days' => $overdueDays,
                ]);
            })
            ->values();

        return response()->json([
            'success' => true,
            'borrowed' => $borrowed,
            'total' => $borrowed->count(),
        ]);
    }

    public function storeReturnRequest(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to file a return request.');
        }

        $input = $request->all();
        if (! isset($input['borrow_request_id']) && isset($input['request_id'])) {
            $input['borrow_request_id'] = $input['request_id'];
        }

        $validator = Validator::make($input, [
            'borrow_request_id' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'condition' => ['nullable', 'in:same,damaged'],
            'rating' => ['nullable', 'integer', 'min:0', 'max:5'],
            'damage_description' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return $this->validationFailed($validator->errors());
        }

        $borrowRequest = BorrowRequest::find((string) $input['borrow_request_id']);

        if (! $borrowRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Borrow request not found.',
            ], 404);
        }

        if ((string) $borrowRequest->borrower_id !== (string) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Only the borrower can start a return request.',
            ], 403);
        }

        if (! in_array((string) $borrowRequest->status, ['approved', 'borrowed'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'This request cannot be returned at this time.',
            ], 422);
        }

        $condition = trim((string) ($input['condition'] ?? 'same'));
        $notes = trim((string) ($input['notes'] ?? ''));
        $damageDescription = trim((string) ($input['damage_description'] ?? ''));

        if ($condition === 'damaged' && $damageDescription === '') {
            return response()->json([
                'success' => false,
                'message' => 'Please describe the damage.',
                'errors' => [
                    'damage_description' => ['Please describe the damage.'],
                ],
            ], 422);
        }

        if ($condition === 'damaged') {
            $notes = trim($notes . "\n\nDamage: " . $damageDescription);
        }

        $this->borrowRequestService->fileReturn(
            $borrowRequest,
            (string) $user->id,
            (string) $request->session()->get('user_name', $user->name),
            [
                'notes' => $notes,
                'return_condition' => $condition,
                'rating' => (int) ($input['rating'] ?? 0),
            ],
        );

        return response()->json([
            'success' => true,
            'message' => 'Return request filed successfully. Waiting for owner confirmation.',
            'data' => $this->borrowRequestPayload($borrowRequest->fresh(['book', 'owner', 'borrower'])),
        ]);
    }

    public function confirmReturnRequest(Request $request, string $id): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to confirm returns.');
        }

        $borrowRequest = BorrowRequest::find($id);

        if (! $borrowRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Borrow request not found.',
            ], 404);
        }

        if ((string) $borrowRequest->owner_id !== (string) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Only the owner can confirm this return.',
            ], 403);
        }

        if ((string) $borrowRequest->status !== 'pending_return' || (string) $borrowRequest->return_confirmation_status !== 'pending_owner') {
            return response()->json([
                'success' => false,
                'message' => 'This return request is not awaiting confirmation.',
            ], 422);
        }

        $action = $request->input('action', 'confirm') === 'reject' ? 'reject' : 'confirm';
        $rejectReason = trim((string) $request->input('reject_reason', ''));

        if ($action === 'reject' && $rejectReason === '') {
            return response()->json([
                'success' => false,
                'message' => 'Reject reason is required when rejecting a return.',
                'errors' => [
                    'reject_reason' => ['Reject reason is required when rejecting a return.'],
                ],
            ], 422);
        }

        $result = $this->borrowRequestService->confirmReturn($borrowRequest, $action, $rejectReason);

        return response()->json([
            'success' => true,
            'message' => $result === 'confirmed'
                ? 'Return confirmed successfully.'
                : 'Return rejected. Request moved back to approved status.',
            'result' => $result,
            'data' => $this->borrowRequestPayload($borrowRequest->fresh(['book', 'owner', 'borrower'])),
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

    private function borrowRequestPayload(BorrowRequest $borrowRequest): array
    {
        return [
            'id' => $borrowRequest->id,
            'status' => $borrowRequest->status,
            'message' => $borrowRequest->message,
            'notes' => $borrowRequest->notes,
            'duration_days' => (int) ($borrowRequest->duration_days ?? 0),
            'request_date' => $borrowRequest->request_date?->toISOString(),
            'expected_return_date' => $borrowRequest->expected_return_date?->toISOString(),
            'approved_at' => $borrowRequest->approved_at?->toISOString(),
            'rejected_at' => $borrowRequest->rejected_at?->toISOString(),
            'returned_at' => $borrowRequest->returned_at?->toISOString(),
            'actual_return_date' => $borrowRequest->actual_return_date?->toISOString(),
            'return_condition' => $borrowRequest->return_condition,
            'return_confirmation_status' => $borrowRequest->return_confirmation_status,
            'book' => [
                'id' => $borrowRequest->book_id,
                'title' => $borrowRequest->book_title,
                'author' => $borrowRequest->book_author,
                'cover_image' => $borrowRequest->book_cover,
                'cover_url' => $this->borrowRequestService->thumbCoverUrl((string) ($borrowRequest->book_cover ?? '')),
            ],
            'owner' => [
                'id' => $borrowRequest->owner_id,
                'name' => $borrowRequest->owner_name,
                'email' => $borrowRequest->owner_email,
            ],
            'borrower' => [
                'id' => $borrowRequest->borrower_id,
                'name' => $borrowRequest->borrower_name,
                'email' => $borrowRequest->borrower_email,
            ],
            'rejection_reason' => $borrowRequest->rejection_reason,
            'return_reject_reason' => $borrowRequest->return_reject_reason,
            'updated_at' => $borrowRequest->updated_at?->toISOString(),
        ];
    }

    private function unauthenticated(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 401);
    }

    private function validationFailed($errors): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $errors,
        ], 422);
    }
}