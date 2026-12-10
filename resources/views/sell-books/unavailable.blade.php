@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 640px; margin: 3rem auto; padding: 1.5rem;">
    <div style="background: var(--bg-card, #ffffff); border: 1px solid var(--border-color, #e2e8f0); border-radius: 20px; padding: 2.5rem 2rem; text-align: center; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);">
        <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(239, 68, 68, 0.12); color: #ef4444; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-bottom: 1rem;">
            <i class="fas fa-lock"></i>
        </div>
        <h1 style="margin-bottom: 0.75rem;">Book Currently Unavailable</h1>
        <p class="text-muted" style="margin-bottom: 1.75rem; line-height: 1.6;">
            This book is currently locked by another buyer or has already been sold. If the current request is cancelled, it will appear on the marketplace again.
        </p>
        <a href="{{ route('sell-books.index') }}" class="btn btn-primary">
            <i class="fas fa-store"></i> Browse Available Books for Sale
        </a>
    </div>
</div>
@endsection
