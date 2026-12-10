<?php

namespace App\Http\Controllers;

use App\Models\SellBook;
use App\Models\User;
use App\Services\SellBookService;
use App\Support\Markdown;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SellBookController extends Controller
{
    public function __construct(private SellBookService $sellBookService)
    {
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', $request->query('q', '')));
        $selectedCategory = trim((string) $request->query('category', ''));
        $selectedCondition = trim((string) $request->query('condition', ''));
        $hallFilter = trim((string) $request->query('hall', ''));
        $sort = trim((string) $request->query('sort', 'newest'));

        $query = SellBook::query()
            ->with('owner')
            ->where('status', 'available');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($selectedCategory !== '') {
            $query->where('category', $selectedCategory);
        }

        if ($selectedCondition !== '') {
            $query->where('condition', $selectedCondition);
        }

        if ($hallFilter !== '') {
            $query->where('hall', $hallFilter);
        }

        match ($sort) {
            'price_low' => $query->orderBy('final_price')->orderByDesc('created_at'),
            'price_high' => $query->orderByDesc('final_price')->orderByDesc('created_at'),
            'oldest' => $query->orderBy('created_at')->orderBy('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $books = $query->paginate(18)->withQueryString();

        return view('sell-books.index', [
            'seoTitle' => 'Books for Sale - OpenShelf',
            'seoDesc' => 'Browse pre-loved books sold directly by students at reasonable prices with Cash on Delivery.',
            'books' => $books,
            'categories' => SellBook::categories(),
            'conditions' => SellBook::conditions(),
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'selectedCondition' => $selectedCondition,
            'hallFilter' => $hallFilter,
            'sort' => $sort,
            'userHall' => $request->session()->get('user_hall'),
        ]);
    }

    public function create(Request $request)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', route('sell-books.create', [], false));

            return redirect()->route('login');
        }

        return view('sell-books.create', [
            'seoTitle' => 'Sell a Book - OpenShelf',
            'seoDesc' => 'List your book for sale on OpenShelf at a reasonable price.',
            'categories' => SellBook::categories(),
            'conditions' => SellBook::conditions(),
        ]);
    }

    public function store(Request $request)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', route('sell-books.create', [], false));

            return redirect()->route('login');
        }

        $owner = User::find($userId);

        if (! $owner) {
            return redirect()->route('login');
        }

        $validator = $this->makeBookValidator($request, isCreate: true);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $book = $this->sellBookService->createBook(
                $owner,
                $validator->validated(),
                $request->file('cover_image'),
            );
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'general' => $e->getMessage() ?: 'Failed to save your book listing. Please try again.',
            ]);
        }

        return redirect()
            ->route('sell-books.show', ['id' => $book->id])
            ->with('success', 'Your book is now listed for sale!');
    }

    public function show(Request $request, string $id)
    {
        $book = SellBook::with(['owner', 'activeRequest'])->find($id);

        if (! $book) {
            return redirect()->route('sell-books.index');
        }

        $currentUserId = $request->session()->get('user_id');
        $isLoggedIn = ! empty($currentUserId);
        $isOwner = $isLoggedIn && $currentUserId === $book->owner_id;
        $activeRequest = $book->activeRequest;
        $isActiveBuyer = $isLoggedIn && $activeRequest && $activeRequest->buyer_id === $currentUserId;

        if ($book->status !== 'available' && ! $isOwner && ! $isActiveBuyer) {
            return response()->view('sell-books.unavailable', [
                'seoTitle' => 'Listing Unavailable - OpenShelf',
            ], 404);
        }

        if (! $isOwner) {
            $book->increment('views');
        }

        return view('sell-books.show', [
            'seoTitle' => $book->title . ' (For Sale) - OpenShelf',
            'seoDesc' => \Illuminate\Support\Str::limit(Markdown::toPlainText($book->description ?? 'Buy ' . $book->title . ' by ' . $book->author . ' on OpenShelf.'), 155),
            'seoImage' => $book->detail_cover_url,
            'sellBook' => $book,
            'owner' => $book->owner,
            'activeRequest' => $activeRequest,
            'isLoggedIn' => $isLoggedIn,
            'isOwner' => $isOwner,
            'isActiveBuyer' => $isActiveBuyer,
            'descriptionHtml' => Markdown::toHtml($book->description ?? ''),
        ]);
    }

    public function edit(Request $request, string $id)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', $request->fullUrl());

            return redirect()->route('login');
        }

        $book = SellBook::find($id);

        if (! $book) {
            return redirect()->route('sell-books.index');
        }

        if ($book->owner_id !== $userId) {
            return redirect()
                ->route('sell-books.show', ['id' => $book->id])
                ->with('error', 'You do not have permission to edit this listing.');
        }

        if ($book->status !== 'available') {
            return redirect()
                ->route('sell-books.show', ['id' => $book->id])
                ->with('error', 'You can only edit this listing when it is available (not locked or sold).');
        }

        return view('sell-books.edit', [
            'seoTitle' => 'Edit Sell Listing - OpenShelf',
            'seoDesc' => 'Update book details, price, or discount for your listing.',
            'sellBook' => $book,
            'categories' => SellBook::categories($book->category),
            'conditions' => SellBook::conditions(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            $request->session()->put('redirect_after_login', $request->fullUrl());

            return redirect()->route('login');
        }

        $book = SellBook::find($id);

        if (! $book) {
            return redirect()->route('sell-books.index');
        }

        if ($book->owner_id !== $userId) {
            return redirect()
                ->route('sell-books.show', ['id' => $book->id])
                ->with('error', 'You do not have permission to edit this listing.');
        }

        if ($book->status !== 'available') {
            return redirect()
                ->route('sell-books.show', ['id' => $book->id])
                ->with('error', 'You can only edit this listing when it is available.');
        }

        $validator = $this->makeBookValidator($request, isCreate: false, currentCategory: $book->category);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $this->sellBookService->updateBook(
                $book,
                $validator->validated(),
                $request->file('cover_image'),
            );
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'general' => $e->getMessage() ?: 'Failed to update listing. Please try again.',
            ]);
        }

        return redirect()
            ->route('sell-books.show', ['id' => $book->id])
            ->with('success', 'Listing updated successfully!');
    }

    public function destroy(Request $request, string $id)
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $book = SellBook::find($id);

        if (! $book) {
            return redirect()->route('sell-books.index');
        }

        if ($book->owner_id !== $userId) {
            return redirect()
                ->route('sell-books.show', ['id' => $book->id])
                ->with('error', 'You do not have permission to delete this listing.');
        }

        if (! $this->sellBookService->deleteBook($book)) {
            return redirect()
                ->route('sell-books.show', ['id' => $book->id])
                ->with('error', 'Cannot delete a locked listing. Cancel the active request first.');
        }

        return redirect()
            ->route('sell-requests.index')
            ->with('success', 'Listing deleted successfully.');
    }

    private function makeBookValidator(Request $request, bool $isCreate, ?string $currentCategory = null)
    {
        $coverRule = $isCreate
            ? ['required', 'file', 'image', 'mimes:jpeg,png,gif,webp', 'max:10240']
            : ['nullable', 'file', 'image', 'mimes:jpeg,png,gif,webp', 'max:10240'];

        $validator = Validator::make($request->all(), [
            'cover_image' => $coverRule,
            'title' => ['required', 'string', 'min:2', 'max:200'],
            'author' => ['required', 'string', 'min:2', 'max:100'],
            'condition' => ['required', 'string', 'in:' . implode(',', array_keys(SellBook::conditions()))],
            'category' => ['required', 'string', Rule::in(SellBook::categories($currentCategory))],
            'price' => ['required', 'numeric', 'min:1', 'max:100000'],
            'discount_type' => ['nullable', 'string', 'in:none,percent,flat'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:5000'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:50000'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'string', 'max:10'],
            'bought_at' => ['nullable', 'string', 'max:100'],
            'edition' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:50'],
        ], [
            'cover_image.required' => 'Book cover image is required.',
            'title.required' => 'Book name is required.',
            'author.required' => 'Author name is required.',
            'condition.required' => 'Please select a condition.',
            'category.required' => 'Please select a category.',
            'price.required' => 'Selling price is required.',
            'price.min' => 'Selling price must be at least ৳1.',
        ]);

        $validator->after(function ($v) use ($request) {
            $price = (float) $request->input('price', 0);
            $discountType = $request->input('discount_type');
            $discountValue = $request->input('discount_value');

            if ($discountValue === null || $discountValue === '' || ! in_array($discountType, ['percent', 'flat'], true)) {
                return;
            }

            $val = (float) $discountValue;
            if ($discountType === 'percent' && $val > 99) {
                $v->errors()->add('discount_value', 'Percentage discount cannot exceed 99%.');
            }
            if ($discountType === 'flat' && $price > 0 && $val >= $price) {
                $v->errors()->add('discount_value', 'Flat discount must be less than the selling price.');
            }
        });

        return $validator;
    }
}
