@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/book.css') }}?v={{ file_exists(public_path('css/book.css')) ? filemtime(public_path('css/book.css')) : '1' }}">
    <style>
        .sell-price-banner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin: 1rem auto 1.5rem;
            padding: 0.9rem 1.25rem;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            border-radius: 16px;
            max-width: 460px;
        }
        .sell-final-amount {
            font-size: 1.85rem;
            font-weight: 900;
            color: #059669;
        }
        .sell-old-amount {
            font-size: 1.1rem;
            color: #94a3b8;
            text-decoration: line-through;
        }
        .sell-discount-pill {
            background: #ef4444;
            color: #fff;
            font-size: 0.78rem;
            font-weight: 800;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
        }
        .sell-cod-pill {
            background: rgba(44, 62, 80, 0.08);
            color: var(--text-main, #0f172a);
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
        }
        [data-theme="dark"] .sell-final-amount {
            color: #34d399;
        }
        [data-theme="dark"] .sell-cod-pill {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
        }
    </style>
@endpush

@section('content')
<div class="book-detail">
    @if (session('success'))
        <div class="alert alert-success" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: 12px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: 12px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="book-content-wrapper">
        <div class="detail-cover-container">
            <div class="detail-cover-wrapper">
                <img src="{{ $sellBook->detail_cover_url }}"
                     alt="{{ $sellBook->title }}"
                     class="detail-cover-flat"
                     onerror="this.src='{{ asset('images/default-book-cover.jpg') }}'">

                <span class="status-badge-minimal {{ $sellBook->status === 'available' ? 'available' : 'borrowed' }}">
                    <i class="fas fa-circle"></i>
                    {{ $sellBook->status === 'available' ? 'For Sale' : ucfirst($sellBook->status) }}
                </span>
            </div>
        </div>

        <div class="book-header-section">
            <h1 class="detail-book-title">{{ $sellBook->title }}</h1>
            <div class="detail-book-author">by {{ $sellBook->author }}</div>

            <div class="sell-price-banner">
                <span class="sell-final-amount">৳{{ number_format((float) $sellBook->final_price, 0) }}</span>
                @if ($sellBook->hasDiscount())
                    <span class="sell-old-amount">৳{{ number_format((float) $sellBook->price, 0) }}</span>
                    <span class="sell-discount-pill">{{ $sellBook->discount_badge_text }}</span>
                @endif
                <span class="sell-cod-pill"><i class="fas fa-hand-holding-usd"></i> Cash on Delivery</span>
            </div>
        </div>

        <div class="meta-grid">
            <div class="meta-item">
                <div class="meta-icon"><i class="fas fa-tag"></i></div>
                <span class="meta-label">Category</span>
                <span class="meta-value">{{ $sellBook->category }}</span>
            </div>
            <div class="meta-item">
                <div class="meta-icon"><i class="fas fa-star"></i></div>
                <span class="meta-label">Condition</span>
                <span class="meta-value">{{ $sellBook->condition }}</span>
            </div>
            <div class="meta-item">
                <div class="meta-icon"><i class="fas fa-calendar"></i></div>
                <span class="meta-label">Listed</span>
                <span class="meta-value">{{ $sellBook->created_at?->format('M j, Y') }}</span>
            </div>
            <div class="meta-item">
                <div class="meta-icon"><i class="fas fa-eye"></i></div>
                <span class="meta-label">Views</span>
                <span class="meta-value">{{ number_format($sellBook->views ?? 0) }}</span>
            </div>
        </div>

        <div class="owner-section">
            <a href="{{ route('profile', ['id' => $sellBook->owner_id]) }}" class="detail-owner-card">
                <div class="detail-owner-avatar-container">
                    <img src="{{ $owner?->profile_image_url ?? asset('images/avatars/default.jpg') }}"
                         class="detail-owner-avatar-large"
                         alt="{{ $owner?->name ?? 'Owner' }}"
                         onerror="this.src='{{ asset('images/avatars/default.jpg') }}'">
                </div>
                <div style="flex:1">
                    <div class="detail-owner-name">{{ $owner?->name ?? $sellBook->owner_name ?? 'Seller' }}</div>
                    <div class="detail-owner-details">
                        <span><i class="fas fa-hotel"></i> {{ $owner?->hall_name ?? $sellBook->hall_name ?? 'N/A' }}</span>
                        <span><i class="fas fa-building"></i> {{ $owner?->department ?? 'N/A' }}</span>
                    </div>
                </div>
                <div style="color: var(--primary); opacity: 0.5;">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
        </div>

        <div class="action-section borrow-card">
            <div class="borrow-card-header">
                @if ($isOwner)
                    <span class="card-status-label"><i class="fas fa-user-cog"></i> You Own This Listing</span>
                @elseif ($isActiveBuyer)
                    <span class="card-status-label available"><i class="fas fa-lock"></i> Locked by You — Ready for COD Handover</span>
                @elseif ($sellBook->status === 'available')
                    <span class="card-status-label available"><i class="fas fa-check-circle"></i> Available to Buy (Cash on Delivery)</span>
                @else
                    <span class="card-status-label unavailable"><i class="fas fa-info-circle"></i> {{ ucfirst($sellBook->status) }}</span>
                @endif
            </div>

            <div class="action-group" style="display:flex; flex-wrap:wrap; gap:0.75rem;">
                @if ($isOwner)
                    @if ($sellBook->status === 'available')
                        <a href="{{ route('sell-books.edit', ['id' => $sellBook->id]) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Listing / Price / Discount
                        </a>
                        <form method="POST" action="{{ route('sell-books.destroy', ['id' => $sellBook->id]) }}" onsubmit="return confirm('Delete this book from sale?');">
                            @csrf
                            <button type="submit" class="btn btn-outline" style="color:#ef4444; border-color:#ef4444;">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    @elseif ($sellBook->status === 'locked' && $activeRequest)
                        <a href="{{ route('sell-requests.show', ['requestId' => $activeRequest->id]) }}" class="btn btn-primary">
                            <i class="fas fa-phone-alt"></i> View Buyer Request &amp; Contact Number
                        </a>
                    @else
                        <a href="{{ route('sell-requests.index') }}" class="btn btn-outline">
                            <i class="fas fa-receipt"></i> View Sell History
                        </a>
                    @endif
                @elseif ($isActiveBuyer && $activeRequest)
                    <a href="{{ route('sell-requests.show', ['requestId' => $activeRequest->id]) }}" class="btn btn-primary">
                        <i class="fas fa-phone-alt"></i> Open Request Page &amp; Owner Contact
                    </a>
                @elseif ($sellBook->status === 'available')
                    @if ($isLoggedIn)
                        <a href="{{ route('sell-books.request', ['id' => $sellBook->id]) }}" class="btn btn-primary">
                            <i class="fas fa-shopping-bag"></i> Buy &amp; Lock This Book (৳{{ number_format((float) $sellBook->final_price, 0) }})
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Login to Buy This Book
                        </a>
                    @endif
                @endif

                <a href="{{ route('sell-books.index') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> All Books for Sale
                </a>
            </div>
        </div>

        <div class="tabs-container">
            <div class="tabs" role="tablist" aria-label="Book details tabs">
                <button type="button" class="tab active" data-tab="description" aria-selected="true">Description</button>
                <button type="button" class="tab" data-tab="details" aria-selected="false">Book Details</button>
            </div>

            <div id="description-tab" class="tab-content active">
                <div class="book-description-markdown">
                    {!! $descriptionHtml !== '' ? $descriptionHtml : '<p>No description provided by the seller.</p>' !!}
                </div>
            </div>

            <div id="details-tab" class="tab-content" hidden>
                <div class="detail-grid">
                    <div class="detail-item"><label>Condition</label><span>{{ $sellBook->condition }}</span></div>
                    <div class="detail-item"><label>Category</label><span>{{ $sellBook->category }}</span></div>
                    <div class="detail-item"><label>Page No.</label><span>{{ $sellBook->pages ?: 'N/A' }}</span></div>
                    <div class="detail-item"><label>ISBN</label><span>{{ $sellBook->isbn ?: 'N/A' }}</span></div>
                    <div class="detail-item"><label>Publisher</label><span>{{ $sellBook->publisher ?: 'N/A' }}</span></div>
                    <div class="detail-item"><label>Publication Year</label><span>{{ $sellBook->publication_year ?: 'N/A' }}</span></div>
                    <div class="detail-item"><label>When Bought</label><span>{{ $sellBook->bought_at ?: 'N/A' }}</span></div>
                    <div class="detail-item"><label>Edition</label><span>{{ $sellBook->edition ?: 'N/A' }}</span></div>
                    <div class="detail-item"><label>Language</label><span>{{ $sellBook->language ?: 'N/A' }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchTab(tab) {
        const tabButtons = document.querySelectorAll('.tabs-container .tab');
        const tabContents = document.querySelectorAll('.tabs-container .tab-content');
        tabButtons.forEach(button => {
            const isActive = button.getAttribute('data-tab') === tab;
            button.classList.toggle('active', isActive);
            button.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        tabContents.forEach(content => {
            const isActive = content.id === `${tab}-tab`;
            content.classList.toggle('active', isActive);
            content.hidden = !isActive;
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.tabs-container .tab').forEach(button => {
            button.addEventListener('click', () => switchTab(button.getAttribute('data-tab')));
        });
    });
</script>
@endpush
