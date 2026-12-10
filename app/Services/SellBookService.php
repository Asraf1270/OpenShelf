<?php

namespace App\Services;

use App\Models\SellBook;
use App\Models\SellRequest;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class SellBookService
{
    public function __construct(
        private BookCoverService $bookCoverService,
        private NotificationService $notificationService,
    ) {
    }

    public function createBook(User $owner, array $data, UploadedFile $coverFile): SellBook
    {
        $bookId = SellBook::generateUniqueId();
        $uploadResult = $this->bookCoverService->process($coverFile, $bookId);

        if (isset($uploadResult['error'])) {
            throw new \RuntimeException($uploadResult['error']);
        }

        $coverFilename = $uploadResult['filename'];
        [$discountType, $discountValue, $finalPrice] = $this->resolvePricing($data);

        try {
            return SellBook::create([
                'id' => $bookId,
                'owner_id' => $owner->id,
                'owner_name' => $owner->name,
                'hall' => $owner->hall,
                'title' => trim($data['title']),
                'author' => trim($data['author']),
                'condition' => $data['condition'],
                'category' => $data['category'],
                'description' => isset($data['description']) ? trim((string) $data['description']) : null,
                'cover_image' => $coverFilename,
                'price' => round((float) $data['price'], 2),
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'final_price' => $finalPrice,
                'pages' => ! empty($data['pages']) ? (string) trim((string) $data['pages']) : null,
                'isbn' => ! empty($data['isbn']) ? trim((string) $data['isbn']) : null,
                'publisher' => ! empty($data['publisher']) ? trim((string) $data['publisher']) : null,
                'publication_year' => ! empty($data['publication_year']) ? trim((string) $data['publication_year']) : null,
                'bought_at' => ! empty($data['bought_at']) ? trim((string) $data['bought_at']) : null,
                'edition' => ! empty($data['edition']) ? trim((string) $data['edition']) : null,
                'language' => ! empty($data['language']) ? trim((string) $data['language']) : null,
                'status' => 'available',
                'views' => 0,
            ]);
        } catch (\Throwable $e) {
            $this->bookCoverService->delete($coverFilename);
            throw $e;
        }
    }

    public function updateBook(SellBook $book, array $data, ?UploadedFile $coverFile = null): SellBook
    {
        $newCover = null;
        $oldCover = $book->cover_image;

        if ($coverFile) {
            $uploadResult = $this->bookCoverService->process($coverFile, $book->id);
            if (isset($uploadResult['error'])) {
                throw new \RuntimeException($uploadResult['error']);
            }
            $newCover = $uploadResult['filename'];
        }

        [$discountType, $discountValue, $finalPrice] = $this->resolvePricing($data);

        try {
            $book->update([
                'title' => trim($data['title']),
                'author' => trim($data['author']),
                'condition' => $data['condition'],
                'category' => $data['category'],
                'description' => isset($data['description']) ? trim((string) $data['description']) : null,
                'cover_image' => $newCover ?? $book->cover_image,
                'price' => round((float) $data['price'], 2),
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'final_price' => $finalPrice,
                'pages' => ! empty($data['pages']) ? (string) trim((string) $data['pages']) : null,
                'isbn' => ! empty($data['isbn']) ? trim((string) $data['isbn']) : null,
                'publisher' => ! empty($data['publisher']) ? trim((string) $data['publisher']) : null,
                'publication_year' => ! empty($data['publication_year']) ? trim((string) $data['publication_year']) : null,
                'bought_at' => ! empty($data['bought_at']) ? trim((string) $data['bought_at']) : null,
                'edition' => ! empty($data['edition']) ? trim((string) $data['edition']) : null,
                'language' => ! empty($data['language']) ? trim((string) $data['language']) : null,
            ]);
        } catch (\Throwable $e) {
            if ($newCover) {
                $this->bookCoverService->delete($newCover);
            }
            throw $e;
        }

        if ($newCover && $oldCover) {
            $this->bookCoverService->delete($oldCover);
        }

        return $book->refresh();
    }

    public function deleteBook(SellBook $book): bool
    {
        if ($book->status === 'locked') {
            return false;
        }

        $cover = $book->cover_image;
        $deleted = (bool) $book->delete();

        if ($deleted && $cover) {
            $this->bookCoverService->delete($cover);
        }

        return $deleted;
    }

    public function createBuyRequest(
        string $sellBookId,
        User $buyer,
        ?string $buyerPhone = null,
        string $message = '',
    ): SellRequest {
        return DB::transaction(function () use ($sellBookId, $buyer, $buyerPhone, $message) {
            /** @var SellBook|null $book */
            $book = SellBook::query()
                ->whereKey($sellBookId)
                ->lockForUpdate()
                ->first();

            if (! $book) {
                throw new \RuntimeException('Book listing not found.');
            }

            if ($book->owner_id === $buyer->id) {
                throw new \RuntimeException('You cannot buy your own book.');
            }

            if ($book->status !== 'available') {
                throw new \RuntimeException('This book is no longer available.');
            }

            $owner = User::find($book->owner_id);
            if (! $owner) {
                throw new \RuntimeException('Book owner could not be found.');
            }

            $resolvedBuyerPhone = trim((string) ($buyerPhone ?: $buyer->phone));
            $resolvedOwnerPhone = trim((string) ($owner->phone ?? ''));

            $sellRequest = SellRequest::create([
                'id' => SellRequest::generateUniqueId(),
                'sell_book_id' => $book->id,
                'book_title' => $book->title,
                'book_author' => $book->author,
                'book_cover' => $book->cover_image,
                'agreed_price' => $book->final_price,
                'owner_id' => $owner->id,
                'owner_name' => $owner->name,
                'owner_phone' => $resolvedOwnerPhone,
                'buyer_id' => $buyer->id,
                'buyer_name' => $buyer->name,
                'buyer_phone' => $resolvedBuyerPhone,
                'payment_method' => 'cash_on_delivery',
                'message' => trim($message) !== '' ? trim($message) : null,
                'status' => 'locked',
            ]);

            $book->update([
                'status' => 'locked',
                'locked_at' => now(),
            ]);

            $phoneLabel = $resolvedBuyerPhone !== '' ? $resolvedBuyerPhone : 'Not provided';
            $priceText = number_format((float) $book->final_price, 0);

            $this->notificationService->create(
                $owner->id,
                'sell_request',
                'New Buy Request — Book Locked',
                "{$buyer->name} requested to buy \"{$book->title}\" for ৳{$priceText} (Cash on Delivery). Customer phone: {$phoneLabel}",
                route('sell-requests.show', ['requestId' => $sellRequest->id], false),
            );

            return $sellRequest;
        });
    }

    public function cancelRequest(SellRequest $sellRequest, string $actorId, string $reason = ''): bool
    {
        return DB::transaction(function () use ($sellRequest, $actorId, $reason) {
            /** @var SellRequest|null $lockedRequest */
            $lockedRequest = SellRequest::query()
                ->whereKey($sellRequest->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedRequest || $lockedRequest->status !== 'locked') {
                return false;
            }

            $isOwner = $lockedRequest->owner_id === $actorId;
            $isBuyer = $lockedRequest->buyer_id === $actorId;

            if (! $isOwner && ! $isBuyer) {
                return false;
            }

            $role = $isOwner ? 'owner' : 'buyer';
            $cleanReason = trim($reason) !== '' ? trim($reason) : null;

            $lockedRequest->update([
                'status' => 'cancelled',
                'cancelled_by' => $actorId,
                'cancelled_by_role' => $role,
                'cancel_reason' => $cleanReason,
                'cancelled_at' => now(),
            ]);

            /** @var SellBook|null $book */
            $book = SellBook::query()
                ->whereKey($lockedRequest->sell_book_id)
                ->lockForUpdate()
                ->first();

            if ($book && $book->status === 'locked') {
                $book->update([
                    'status' => 'available',
                    'locked_at' => null,
                ]);
            }

            if ($isOwner) {
                $this->notificationService->create(
                    $lockedRequest->buyer_id,
                    'sell_request_cancelled',
                    'Sell Request Cancelled by Owner',
                    "{$lockedRequest->owner_name} cancelled the sell request for \"{$lockedRequest->book_title}\"." . ($cleanReason ? " Reason: {$cleanReason}" : ''),
                    route('sell-requests.show', ['requestId' => $lockedRequest->id], false),
                );
            } else {
                $this->notificationService->create(
                    $lockedRequest->owner_id,
                    'sell_request_cancelled',
                    'Buy Request Cancelled by Customer',
                    "{$lockedRequest->buyer_name} cancelled the buy request for \"{$lockedRequest->book_title}\". Your book is now visible on the marketplace again.",
                    route('sell-requests.show', ['requestId' => $lockedRequest->id], false),
                );
            }

            return true;
        });
    }

    public function completeSale(SellRequest $sellRequest, string $ownerId): bool
    {
        return DB::transaction(function () use ($sellRequest, $ownerId) {
            /** @var SellRequest|null $lockedRequest */
            $lockedRequest = SellRequest::query()
                ->whereKey($sellRequest->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedRequest || $lockedRequest->status !== 'locked' || $lockedRequest->owner_id !== $ownerId) {
                return false;
            }

            $lockedRequest->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            /** @var SellBook|null $book */
            $book = SellBook::query()
                ->whereKey($lockedRequest->sell_book_id)
                ->lockForUpdate()
                ->first();

            if ($book) {
                $book->update([
                    'status' => 'sold',
                    'sold_at' => now(),
                ]);
            }

            $this->notificationService->create(
                $lockedRequest->buyer_id,
                'sell_book_sold',
                'Book Handover Completed',
                "{$lockedRequest->owner_name} marked \"{$lockedRequest->book_title}\" as sold (Cash on Delivery completed).",
                route('sell-requests.show', ['requestId' => $lockedRequest->id], false),
            );

            return true;
        });
    }

    /**
     * @return array{0: string|null, 1: float|null, 2: float}
     */
    private function resolvePricing(array $data): array
    {
        $price = round((float) $data['price'], 2);
        $discountType = $data['discount_type'] ?? null;
        $rawDiscountValue = $data['discount_value'] ?? null;

        if (! in_array($discountType, ['percent', 'flat'], true) || $rawDiscountValue === null || $rawDiscountValue === '' || (float) $rawDiscountValue <= 0) {
            return [null, null, $price];
        }

        $discountValue = round((float) $rawDiscountValue, 2);

        if ($discountType === 'percent') {
            $discountValue = min(99, max(0, $discountValue));
        } else {
            $discountValue = min($price, max(0, $discountValue));
        }

        $finalPrice = SellBook::calculateFinalPrice($price, $discountType, $discountValue);

        return [$discountType, $discountValue, $finalPrice];
    }
}
