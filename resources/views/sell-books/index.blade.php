@extends('layouts.app')

@push('styles')
<style>
    .sell-market-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 1.5rem 1rem 3rem;
    }
    .sell-hero {
        background: linear-gradient(135deg, #2C3E50 0%, #4C9F8A 100%);
        color: #fff;
        border-radius: 24px;
        padding: 2rem;
        margin-bottom: 1.75rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        box-shadow: 0 14px 32px rgba(44, 62, 80, 0.14);
    }
    .sell-hero h1 {
        margin: 0 0 0.4rem;
        font-size: 1.85rem;
        font-weight: 800;
        color: #fff;
    }
    .sell-hero p {
        margin: 0;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.96rem;
    }
    .sell-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .sell-hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .sell-hero-btn.primary {
        background: #ffffff;
        color: #2C3E50;
    }
    .sell-hero-btn.secondary {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.35);
    }
    .sell-hero-btn:hover {
        transform: translateY(-2px);
    }
    .sell-filter-bar {
        background: var(--bg-card, #fff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 18px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 0.75rem;
        align-items: center;
    }
    .sell-filter-input,
    .sell-filter-select {
        width: 100%;
        padding: 0.7rem 0.9rem;
        border: 1.5px solid var(--border-color, #e2e8f0);
        border-radius: 12px;
        background: var(--bg, #f8fafc);
        color: var(--text, #1e293b);
        font-size: 0.9rem;
    }
    .sell-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 1.25rem;
    }
    .sell-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }
    .sell-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.1);
    }
    .sell-card-cover {
        position: relative;
        width: 100%;
        aspect-ratio: 2 / 3;
        background: #f1f5f9;
        overflow: hidden;
        display: block;
    }
    .sell-card-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .sell-badge-discount {
        position: absolute;
        top: 0.75rem;
        left: 0.75rem;
        background: #ef4444;
        color: #fff;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 0.28rem 0.6rem;
        border-radius: 999px;
        box-shadow: 0 3px 10px rgba(239, 68, 68, 0.35);
    }
    .sell-badge-condition {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: rgba(15, 23, 42, 0.78);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.28rem 0.6rem;
        border-radius: 999px;
        backdrop-filter: blur(4px);
    }
    .sell-card-body {
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        flex: 1;
    }
    .sell-card-cat {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #4C9F8A;
    }
    .sell-card-title {
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--text-primary, #0f172a);
        text-decoration: none;
        line-height: 1.3;
    }
    .sell-card-title:hover {
        color: #4C9F8A;
    }
    .sell-card-author {
        font-size: 0.85rem;
        color: var(--text-tertiary, #64748b);
    }
    .sell-price-row {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
        margin-top: 0.35rem;
    }
    .sell-price-final {
        font-size: 1.2rem;
        font-weight: 800;
        color: #059669;
    }
    .sell-price-old {
        font-size: 0.88rem;
        color: #94a3b8;
        text-decoration: line-through;
    }
    .sell-cod-note {
        font-size: 0.75rem;
        color: var(--text-tertiary, #64748b);
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .sell-card-footer {
        margin-top: auto;
        padding-top: 0.75rem;
        border-top: 1px solid var(--border-color, #f1f5f9);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .sell-owner-chip {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8rem;
        color: var(--text-secondary, #475569);
        text-decoration: none;
        min-width: 0;
    }
    .sell-owner-chip img {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }
    .sell-owner-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-weight: 600;
    }
    .sell-empty {
        text-align: center;
        padding: 4rem 1.5rem;
        background: var(--bg-card, #fff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 20px;
    }
    @media (max-width: 900px) {
        .sell-filter-bar {
            grid-template-columns: 1fr 1fr;
        }
        .sell-filter-bar .search-col {
            grid-column: 1 / -1;
        }
    }
    @media (max-width: 540px) {
        .sell-filter-bar {
            grid-template-columns: 1fr;
        }
    }
    [data-theme="dark"] .sell-filter-bar,
    [data-theme="dark"] .sell-card,
    [data-theme="dark"] .sell-empty {
        background: #1e293b;
        border-color: #334155;
    }
    [data-theme="dark"] .sell-filter-input,
    [data-theme="dark"] .sell-filter-select {
        background: #0f172a;
        border-color: #334155;
        color: #f8fafc;
    }
    [data-theme="dark"] .sell-card-title {
        color: #f8fafc;
    }
    [data-theme="dark"] .sell-price-final {
        color: #34d399;
    }
    [data-theme="dark"] .sell-card-footer {
        border-color: #334155;
    }
    [data-theme="dark"] .sell-owner-chip {
        color: #cbd5e1;
    }
</style>
@endpush

@section('content')
<div class="sell-market-container">
    <div class="sell-hero">
        <div>
            <h1><i class="fas fa-tags"></i> Books for Sale</h1>
            <p>Buy pre-loved books directly from fellow students at reasonable prices — Cash on Delivery.</p>
        </div>
        <div class="sell-hero-actions">
            @if (session('user_id'))
                <a href="{{ route('sell-books.create') }}" class="sell-hero-btn primary">
                    <i class="fas fa-plus-circle"></i> Sell a Book
                </a>
                <a href="{{ route('sell-requests.index') }}" class="sell-hero-btn secondary">
                    <i class="fas fa-receipt"></i> My Sell Requests
                </a>
            @else
                <a href="{{ route('login') }}" class="sell-hero-btn primary">
                    <i class="fas fa-sign-in-alt"></i> Login to Sell or Buy
                </a>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="margin-bottom: 1.25rem; padding: 1rem; border-radius: 12px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" style="margin-bottom: 1.25rem; padding: 1rem; border-radius: 12px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('sell-books.index') }}" class="sell-filter-bar">
        <div class="search-col">
            <input type="text" name="search" value="{{ $search }}" class="sell-filter-input" placeholder="Search title, author, ISBN, publisher...">
        </div>
        <select name="category" class="sell-filter-select">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="condition" class="sell-filter-select">
            <option value="">All Conditions</option>
            @foreach ($conditions as $condKey => $condDesc)
                <option value="{{ $condKey }}" @selected($selectedCondition === $condKey)>{{ $condKey }}</option>
            @endforeach
        </select>
        <select name="sort" class="sell-filter-select">
            <option value="newest" @selected($sort === 'newest')>Newest First</option>
            <option value="price_low" @selected($sort === 'price_low')>Price: Low to High</option>
            <option value="price_high" @selected($sort === 'price_high')>Price: High to Low</option>
            <option value="oldest" @selected($sort === 'oldest')>Oldest First</option>
        </select>
        <div style="display:flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if ($search || $selectedCategory || $selectedCondition || $hallFilter || $sort !== 'newest')
                <a href="{{ route('sell-books.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </div>
    </form>

    @if ($books->isEmpty())
        <div class="sell-empty">
            <i class="fas fa-book-open" style="font-size: 2.75rem; color: #94a3b8; margin-bottom: 1rem;"></i>
            <h3>No Books for Sale Right Now</h3>
            <p class="text-muted" style="margin-bottom: 1.25rem;">Try clearing your filters or be the first to list a book for sale.</p>
            @if (session('user_id'))
                <a href="{{ route('sell-books.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Add Book for Selling
                </a>
            @endif
        </div>
    @else
        <div class="sell-grid">
            @foreach ($books as $book)
                <article class="sell-card">
                    <a href="{{ route('sell-books.show', ['id' => $book->id]) }}" class="sell-card-cover">
                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" onerror="this.src='{{ asset('images/default-book-cover.jpg') }}'">
                        @if ($book->discount_badge_text)
                            <span class="sell-badge-discount">{{ $book->discount_badge_text }}</span>
                        @endif
                        <span class="sell-badge-condition">{{ $book->condition }}</span>
                    </a>
                    <div class="sell-card-body">
                        <span class="sell-card-cat">{{ $book->category }}</span>
                        <a href="{{ route('sell-books.show', ['id' => $book->id]) }}" class="sell-card-title">
                            {{ $book->title }}
                        </a>
                        <div class="sell-card-author">by {{ $book->author }}</div>

                        <div class="sell-price-row">
                            <span class="sell-price-final">৳{{ number_format((float) $book->final_price, 0) }}</span>
                            @if ($book->hasDiscount())
                                <span class="sell-price-old">৳{{ number_format((float) $book->price, 0) }}</span>
                            @endif
                        </div>
                        <span class="sell-cod-note"><i class="fas fa-hand-holding-usd"></i> Cash on Delivery</span>

                        <div class="sell-card-footer">
                            <a href="{{ route('profile', ['id' => $book->owner_id]) }}" class="sell-owner-chip">
                                <img src="{{ $book->owner?->profile_image_url ?? asset('images/avatars/default.jpg') }}" alt="{{ $book->owner_name }}">
                                <span>{{ $book->owner?->name ?? $book->owner_name }}</span>
                            </a>
                            <a href="{{ route('sell-books.show', ['id' => $book->id]) }}" class="btn btn-primary btn-sm">
                                View
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $books->links() }}
        </div>
    @endif
</div>
@endsection
