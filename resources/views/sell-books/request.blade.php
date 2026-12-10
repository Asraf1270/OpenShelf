@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/borrow-request.css') }}?v={{ file_exists(public_path('css/borrow-request.css')) ? filemtime(public_path('css/borrow-request.css')) : '1' }}">
@endpush

@section('content')
<div class="borrow-container">
    <div class="borrow-card">
        <h1><i class="fas fa-shopping-bag" style="color: #4C9F8A;"></i> Request to Buy &amp; Lock Book</h1>

        <div class="info-box" style="background: rgba(76, 159, 138, 0.12); border-color: rgba(76, 159, 138, 0.3);">
            <i class="fas fa-lock"></i>
            <span>
                Confirming will <strong>lock this book</strong> so no one else can see or request it. You will immediately get the owner's contact number, and the owner will receive your contact number to hand over the book with <strong>Cash on Delivery</strong>.
            </span>
        </div>

        <div class="book-summary">
            <img src="{{ $sellBook->cover_url }}" alt="{{ $sellBook->title }}" onerror="this.src='{{ asset('images/default-book-cover.jpg') }}'">
            <div class="book-summary-meta">
                <h3>{{ $sellBook->title }}</h3>
                <p>by {{ $sellBook->author }}</p>
                <p class="book-owner">Seller: {{ $owner?->name ?? $sellBook->owner_name }} ({{ $owner?->hall_name ?? $sellBook->hall_name }})</p>
                <p style="margin-top: 0.35rem; font-weight: 800; color: #059669; font-size: 1.1rem;">
                    Price: ৳{{ number_format((float) $sellBook->final_price, 0) }} (Cash on Delivery)
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('sell-books.request.store', ['id' => $sellBook->id]) }}" class="borrow-form">
            @csrf

            <div class="form-group">
                <label class="form-label"><i class="fas fa-phone"></i> Your Contact Number *</label>
                <input type="text" name="buyer_phone" class="form-control" value="{{ old('buyer_phone', $buyer->phone) }}" placeholder="e.g. 017XXXXXXXX" required>
                <small class="text-muted">Shared with the owner so they can contact you for handover.</small>
                @error('buyer_phone')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label"><i class="fas fa-comment-dots"></i> Meetup / Delivery Note (Optional)</label>
                <textarea name="message" class="form-control" rows="3" placeholder="Mention your hall, preferred campus meetup spot, or time...">{{ old('message') }}</textarea>
                @error('message')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-lock"></i> Confirm &amp; Lock Book (COD)
                </button>
                <a href="{{ route('sell-books.show', ['id' => $sellBook->id]) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
