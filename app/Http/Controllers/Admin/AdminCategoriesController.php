<?php

namespace App\Http\Controllers\Admin;

use App\Models\Book;
use App\Models\Category;
use App\Models\SellBook;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminCategoriesController extends AdminController
{
    public function __construct(private CategoryService $categoryService)
    {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $admin = $this->requireAdmin($request);

        if ($admin instanceof RedirectResponse) {
            return $admin;
        }

        if ($request->isMethod('post')) {
            return $this->handleAction($request);
        }

        $bookCounts = Book::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('category')
            ->pluck('aggregate', 'category');

        $sellBookCounts = Schema::hasTable('sell_books')
            ? SellBook::query()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->select('category', DB::raw('COUNT(*) as aggregate'))
                ->groupBy('category')
                ->pluck('aggregate', 'category')
            : collect();

        $categories = Category::query()
            ->ordered()
            ->get()
            ->map(function (Category $category) use ($bookCounts, $sellBookCounts) {
                $booksCount = (int) ($bookCounts[$category->name] ?? 0);
                $sellCount = (int) ($sellBookCounts[$category->name] ?? 0);

                $category->books_count = $booksCount;
                $category->sell_books_count = $sellCount;
                $category->count = $booksCount + $sellCount;

                return $category;
            });

        return view('admin.categories', [
            'admin' => $admin,
            'categories' => $categories,
            'totalCategories' => $categories->count(),
            'activeCategories' => $categories->where('is_active', true)->count(),
            'inactiveCategories' => $categories->where('is_active', false)->count(),
            'totalItems' => $categories->sum('count'),
        ]);
    }

    private function handleAction(Request $request): RedirectResponse
    {
        $action = $request->input('action');

        return match ($action) {
            'add' => $this->addCategory($request),
            'edit' => $this->editCategory($request),
            'toggle_status' => $this->toggleStatus($request),
            'delete' => $this->deleteCategory($request),
            'collect' => $this->collectCategories(),
            default => back()->with('error', 'Unsupported action.'),
        };
    }

    private function addCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $name = trim($validated['name']);
        if ($name === '') {
            return back()->withInput()->with('error', 'Category name cannot be empty.');
        }

        $duplicate = Category::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
            ->exists();

        if ($duplicate) {
            return back()->withInput()->with('error', "Category \"{$name}\" already exists.");
        }

        $sortOrder = isset($validated['sort_order'])
            ? (int) $validated['sort_order']
            : ((int) Category::query()->max('sort_order')) + 1;

        Category::query()->create([
            'name' => $name,
            'slug' => Category::generateUniqueSlug($name),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'sort_order' => $sortOrder,
            'book_count' => Book::query()->where('category', $name)->count(),
        ]);

        $this->categoryService->clearCache();

        return back()->with('success', "Category \"{$name}\" added successfully.");
    }

    private function editCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category = Category::query()->findOrFail($validated['id']);
        $oldName = $category->name;
        $newName = trim($validated['name']);

        if ($newName === '') {
            return back()->with('error', 'Category name cannot be empty.');
        }

        $duplicate = Category::query()
            ->where('id', '!=', $category->id)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($newName)])
            ->exists();

        if ($duplicate) {
            return back()->with('error', "Another category named \"{$newName}\" already exists.");
        }

        DB::transaction(function () use ($category, $oldName, $newName, $validated, $request) {
            $category->update([
                'name' => $newName,
                'slug' => $oldName !== $newName
                    ? Category::generateUniqueSlug($newName, $category->id)
                    : ($category->slug ?: Category::generateUniqueSlug($newName, $category->id)),
                'sort_order' => isset($validated['sort_order'])
                    ? (int) $validated['sort_order']
                    : (int) $category->sort_order,
                'is_active' => $request->has('is_active')
                    ? $request->boolean('is_active')
                    : (bool) $category->is_active,
            ]);

            if ($oldName !== $newName) {
                Book::query()->where('category', $oldName)->update(['category' => $newName]);

                if (Schema::hasTable('sell_books')) {
                    SellBook::query()->where('category', $oldName)->update(['category' => $newName]);
                }
            }

            $category->update([
                'book_count' => Book::query()->where('category', $newName)->count(),
            ]);
        });

        $this->categoryService->clearCache();

        return back()->with('success', "Category \"{$newName}\" updated successfully.");
    }

    private function toggleStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $category = Category::query()->findOrFail($validated['id']);
        $category->update(['is_active' => ! $category->is_active]);

        $this->categoryService->clearCache();

        $state = $category->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Category \"{$category->name}\" {$state}.");
    }

    private function deleteCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:categories,id'],
            'reassign_to' => ['nullable', 'string', 'max:100'],
        ]);

        $category = Category::query()->findOrFail($validated['id']);
        $booksCount = Book::query()->where('category', $category->name)->count();
        $sellBooksCount = Schema::hasTable('sell_books')
            ? SellBook::query()->where('category', $category->name)->count()
            : 0;

        $reassignTo = trim((string) ($validated['reassign_to'] ?? ''));

        if ($booksCount > 0 || $sellBooksCount > 0) {
            if ($reassignTo === '') {
                return back()->with(
                    'error',
                    "\"{$category->name}\" is used by {$booksCount} book(s) and {$sellBooksCount} sell listing(s). Please choose a replacement category before deleting."
                );
            }

            if ($reassignTo === '__uncategorized__') {
                if ($sellBooksCount > 0) {
                    return back()->with(
                        'error',
                        'Sell listings require a category. Please select another category to reassign them to.'
                    );
                }

                Book::query()->where('category', $category->name)->update(['category' => null]);
            } else {
                $target = Category::query()
                    ->where('id', '!=', $category->id)
                    ->where('name', $reassignTo)
                    ->first();

                if (! $target) {
                    return back()->with('error', 'Selected replacement category does not exist.');
                }

                DB::transaction(function () use ($category, $target) {
                    Book::query()->where('category', $category->name)->update(['category' => $target->name]);

                    if (Schema::hasTable('sell_books')) {
                        SellBook::query()->where('category', $category->name)->update(['category' => $target->name]);
                    }

                    $target->update([
                        'book_count' => Book::query()->where('category', $target->name)->count(),
                    ]);
                });
            }
        }

        $deletedName = $category->name;
        $category->delete();

        $this->categoryService->clearCache();

        return back()->with('success', "Category \"{$deletedName}\" deleted.");
    }

    private function collectCategories(): RedirectResponse
    {
        $result = $this->categoryService->syncFromBooksAndSellBooks();
        $added = $result['added'];
        $noun = $added === 1 ? 'category' : 'categories';

        return back()->with('success', "Sync complete. Collected {$added} new {$noun} and refreshed counts.");
    }
}
