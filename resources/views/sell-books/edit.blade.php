@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/add-book.css') }}">
    <style>
        .sell-pricing-card {
            background: var(--bg-card, #ffffff);
            border: 1.5px solid var(--border-color, #e2e8f0);
            border-radius: 1rem;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }
        .sell-pricing-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .sell-pricing-header h3 {
            margin: 0 0 0.25rem;
            font-size: 1.05rem;
            font-weight: 700;
        }
        .price-preview-pill {
            background: rgba(76, 159, 138, 0.14);
            color: #2d6a5b;
            border: 1px solid rgba(76, 159, 138, 0.35);
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            font-size: 0.9rem;
        }
        [data-theme="dark"] .sell-pricing-card {
            background: #1e293b;
            border-color: #334155;
        }
        [data-theme="dark"] .price-preview-pill {
            color: #6ee7b7;
        }
    </style>
@endpush

@section('content')
<div class="container">
    <div class="add-container">
        <div style="margin-bottom: var(--space-6); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1><i class="fas fa-edit" style="color: var(--secondary, #4C9F8A);"></i> Edit Book Listing</h1>
                <p class="text-muted">Update details, price, or discount for "{{ $sellBook->title }}"</p>
            </div>
            <a href="{{ route('sell-books.show', ['id' => $sellBook->id]) }}" class="btn btn-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Book
            </a>
        </div>

        <form method="POST" action="{{ route('sell-books.update', ['id' => $sellBook->id]) }}" enctype="multipart/form-data" id="sellBookForm">
            @csrf

            @include('sell-books._form', ['sellBook' => $sellBook])

            <div class="d-flex gap-3 mt-6" style="display:flex; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('sell-books.show', ['id' => $sellBook->id]) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@include('sell-books._form_scripts')
@endpush
