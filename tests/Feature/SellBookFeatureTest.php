<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\SellBook;
use App\Models\SellRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SellBookFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'id' => Str::random(16),
            'name' => 'Test User',
            'email' => Str::random(8) . '@example.com',
            'phone' => '01711111111',
            'password_hash' => Hash::make('password'),
            'hall' => '2',
            'department' => 'CSE',
        ], $overrides));
    }

    private function createFakeImage(): UploadedFile
    {
        $tempImagePath = tempnam(sys_get_temp_dir(), 'sell_cover_');
        $image = imagecreatetruecolor(120, 180);
        $bg = imagecolorallocate($image, 76, 159, 138);
        imagefill($image, 0, 0, $bg);
        imagejpeg($image, $tempImagePath, 90);
        imagedestroy($image);

        return new UploadedFile($tempImagePath, 'cover.jpg', 'image/jpeg', null, true);
    }

    public function test_owner_profile_shows_sell_book_button_only_to_owner(): void
    {
        $owner = $this->createUser(['name' => 'Seller Owner']);
        $visitor = $this->createUser(['name' => 'Visitor User']);

        $ownerView = $this->withSession(['user_id' => $owner->id])
            ->get('/profile?id=' . $owner->id);

        $ownerView->assertOk();
        $ownerActions = explode('class="profile-tabs"', explode('class="profile-actions-wrapper"', $ownerView->getContent())[1] ?? '')[0] ?? '';
        $this->assertStringContainsString(route('sell-books.create', [], false), $ownerActions);

        $visitorView = $this->withSession(['user_id' => $visitor->id])
            ->get('/profile?id=' . $owner->id);

        $visitorView->assertOk();
        $visitorActions = explode('class="profile-tabs"', explode('class="profile-actions-wrapper"', $visitorView->getContent())[1] ?? '')[0] ?? '';
        $this->assertStringNotContainsString(route('sell-books.create', [], false), $visitorActions);
    }

    public function test_owner_can_add_and_edit_sell_book_with_optional_discount_and_more_details(): void
    {
        config()->set('filesystems.default', 'local');
        Storage::fake('local');

        $owner = $this->createUser(['name' => 'Book Seller']);
        $cover = $this->createFakeImage();

        $response = $this->withSession(['user_id' => $owner->id, 'user_hall' => $owner->hall])
            ->post('/sell-books/add', [
                'cover_image' => $cover,
                'title' => 'Clean Architecture',
                'author' => 'Robert C. Martin',
                'condition' => 'Like New',
                'category' => 'Technology',
                'price' => 500,
                'discount_type' => 'none',
                'description' => 'Very clean copy with no highlights.',
                'pages' => 432,
                'isbn' => '9780134494166',
                'publisher' => 'Pearson',
                'publication_year' => '2017',
                'bought_at' => 'January 2025',
                'edition' => '1st Edition',
                'language' => 'English',
            ]);

        $sellBook = SellBook::first();
        $this->assertNotNull($sellBook);
        $response->assertRedirect(route('sell-books.show', ['id' => $sellBook->id]));

        $this->assertSame('Clean Architecture', $sellBook->title);
        $this->assertEquals(500.00, (float) $sellBook->price);
        $this->assertEquals(500.00, (float) $sellBook->final_price);
        $this->assertSame('432', $sellBook->pages);
        $this->assertSame('9780134494166', $sellBook->isbn);
        $this->assertSame('Pearson', $sellBook->publisher);
        $this->assertSame('2017', $sellBook->publication_year);
        $this->assertSame('January 2025', $sellBook->bought_at);

        // Edit later to add a 20% discount and update title
        $editResponse = $this->withSession(['user_id' => $owner->id])
            ->post('/sell-books/' . $sellBook->id . '/edit', [
                'title' => 'Clean Architecture (Updated)',
                'author' => 'Robert C. Martin',
                'condition' => 'Like New',
                'category' => 'Technology',
                'price' => 500,
                'discount_type' => 'percent',
                'discount_value' => 20,
                'description' => 'Updated description with discount.',
                'pages' => 432,
                'isbn' => '9780134494166',
                'publisher' => 'Pearson',
                'publication_year' => '2017',
                'bought_at' => 'January 2025',
                'edition' => '1st Edition',
                'language' => 'English',
            ]);

        $editResponse->assertRedirect(route('sell-books.show', ['id' => $sellBook->id]));

        $sellBook->refresh();
        $this->assertSame('Clean Architecture (Updated)', $sellBook->title);
        $this->assertSame('percent', $sellBook->discount_type);
        $this->assertEquals(400.00, (float) $sellBook->final_price);
    }

    public function test_buy_request_locks_book_shares_contacts_notifies_owner_and_allows_cancellation(): void
    {
        $owner = $this->createUser([
            'name' => 'Seller One',
            'phone' => '01700000001',
        ]);
        $buyer = $this->createUser([
            'name' => 'Buyer One',
            'phone' => '01800000002',
        ]);
        $thirdUser = $this->createUser([
            'name' => 'Other Student',
            'phone' => '01900000003',
        ]);

        $sellBook = SellBook::create([
            'id' => 'SB12345678',
            'owner_id' => $owner->id,
            'owner_name' => $owner->name,
            'hall' => $owner->hall,
            'title' => 'Introduction to Algorithms',
            'author' => 'Thomas H. Cormen',
            'condition' => 'Very Good',
            'category' => 'Technology',
            'price' => 600,
            'discount_type' => 'flat',
            'discount_value' => 100,
            'final_price' => 500,
            'status' => 'available',
        ]);

        // Available book is visible on marketplace
        $this->get('/sell-books')
            ->assertOk()
            ->assertSee('Introduction to Algorithms')
            ->assertSee('500');

        // Buyer sends buy request to lock the book
        $buyResponse = $this->withSession(['user_id' => $buyer->id])
            ->post('/sell-books/' . $sellBook->id . '/request', [
                'buyer_phone' => '01800000002',
                'message' => 'Can pick up near Shahidullah Hall at 5pm.',
            ]);

        $sellRequest = SellRequest::first();
        $this->assertNotNull($sellRequest);
        $buyResponse->assertRedirect(route('sell-requests.show', ['requestId' => $sellRequest->id]));

        $this->assertSame('locked', $sellBook->fresh()->status);
        $this->assertSame('locked', $sellRequest->status);

        // Buyer sees owner's phone number on the request page
        $this->withSession(['user_id' => $buyer->id])
            ->get('/sell-requests/' . $sellRequest->id)
            ->assertOk()
            ->assertSee('01700000001')
            ->assertSee('Cash on Delivery');

        // Owner receives notification containing customer number
        $notification = Notification::where('user_id', $owner->id)->first();
        $this->assertNotNull($notification);
        $this->assertStringContainsString('01800000002', $notification->message);

        // Owner sees customer's phone number on request page
        $this->withSession(['user_id' => $owner->id])
            ->get('/sell-requests/' . $sellRequest->id)
            ->assertOk()
            ->assertSee('01800000002');

        // Third user cannot see the locked book on marketplace, profile, or detail page, and cannot view request
        $this->withSession(['user_id' => $thirdUser->id])
            ->get('/sell-books')
            ->assertOk()
            ->assertDontSee('Introduction to Algorithms');

        $this->withSession(['user_id' => $thirdUser->id])
            ->get('/profile?id=' . $owner->id)
            ->assertOk()
            ->assertDontSee('Introduction to Algorithms');

        $this->withSession(['user_id' => $thirdUser->id])
            ->get('/sell-books/' . $sellBook->id)
            ->assertStatus(404);

        $this->withSession(['user_id' => $thirdUser->id])
            ->get('/sell-requests/' . $sellRequest->id)
            ->assertStatus(403);

        // Buyer cancels the request -> book becomes available again for third user
        $this->withSession(['user_id' => $buyer->id])
            ->post('/sell-requests/' . $sellRequest->id . '/cancel', [
                'cancel_reason' => 'Already got a copy from a friend.',
            ])
            ->assertRedirect(route('sell-requests.show', ['requestId' => $sellRequest->id]));

        $this->assertSame('cancelled', $sellRequest->fresh()->status);
        $this->assertSame('available', $sellBook->fresh()->status);

        // Now third user CAN see and request the book!
        $this->withSession(['user_id' => $thirdUser->id])
            ->get('/sell-books')
            ->assertOk()
            ->assertSee('Introduction to Algorithms');

        $this->withSession(['user_id' => $thirdUser->id])
            ->post('/sell-books/' . $sellBook->id . '/request', [
                'buyer_phone' => '01900000003',
            ]);

        $secondRequest = SellRequest::where('buyer_id', $thirdUser->id)->first();
        $this->assertNotNull($secondRequest);
        $this->assertSame('locked', $sellBook->fresh()->status);

        // Owner cancels second request -> book becomes available again
        $this->withSession(['user_id' => $owner->id])
            ->post('/sell-requests/' . $secondRequest->id . '/cancel', [
                'cancel_reason' => 'Out of town this week.',
            ]);

        $this->assertSame('cancelled', $secondRequest->fresh()->status);
        $this->assertSame('available', $sellBook->fresh()->status);

        // Another purchase completed by owner
        $this->withSession(['user_id' => $buyer->id])
            ->post('/sell-books/' . $sellBook->id . '/request', [
                'buyer_phone' => '01800000002',
            ]);

        $thirdRequest = SellRequest::where('status', 'locked')->first();
        $this->withSession(['user_id' => $owner->id])
            ->post('/sell-requests/' . $thirdRequest->id . '/complete');

        $this->assertSame('completed', $thirdRequest->fresh()->status);
        $this->assertSame('sold', $sellBook->fresh()->status);
    }
}
