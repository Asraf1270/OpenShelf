<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Category;
use App\Models\SellBook;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoryService
{
    private const CACHE_KEY_ACTIVE = 'categories.active_names';
    private const CACHE_KEY_ALL = 'categories.all_names';
    private const CACHE_TTL_SECONDS = 3600;

    /**
     * Get ordered list of active category names from the database.
     *
     * @return array<int, string>
     */
    public function getActiveNames(): array
    {
        try {
            if (! Schema::hasTable('categories')) {
                return Category::DEFAULT_CATEGORIES;
            }

            return Cache::remember(self::CACHE_KEY_ACTIVE, self::CACHE_TTL_SECONDS, function (): array {
                $query = Category::query();

                if (Schema::hasColumn('categories', 'is_active')) {
                    $query->where('is_active', true);
                }

                if (Schema::hasColumn('categories', 'sort_order')) {
                    $query->orderBy('sort_order');
                }

                return $query
                    ->orderBy('name')
                    ->pluck('name')
                    ->all();
            });
        } catch (\Throwable) {
            return Category::DEFAULT_CATEGORIES;
        }
    }

    /**
     * Get ordered list of all category names (active and inactive) from the database.
     *
     * @return array<int, string>
     */
    public function getAllNames(): array
    {
        try {
            if (! Schema::hasTable('categories')) {
                return Category::DEFAULT_CATEGORIES;
            }

            return Cache::remember(self::CACHE_KEY_ALL, self::CACHE_TTL_SECONDS, function (): array {
                $query = Category::query();

                if (Schema::hasColumn('categories', 'sort_order')) {
                    $query->orderBy('sort_order');
                }

                return $query
                    ->orderBy('name')
                    ->pluck('name')
                    ->all();
            });
        } catch (\Throwable) {
            return Category::DEFAULT_CATEGORIES;
        }
    }

    /**
     * Get categories available when editing an existing item, preserving its current
     * category if it was later deactivated or removed.
     *
     * @return array<int, string>
     */
    public function getEditableCategories(?string $currentCategory = null): array
    {
        $categories = $this->getActiveNames();
        $trimmed = trim((string) $currentCategory);

        if ($trimmed !== '' && ! in_array($trimmed, $categories, true)) {
            $categories[] = $trimmed;
        }

        return $categories;
    }

    /**
     * Collect any categories present on books or sell_books that are not yet in categories,
     * and refresh stored book counts.
     *
     * @return array{added: int, total: int}
     */
    public function syncFromBooksAndSellBooks(): array
    {
        $bookNames = Book::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        $sellBookNames = Schema::hasTable('sell_books')
            ? SellBook::query()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->pluck('category')
            : collect();

        $discovered = $bookNames
            ->merge($sellBookNames)
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique()
            ->values();

        $nextOrder = ((int) Category::query()->max('sort_order')) + 1;
        $added = 0;

        foreach ($discovered as $name) {
            $exists = Category::query()
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->exists();

            if (! $exists) {
                Category::query()->create([
                    'name' => $name,
                    'slug' => Category::generateUniqueSlug($name),
                    'is_active' => true,
                    'sort_order' => $nextOrder++,
                    'book_count' => 0,
                ]);
                $added++;
            }
        }

        $this->refreshBookCounts();
        $this->clearCache();

        return [
            'added' => $added,
            'total' => Category::query()->count(),
        ];
    }

    public function refreshBookCounts(): void
    {
        $counts = Book::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('category')
            ->pluck('aggregate', 'category');

        foreach (Category::query()->get() as $category) {
            $count = (int) ($counts[$category->name] ?? 0);
            if ((int) $category->book_count !== $count) {
                $category->update(['book_count' => $count]);
            }
        }
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_ACTIVE);
        Cache::forget(self::CACHE_KEY_ALL);
    }
}
