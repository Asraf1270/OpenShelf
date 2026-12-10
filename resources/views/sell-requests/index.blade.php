@extends('layouts.app')

@push('styles')
<style>
    .sell-dash-container {
        max-width: 1000px;
        margin: 2rem auto 4rem;
        padding: 0 1rem;
    }
    .sell-dash-hero {
        background: linear-gradient(135deg, #2C3E50 0%, #4C9F8A 100%);
        color: #fff;
        border-radius: 22px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    .sell-dash-hero h1 { margin: 0 0 0.25rem; font-size: 1.65rem; color: #fff; }
    .sell-dash-hero p { margin: 0; color: rgba(255,255,255,0.9); font-size: 0.92rem; }
    .sell-dash-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }
    .sell-dash-tab {
        padding: 0.65rem 1.15rem;
        border-radius: 999px;
        border: 1px solid var(--border-color, #e2e8f0);
        background: var(--bg-card, #ffffff);
        color: var(--text, #334155);
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
    }
    .sell-dash-tab.active {
        background: #4C9F8A;
        border-color: #4C9F8A;
        color: #fff;
    }
    .sell-tab-panel { display: none; }
    .sell-tab-panel.active { display: grid; gap: 1rem; }
    .sell-req-row {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        padding: 1.1rem 1.25rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .sell-req-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 0;
        flex: 1;
    }
    .sell-req-left img {
        width: 58px;
        height: 82px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .sell-badge {
        display: inline-block;
        padding: 0.25rem 0.6rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
    }
    .sell-badge.available, .sell-badge.completed { background: rgba(16, 185, 129, 0.14); color: #047857; }
    .sell-badge.locked { background: rgba(245, 158, 11, 0.16); color: #b45309; }
    .sell-badge.sold { background: rgba(59, 130, 246, 0.15); color: #1d4ed8; }
    .sell-badge.cancelled { background: rgba(239, 68, 68, 0.14); color: #b91c1c; }

    [data-theme="dark"] .sell-dash-tab,
    [data-theme="dark"] .sell-req-row {
        background: #1e293b;
        border-color: #334155;
        color: #f8fafc;
    }
    [data-theme="dark"] .sell-dash-tab.active {
        background: #4C9F8A;
        border-color: #4C9F8A;
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="sell-dash-container">
    <div class="sell-dash-hero">
        <div>
            <h1><i class="fas fa-receipt"></i> Sell &amp; Buy Requests</h1>
            <p>Manage incoming buyer orders, track your purchase requests, and edit your books for sale.</p>
        </div>
        <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
            <a href="{{ route('sell-books.create') }}" class="btn btn-outline" style="background:#fff; color:#2C3E50; border:none;">
                <i class="fas fa-plus-circle"></i> Add Book for Selling
            </a>
            <a href="{{ route('sell-books.index') }}" class="btn btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.45);">
                <i class="fas fa-store"></i> Marketplace
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="margin-bottom: 1rem; padding: 1rem; border-radius: 12px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" style="margin-bottom: 1rem; padding: 1rem; border-radius: 12px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="sell-dash-tabs">
        <button type="button" class="sell-dash-tab active" onclick="switchSellTab(event, 'orders-received')">
            Orders for My Books ({{ $receivedRequests->count() }})
        </button>
        <button type="button" class="sell-dash-tab" onclick="switchSellTab(event, 'my-purchases')">
            My Buy Requests ({{ $sentRequests->count() }})
        </button>
        <button type="button" class="sell-dash-tab" onclick="switchSellTab(event, 'my-listings')">
            My Books for Sale ({{ $mySellBooks->count() }})
        </button>
    </div>

    <div id="orders-received" class="sell-tab-panel active">
        @forelse ($receivedRequests as $req)
            <div class="sell-req-row">
                <div class="sell-req-left">
                    <img src="{{ $req->cover_url }}" alt="{{ $req->book_title }}" onerror="this.src='{{ asset('images/default-book-cover.jpg') }}'">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                            <strong>{{ $req->book_title }}</strong>
                            <span class="sell-badge {{ $req->status }}">{{ ucfirst($req->status) }}</span>
                        </div>
                        <div class="text-muted" style="font-size:0.86rem; margin-top:0.2rem;">
                            Customer: <strong>{{ $req->buyer_name }}</strong>
                            • Phone: <strong>{{ $req->buyer_phone ?: ($req->buyer?->phone ?? 'N/A') }}</strong>
                            • ৳{{ number_format((float) $req->agreed_price, 0) }} (COD)
                        </div>
                    </div>
                </div>
                <a href="{{ route('sell-requests.show', ['requestId' => $req->id]) }}" class="btn btn-primary btn-sm">
                    Manage Order
                </a>
            </div>
        @empty
            <div class="sell-req-row" style="justify-content:center; padding:2.5rem;">
                <span class="text-muted">No buy requests received yet.</span>
            </div>
        @endforelse
    </div>

    <div id="my-purchases" class="sell-tab-panel">
        @forelse ($sentRequests as $req)
            <div class="sell-req-row">
                <div class="sell-req-left">
                    <img src="{{ $req->cover_url }}" alt="{{ $req->book_title }}" onerror="this.src='{{ asset('images/default-book-cover.jpg') }}'">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                            <strong>{{ $req->book_title }}</strong>
                            <span class="sell-badge {{ $req->status }}">{{ ucfirst($req->status) }}</span>
                        </div>
                        <div class="text-muted" style="font-size:0.86rem; margin-top:0.2rem;">
                            Seller: <strong>{{ $req->owner_name }}</strong>
                            • Phone: <strong>{{ $req->owner_phone ?: ($req->owner?->phone ?? 'N/A') }}</strong>
                            • ৳{{ number_format((float) $req->agreed_price, 0) }} (COD)
                        </div>
                    </div>
                </div>
                <a href="{{ route('sell-requests.show', ['requestId' => $req->id]) }}" class="btn btn-primary btn-sm">
                    View Request &amp; Contact
                </a>
            </div>
        @empty
            <div class="sell-req-row" style="justify-content:center; padding:2.5rem;">
                <span class="text-muted">You haven't requested to buy any books yet.</span>
            </div>
        @endforelse
    </div>

    <div id="my-listings" class="sell-tab-panel">
        @forelse ($mySellBooks as $book)
            <div class="sell-req-row">
                <div class="sell-req-left">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" onerror="this.src='{{ asset('images/default-book-cover.jpg') }}'">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                            <a href="{{ route('sell-books.show', ['id' => $book->id]) }}" style="font-weight:700; text-decoration:none; color:inherit;">
                                {{ $book->title }}
                            </a>
                            <span class="sell-badge {{ $book->status }}">{{ ucfirst($book->status) }}</span>
                        </div>
                        <div class="text-muted" style="font-size:0.86rem; margin-top:0.2rem;">
                            by {{ $book->author }} • ৳{{ number_format((float) $book->final_price, 0) }}
                            @if ($book->hasDiscount())
                                <span style="text-decoration:line-through;">৳{{ number_format((float) $book->price, 0) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                    @if ($book->status === 'available')
                        <a href="{{ route('sell-books.edit', ['id' => $book->id]) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    @elseif ($book->status === 'locked' && $book->activeRequest)
                        <a href="{{ route('sell-requests.show', ['requestId' => $book->activeRequest->id]) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-phone-alt"></i> Buyer Contact
                        </a>
                    @endif
                    <a href="{{ route('sell-books.show', ['id' => $book->id]) }}" class="btn btn-primary btn-sm">
                        View
                    </a>
                </div>
            </div>
        @empty
            <div class="sell-req-row" style="justify-content:center; padding:2.5rem;">
                <span class="text-muted">You haven't listed any books for sale yet.</span>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
function switchSellTab(evt, panelId) {
    document.querySelectorAll('.sell-tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.sell-dash-tab').forEach(b => b.classList.remove('active'));
    document.getElementById(panelId)?.classList.add('active');
    evt.currentTarget.classList.add('active');
}
</script>
@endpush
