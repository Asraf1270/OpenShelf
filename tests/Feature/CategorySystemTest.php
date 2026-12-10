<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Book;
use App\Models\Category;
use App\Models\SellBook;
use App\Models\User;
use App\Services\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategorySystemTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Admin
    {
        return Admin::create([
            'id' => Str::random(16),
            'username' => 'admin_' . Str::random(5),
            'password_hash' => Hash::make('secret123'),
            'name' => 'Category Admin',
            'email' => Str::random(6) . '@example.com',
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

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

    private function createFakeCover(): UploadedFile
    {
        $tempImagePath = tempnam(sys_get_temp_dir(), 'cat_cover_');
        $image = imagecreatetruecolor(120, 180);
        $bg = imagecolorallocate($image, 76, 159, 138);
        imagefill($image, 0, 0, $bg);
        imagejpeg($image, $tempImagePath, 90);
        imagedestroy($image);

        return new UploadedFile($tempImagePath, 'cover.jpg', 'image/jpeg', null, true);
    }

    public function test_default_categories_are_populated_in_database(): void
    {
        foreach (Category::DEFAULT_CATEGORIES as $name) {
            $this->assertDatabaseHas('categories', [
                'name' => $name,
                'is_active' => 1,
            ]);
        }

        $activeNames = app(CategoryService::class)->getActiveNames();
        $this->assertSame(count(Category::DEFAULT_CATEGORIES), count($activeNames));
    }

    public function test_admin_can_add_edit_toggle_and_delete_categories_with_cascade(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        // Add category
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'add',
                'name' => 'Comics & Manga',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $category = Category::query()->where('name', 'Comics & Manga')->first();
        $this->assertNotNull($category);
        $this->assertTrue($category->is_active);

        // Case-insensitive duplicate is rejected
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'add',
                'name' => 'comics & manga',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(1, Category::query()->whereRaw('LOWER(name) = ?', ['comics & manga'])->count());

        // Attach a Book and a SellBook to this category
        $book = Book::create([
            'id' => Book::generateUniqueId(),
            'title' => 'One Piece Vol 1',
            'author' => 'Eiichiro Oda',
            'category' => 'Comics & Manga',
            'condition' => 'Like New',
            'owner_id' => $user->id,
            'owner_name' => $user->name,
            'hall' => $user->hall,
            'status' => 'available',
        ]);

        $sellBook = SellBook::create([
            'id' => SellBook::generateUniqueId(),
            'owner_id' => $user->id,
            'owner_name' => $user->name,
            'hall' => $user->hall,
            'title' => 'Naruto Vol 1',
            'author' => 'Masashi Kishimoto',
            'condition' => 'Good',
            'category' => 'Comics & Manga',
            'price' => 250,
            'final_price' => 250,
            'status' => 'available',
        ]);

        // Edit category name -> cascades to both Book and SellBook
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'edit',
                'id' => $category->id,
                'name' => 'Graphic Novels',
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('Graphic Novels', $book->fresh()->category);
        $this->assertSame('Graphic Novels', $sellBook->fresh()->category);

        // Toggle active status off and back on
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'toggle_status',
                'id' => $category->id,
            ])
            ->assertRedirect();

        $this->assertFalse($category->fresh()->is_active);
        $this->assertNotContains('Graphic Novels', app(CategoryService::class)->getActiveNames());

        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'toggle_status',
                'id' => $category->id,
            ])
            ->assertRedirect();

        $this->assertTrue($category->fresh()->is_active);

        // Delete without reassignment while items exist is blocked
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'delete',
                'id' => $category->id,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Delete with reassignment moves both Book and SellBook to Fiction
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'delete',
                'id' => $category->id,
                'reassign_to' => 'Fiction',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertSame('Fiction', $book->fresh()->category);
        $this->assertSame('Fiction', $sellBook->fresh()->category);
    }

    public function test_add_book_edit_book_sell_book_and_api_use_database_categories(): void
    {
        config()->set('filesystems.default', 'local');
        Storage::fake('local');

        $admin = $this->createAdmin();
        $user = $this->createUser();

        // Admin adds a custom category
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', [
                'action' => 'add',
                'name' => 'Poetry',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect();

        // Add Book form shows the DB category and accepts it on submit
        $this->withSession(['user_id' => $user->id, 'user_hall' => $user->hall])
            ->get('/add-book')
            ->assertOk()
            ->assertSee('Poetry');

        $this->withSession(['user_id' => $user->id, 'user_hall' => $user->hall])
            ->post('/add-book', [
                'title' => 'Gitanjali',
                'author' => 'Rabindranath Tagore',
                'category' => 'Poetry',
                'condition' => 'Very Good',
                'cover_image' => $this->createFakeCover(),
            ])
            ->assertRedirect('/add-book')
            ->assertSessionHas('success', true);

        $book = Book::query()->where('title', 'Gitanjali')->first();
        $this->assertNotNull($book);
        $this->assertSame('Poetry', $book->category);

        // Unknown category is rejected
        $this->withSession(['user_id' => $user->id, 'user_hall' => $user->hall])
            ->post('/add-book', [
                'title' => 'Invalid Category Book',
                'author' => 'Someone',
                'category' => 'NotInDatabase',
                'condition' => 'Good',
                'cover_image' => $this->createFakeCover(),
            ])
            ->assertSessionHasErrors('category');

        // Edit Book form shows DB categories and allows updating
        $this->withSession(['user_id' => $user->id])
            ->get('/edit-book?id=' . $book->id)
            ->assertOk()
            ->assertSee('Poetry');

        $this->withSession(['user_id' => $user->id])
            ->post('/edit-book?id=' . $book->id, [
                'title' => 'Gitanjali (Revised)',
                'author' => 'Rabindranath Tagore',
                'category' => 'Arts',
                'condition' => 'Like New',
            ])
            ->assertRedirect(route('book.show', ['id' => $book->id]));

        $this->assertSame('Arts', $book->fresh()->category);

        // Sell Book create & filter show DB categories and accept newly added one
        $this->withSession(['user_id' => $user->id])
            ->get('/sell-books/add')
            ->assertOk()
            ->assertSee('Poetry');

        $this->withSession(['user_id' => $user->id])
            ->post('/sell-books/add', [
                'cover_image' => $this->createFakeCover(),
                'title' => 'Sanchayita',
                'author' => 'Rabindranath Tagore',
                'condition' => 'Like New',
                'category' => 'Poetry',
                'price' => 300,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('sell_books', [
            'title' => 'Sanchayita',
            'category' => 'Poetry',
        ]);

        // Public /books page and /api/categories reflect active DB categories
        $this->get('/books')
            ->assertOk()
            ->assertSee('Poetry');

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonFragment(['Poetry']);
    }

    public function test_admin_collect_syncs_categories_from_books_and_sell_books(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        Book::create([
            'id' => Book::generateUniqueId(),
            'title' => 'Legacy Borrow Book',
            'author' => 'Author A',
            'category' => 'Rare Books',
            'condition' => 'Good',
            'owner_id' => $user->id,
            'owner_name' => $user->name,
            'hall' => $user->hall,
            'status' => 'available',
        ]);

        SellBook::create([
            'id' => SellBook::generateUniqueId(),
            'owner_id' => $user->id,
            'owner_name' => $user->name,
            'hall' => $user->hall,
            'title' => 'Legacy Sell Book',
            'author' => 'Author B',
            'condition' => 'Good',
            'category' => 'Academic Notes',
            'price' => 120,
            'final_price' => 120,
            'status' => 'available',
        ]);

        // Visiting /admin/categories does not silently auto-add deleted/unregistered categories
        $this->withSession(['admin_id' => $admin->id])
            ->get('/admin/categories')
            ->assertOk();

        $this->assertDatabaseMissing('categories', ['name' => 'Rare Books']);

        // Clicking Sync / Collect imports them from both books and sell_books
        $this->withSession(['admin_id' => $admin->id])
            ->post('/admin/categories', ['action' => 'collect'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Rare Books', 'is_active' => 1]);
        $this->assertDatabaseHas('categories', ['name' => 'Academic Notes', 'is_active' => 1]);
    }
}
