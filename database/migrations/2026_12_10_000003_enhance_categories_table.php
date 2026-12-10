<?php

use App\Models\Category;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('slug', 120)->nullable()->unique();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->integer('book_count')->default(0);
                $table->timestamps();
            });
        } else {
            Schema::table('categories', function (Blueprint $table) {
                if (! Schema::hasColumn('categories', 'slug')) {
                    $table->string('slug', 120)->nullable()->unique()->after('name');
                }

                if (! Schema::hasColumn('categories', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('slug');
                }

                if (! Schema::hasColumn('categories', 'sort_order')) {
                    $table->integer('sort_order')->default(0)->after('is_active');
                }

                if (! Schema::hasColumn('categories', 'created_at')) {
                    $table->timestamp('created_at')->nullable()->after('book_count');
                }

                if (! Schema::hasColumn('categories', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable()->after('created_at');
                }
            });
        }

        $now = now();
        $defaultNames = Category::DEFAULT_CATEGORIES;
        $discoveredNames = collect();

        if (Schema::hasTable('books')) {
            $discoveredNames = $discoveredNames->merge(
                DB::table('books')
                    ->whereNotNull('category')
                    ->where('category', '!=', '')
                    ->distinct()
                    ->pluck('category')
            );
        }

        if (Schema::hasTable('sell_books')) {
            $discoveredNames = $discoveredNames->merge(
                DB::table('sell_books')
                    ->whereNotNull('category')
                    ->where('category', '!=', '')
                    ->distinct()
                    ->pluck('category')
            );
        }

        $allInitialNames = collect($defaultNames)
            ->merge($discoveredNames)
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique()
            ->values();

        foreach ($allInitialNames as $index => $name) {
            $exists = DB::table('categories')->where('name', $name)->exists();

            if (! $exists) {
                $baseSlug = Str::slug($name) ?: 'category';
                $slug = $baseSlug;
                $suffix = 1;
                while (DB::table('categories')->where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $suffix;
                    $suffix++;
                }

                DB::table('categories')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                    'book_count' => Schema::hasTable('books')
                        ? DB::table('books')->where('category', $name)->count()
                        : 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Backfill missing slugs, sort_order, and book_count on existing rows
        $existing = DB::table('categories')->orderBy('id')->get();
        foreach ($existing as $idx => $row) {
            $updates = [];

            if (empty($row->slug)) {
                $baseSlug = Str::slug((string) $row->name) ?: 'category';
                $slug = $baseSlug;
                $suffix = 1;
                while (
                    DB::table('categories')
                        ->where('slug', $slug)
                        ->where('id', '!=', $row->id)
                        ->exists()
                ) {
                    $slug = $baseSlug . '-' . $suffix;
                    $suffix++;
                }
                $updates['slug'] = $slug;
            }

            if ((int) ($row->sort_order ?? 0) === 0) {
                $updates['sort_order'] = $idx + 1;
            }

            if ($row->created_at === null) {
                $updates['created_at'] = $now;
            }

            if ($row->updated_at === null) {
                $updates['updated_at'] = $now;
            }

            if (Schema::hasTable('books')) {
                $updates['book_count'] = DB::table('books')->where('category', $row->name)->count();
            }

            if (! empty($updates)) {
                DB::table('categories')->where('id', $row->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('categories')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
            if (Schema::hasColumn('categories', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('categories', 'sort_order')) {
                $table->dropColumn('sort_order');
            }
            if (Schema::hasColumn('categories', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('categories', 'slug')) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            }
        });
    }
};
