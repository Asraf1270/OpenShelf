@extends('layouts.app')

@push('styles')
<style>
    .sreq-container {
        max-width: 820px;
        margin: 2rem auto 4rem;
        padding: 0 1rem;
    }
    .sreq-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 22px;
        padding: 1.75rem;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    }
    .sreq-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        margin-bottom: 1.5rem;
    }
    .sreq-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.4rem 0.9rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .sreq-status-locked { background: rgba(245, 158, 11, 0.15); color: #b45309; }
    .sreq-status-completed { background: rgba(16, 185, 129, 0.15); color: #047857; }
    .sreq-status-cancelled { background: rgba(239, 68, 68, 0.15); color: #b91c1c; }

    .sreq-book-box {
        display: flex;
        gap: 1.25rem;
        align-items: center;
        padding: 1rem;
        border-radius: 16px;
        background: var(--bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        margin-bottom: 1.5rem;
    }
    .sreq-book-box img {
        width: 76px;
        height: 108px;
        object-fit: cover;
        border-radius: 10px;
        flex-shrink: 0;
    }
    .sreq-contact-box {
        border-radius: 18px;
        padding: 1.35rem;
        background: linear-gradient(135deg, rgba(76, 159, 138, 0.12), rgba(44, 62, 80, 0.06));
        border: 1.5px solid rgba(76, 159, 138, 0.35);
        margin-bottom: 1.5rem;
    }
    .sreq-phone-big {
        font-size: 1.35rem;
        font-weight: 900;
        color: var(--text-primary, #0f172a);
        letter-spacing: 0.02em;
        margin: 0.35rem 0 0.75rem;
    }
    .sreq-contact-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .sreq-btn-call {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.65rem 1.15rem;
        border-radius: 12px;
        background: #2C3E50;
        color: #fff;
        font-weight: 700;
        font-size: 0.88rem;
        text-decoration: none;
    }
    .sreq-btn-wa {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.65rem 1.15rem;
        border-radius: 12px;
        background: #16a34a;
        color: #fff;
        font-weight: 700;
        font-size: 0.88rem;
        text-decoration: none;
    }
    .sreq-actions-panel {
        border-top: 1px solid var(--border-color, #e2e8f0);
        padding-top: 1.5rem;
        margin-top: 1.5rem;
        display: grid;
        gap: 1rem;
    }
    .sreq-cancel-box {
        background: rgba(239, 68, 68, 0.06);
        border: 1px solid rgba(239, 68, 68, 0.22);
        border-radius: 14px;
        padding: 1rem;
    }
    [data-theme="dark"] .sreq-card { background: #1e293b; border-color: #334155; }
    [data-theme="dark"] .sreq-book-box { background: #0f172a; border-color: #334155; }
    [data-theme="dark"] .sreq-phone-big { color: #f8fafc; }
    [data-theme="dark"] .sreq-status-locked { color: #fcd34d; }
    [data-theme="dark"] .sreq-status-completed { color: #6ee7b7; }
    [data-theme="dark"] .sreq-status-cancelled { color: #fda4af; }
</style>
@endpush

@section('content')
@php
    $rawContactPhone = $isBuyer
        ? ($sellRequest->owner_phone ?: ($owner?->phone ?? ''))
        : ($sellRequest->buyer_phone ?: ($buyer?->phone ?? ''));

    $digitsPhone = preg_replace('/[^0-9]/', '', $rawContactPhone);
    $waPhone = strlen($digitsPhone) === 11 ? '88' . $digitsPhone : $digitsPhone;

    $contactName = $isBuyer
        ? ($owner?->name ?? $sellRequest->owner_name)
        : ($buyer?->name ?? $sellRequest->buyer_name);

    $contactSubInfo = $isBuyer
        ? trim(($owner?->hall_name ?? '') . ($owner?->room_number ? ' • Room ' . $owner->room_number : ''))
        : trim(($buyer?->department ?? '') . ($buyer?->hall_name ? ' • ' . $buyer->hall_name : ''));

    $waMsg = rawurlencode("Hello {$contactName}, regarding \"{$sellRequest->book_title}\" (৳" . number_format((float) $sellRequest->agreed_price, 0) . ") on OpenShelf Cash on Delivery.");
@endphp

<div class="sreq-container">
    <div style="margin-bottom: 1rem; display:flex; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
        <a href="{{ route('sell-requests.index') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-left"></i> All Sell Requests
        </a>
        @if ($sellBook)
            <a href="{{ route('sell-books.show', ['id' => $sellBook->id]) }}" class="btn btn-outline btn-sm">
                <i class="fas fa-book"></i> View Book Listing
            </a>
        @endif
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

    <div class="sreq-card">
        <div class="sreq-header">
            <div>
                <h1 style="margin:0 0 0.25rem; font-size:1.5rem;">
                    <i class="fas fa-handshake" style="color: #4C9F8A;"></i>
                    {{ $isOwner ? 'Incoming Buy Request' : 'Your Buy Request' }}
                </h1>
                <div class="text-muted" style="font-size: 0.85rem;">
                    Request ID: <strong>{{ $sellRequest->id }}</strong> • {{ $sellRequest->created_at?->format('M j, Y g:i A') }}
                </div>
            </div>

            <span class="sreq-status-pill sreq-status-{{ $sellRequest->status }}">
                @if ($sellRequest->status === 'locked')
                    <i class="fas fa-lock"></i> Locked (COD Pending)
                @elseif ($sellRequest->status === 'completed')
                    <i class="fas fa-check-circle"></i> Completed / Sold
                @else
                    <i class="fas fa-times-circle"></i> Cancelled
                @endif
            </span>
        </div>

        <div class="sreq-book-box">
            <img src="{{ $sellRequest->cover_url }}" alt="{{ $sellRequest->book_title }}" onerror="this.src='{{ asset('images/default-book-cover.jpg') }}'">
            <div style="flex:1; min-width: 0;">
                <h3 style="margin:0 0 0.25rem;">{{ $sellRequest->book_title }}</h3>
                <p class="text-muted" style="margin:0 0 0.45rem;">by {{ $sellRequest->book_author }}</p>
                <div style="display:flex; flex-wrap:wrap; gap:0.75rem; align-items:center;">
                    <span style="font-size:1.25rem; font-weight:900; color:#059669;">৳{{ number_format((float) $sellRequest->agreed_price, 0) }}</span>
                    <span class="badge" style="background:rgba(76,159,138,0.15); color:#2d6a5b; padding:0.25rem 0.6rem; border-radius:999px; font-size:0.78rem; font-weight:700;">
                        <i class="fas fa-hand-holding-usd"></i> Cash on Delivery
                    </span>
                </div>
            </div>
        </div>

        @if ($sellRequest->status === 'locked')
            <div class="sreq-contact-box">
                <div style="font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:#4C9F8A;">
                    {{ $isBuyer ? 'Owner Contact Information' : 'Customer Contact Information' }}
                </div>
                <div style="font-size: 1.05rem; font-weight: 700; margin-top: 0.25rem;">
                    {{ $contactName }}
                    @if ($contactSubInfo)
                        <span class="text-muted" style="font-weight: 500; font-size: 0.88rem;">({{ $contactSubInfo }})</span>
                    @endif
                </div>
                <div class="sreq-phone-big">
                    <i class="fas fa-phone-alt" style="color:#4C9F8A; font-size:1.05rem;"></i>
                    {{ $rawContactPhone ?: 'Phone number not provided' }}
                </div>
                @if ($rawContactPhone)
                    <div class="sreq-contact-actions">
                        <a href="tel:{{ $rawContactPhone }}" class="sreq-btn-call">
                            <i class="fas fa-phone"></i> Call {{ $isBuyer ? 'Owner' : 'Customer' }}
                        </a>
                        @if ($waPhone)
                            <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank" rel="noopener" class="sreq-btn-wa">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        @endif
                    </div>
                @endif
                <p class="text-muted" style="margin: 0.85rem 0 0; font-size: 0.85rem;">
                    <i class="fas fa-info-circle"></i> Contact each other to arrange a campus meetup and complete the handover with <strong>Cash on Delivery</strong>. This book is hidden from all other users while locked.
                </p>
            </div>
        @endif

        @if ($sellRequest->message)
            <div style="padding: 0.9rem 1rem; border-radius: 12px; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.25); margin-bottom: 1rem;">
                <div style="font-size:0.75rem; font-weight:800; text-transform:uppercase; color:#b45309; margin-bottom:0.25rem;">
                    Customer Note
                </div>
                <div>{!! nl2br(e($sellRequest->message)) !!}</div>
            </div>
        @endif

        @if ($sellRequest->status === 'cancelled')
            <div class="alert alert-danger" style="padding: 1rem; border-radius: 14px;">
                <div>
                    <strong>Cancelled by {{ ucfirst($sellRequest->cancelled_by_role ?? 'user') }}</strong>
                    @if ($sellRequest->cancelled_at)
                        on {{ $sellRequest->cancelled_at->format('M j, Y g:i A') }}
                    @endif
                    @if ($sellRequest->cancel_reason)
                        <div style="margin-top:0.35rem;">Reason: {{ $sellRequest->cancel_reason }}</div>
                    @endif
                    <div style="margin-top:0.35rem; font-size:0.88rem;">The book has been unlocked and is visible for other buyers again.</div>
                </div>
            </div>
        @elseif ($sellRequest->status === 'completed')
            <div class="alert alert-success" style="padding: 1rem; border-radius: 14px;">
                <div>
                    <strong>Sale Completed!</strong> Handover and Cash on Delivery confirmed
                    @if ($sellRequest->completed_at)
                        on {{ $sellRequest->completed_at->format('M j, Y g:i A') }}
                    @endif.
                </div>
            </div>
        @endif

        @if ($sellRequest->status === 'locked')
            <div class="sreq-actions-panel">
                @if ($isOwner)
                    <form method="POST" action="{{ route('sell-requests.complete', ['requestId' => $sellRequest->id]) }}" onsubmit="return confirm('Confirm that you handed over the book and received Cash on Delivery?');">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width:100%;">
                            <i class="fas fa-check-circle"></i> Mark as Sold (Handover &amp; Cash Received)
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('sell-requests.cancel', ['requestId' => $sellRequest->id]) }}" class="sreq-cancel-box" onsubmit="return confirm('Cancel this request? The book will be unlocked so other users can buy it.');">
                    @csrf
                    <div style="font-weight:700; margin-bottom:0.5rem; color:#b91c1c;">
                        <i class="fas fa-ban"></i>
                        {{ $isOwner ? 'Cannot sell this book right now?' : 'Changed your mind / Cannot buy?' }}
                    </div>
                    <input type="text" name="cancel_reason" class="form-input" placeholder="Optional reason for cancellation..." style="margin-bottom:0.65rem;">
                    <button type="submit" class="btn btn-outline" style="color:#ef4444; border-color:#ef4444; width:100%;">
                        <i class="fas fa-times-circle"></i> Cancel Request &amp; Unlock Book
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
