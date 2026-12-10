@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="profile-hero"></div>

<div class="profile-container">
    <div class="glass-card reveal active">
        <div class="profile-avatar-wrapper">
            <img src="{{ $user->profile_image_url }}"
                 alt="{{ $user->name }}"
                 class="profile-avatar">
        </div>

        <h1 class="profile-name" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
            {{ $user->name }}
            @if($user->boipoka_badge > 0)
                @php
                    $badgeColors = [1 => '#FFD700', 2 => '#C0C0C0', 3 => '#CD7F32', 4 => '#4C9F8A'];
                    $badgeColor = $badgeColors[$user->boipoka_badge] ?? '#4C9F8A';
                    
                    if ($user->boipoka_badge == 1) $badgeText = '1st';
                    elseif ($user->boipoka_badge == 2) $badgeText = '2nd';
                    elseif ($user->boipoka_badge == 3) $badgeText = '3rd';
                    else $badgeText = 'Top 10';
                    
                    $badgeTitle = $user->boipoka_badge <= 3 ? 'Boipoka Rank ' . $user->boipoka_badge : 'Boipoka Top 10';
                @endphp
                <span class="boipoka-badge" title="{{ $badgeTitle }}" style="color: {{ $badgeColor }}; font-size: 1.6rem; display: flex; align-items: center; position: relative; justify-content: center;">
                    <i class="fas fa-certificate"></i>
                    @if($user->boipoka_badge <= 3)
                        <span style="position: absolute; font-size: 0.55rem; color: #fff; font-weight: 900; top: 50%; left: 50%; transform: translate(-50%, -50%); text-shadow: 0 1px 2px rgba(0,0,0,0.3);">{{ $badgeText }}</span>
                    @else
                        <span style="position: absolute; font-size: 0.45rem; color: #fff; font-weight: 900; top: 50%; left: 50%; transform: translate(-50%, -50%); text-shadow: 0 1px 2px rgba(0,0,0,0.3);">{{ $badgeText }}</span>
                    @endif
                </span>
            @endif
        </h1>
        <div class="profile-subtitle">
            <i class="fas fa-graduation-cap"></i> {{ $user->department ?? 'N/A' }}
        </div>

        <div class="profile-meta">
            <span class="meta-item"><i class="far fa-calendar-alt"></i> Joined {{ $memberSince }}</span>
        </div>

        <div class="profile-bio">
            @if (! empty($user->bio))
                <p>{!! nl2br(e($user->bio)) !!}</p>
            @else
                <p class="no-bio"><i class="fas fa-info-circle"></i> No bio available yet.</p>
            @endif
        </div>

        <div class="info-grid">
            <div class="info-card">
                <div class="info-icon dept-icon">
                    <i class="fas fa-university"></i>
                </div>
                <div class="info-content">
                    <span class="info-label">Department</span>
                    <span class="info-value">{{ $user->department ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon session-icon">
                    <i class="far fa-calendar-check"></i>
                </div>
                <div class="info-content">
                    <span class="info-label">Session</span>
                    <span class="info-value">{{ $user->session ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon hall-icon">
                    <i class="fas fa-hotel"></i>
                </div>
                <div class="info-content">
                    <span class="info-label">Hall</span>
                    <span class="info-value">{{ $user->hall_name ?: 'N/A' }}</span>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon room-icon">
                    <i class="fas fa-door-open"></i>
                </div>
                <div class="info-content">
                    <span class="info-label">Room</span>
                    <span class="info-value">{{ $user->room_number ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <span class="stat-count">{{ $stats['owned'] }}</span>
                <span class="stat-text">Owned</span>
            </div>
            <div class="stat-card">
                <span class="stat-count">{{ $stats['borrowed'] }}</span>
                <span class="stat-text">Borrowed</span>
            </div>
            <div class="stat-card">
                <span class="stat-count">{{ $stats['lent'] }}</span>
                <span class="stat-text">Lent</span>
            </div>
        </div>

        <div class="profile-actions-wrapper">
            @if ($isOwnProfile)
                <div class="action-buttons-row" style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); max-width: 620px;">
                    <a href="{{ route('settings.edit-profile') }}" class="btn btn-profile-action add-btn" style="justify-content: center;">
                        <i class="fas fa-user-edit"></i> Edit Profile
                    </a>
                    <a href="/add-book/" class="btn btn-profile-action edit-btn" style="justify-content: center;">
                        <i class="fas fa-plus-circle"></i> Add Book
                    </a>
                    <a href="{{ route('sell-books.create') }}" class="btn btn-profile-action edit-btn" style="justify-content: center; background: #0d9488;">
                        <i class="fas fa-tag"></i> Sell Book
                    </a>
                </div>
                <div style="margin-top: 0.25rem;">
                    <a href="{{ route('sell-requests.index') }}" style="font-size: 0.85rem; font-weight: 700; color: var(--profile-primary); text-decoration: none;">
                        <i class="fas fa-receipt"></i> Manage Sell Requests &amp; Listings
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="profile-tabs" @if (! $showSensitiveInfo) style="max-width: 340px; margin: 3rem auto 2rem;" @else style="max-width: 560px;" @endif>
        <button class="tab-btn active" onclick="switchTab(event, 'owned')">Books Owned</button>
        <button class="tab-btn" onclick="switchTab(event, 'for-sale')">For Sale ({{ $sellBooks->count() }})</button>
        @if ($showSensitiveInfo)
            <button class="tab-btn" onclick="switchTab(event, 'borrowed')">Borrowed</button>
            <button class="tab-btn" onclick="switchTab(event, 'lent')">Lent</button>
        @endif
    </div>

    <div id="owned" class="tab-content active">
        @if ($ownedBooks->isEmpty())
            <div style="text-align: center; padding: 4rem 2rem; background: rgba(255,255,255,0.5); border-radius: var(--radius-xl);">
                <i class="fas fa-book-open" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                <p>No owned books to show.</p>
            </div>
        @else
            <div id="desktop-view-wrapper" class="hide-on-mobile">
                <x-book-card-grid :books="$ownedBooks" :showOwner="false" />
            </div>
            <div id="mobile-view-wrapper" class="show-on-mobile">
                <x-book-card-list :books="$ownedBooks" :showOwner="false" />
            </div>
        @endif
    </div>

    <div id="for-sale" class="tab-content">
        @if ($sellBooks->isEmpty())
            <div style="text-align: center; padding: 4rem 2rem; background: rgba(255,255,255,0.5); border-radius: var(--radius-xl);">
                <i class="fas fa-tags" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                <p>No books listed for sale.</p>
                @if ($isOwnProfile)
                    <a href="{{ route('sell-books.create') }}" class="btn btn-profile-action edit-btn" style="margin-top: 1rem; text-decoration: none;">
                        <i class="fas fa-tag"></i> Add Book for Selling
                    </a>
                @endif
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem;">
                @foreach ($sellBooks as $sBook)
                    <div style="background: var(--profile-card-bg); border: 1px solid var(--profile-item-border); border-radius: 16px; overflow: hidden; display: flex; flex-direction: column;">
                        <a href="{{ route('sell-books.show', ['id' => $sBook->id]) }}" style="display: block; aspect-ratio: 2/3; overflow: hidden; position: relative;">
                            <img src="{{ $sBook->cover_url }}" alt="{{ $sBook->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; top: 0.6rem; right: 0.6rem; background: {{ $sBook->status === 'available' ? '#10b981' : ($sBook->status === 'locked' ? '#f59e0b' : '#3b82f6') }}; color: #fff; padding: 0.2rem 0.55rem; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">
                                {{ ucfirst($sBook->status) }}
                            </span>
                        </a>
                        <div style="padding: 1rem; display: flex; flex-direction: column; gap: 0.35rem; flex: 1;">
                            <a href="{{ route('sell-books.show', ['id' => $sBook->id]) }}" style="font-weight: 700; color: inherit; text-decoration: none;">{{ $sBook->title }}</a>
                            <div style="font-size: 0.85rem; color: var(--gray-500);">by {{ $sBook->author }}</div>
                            <div style="font-weight: 800; color: #059669; font-size: 1.05rem;">
                                ৳{{ number_format((float) $sBook->final_price, 0) }}
                                @if ($sBook->hasDiscount())
                                    <span style="text-decoration: line-through; color: #94a3b8; font-weight: 400; font-size: 0.85rem;">৳{{ number_format((float) $sBook->price, 0) }}</span>
                                @endif
                            </div>
                            <div style="margin-top: auto; padding-top: 0.5rem; display: flex; gap: 0.5rem;">
                                @if ($isOwnProfile && $sBook->status === 'available')
                                    <a href="{{ route('sell-books.edit', ['id' => $sBook->id]) }}" class="btn btn-sm btn-outline" style="flex: 1; text-align: center;">Edit</a>
                                @elseif ($isOwnProfile && $sBook->status === 'locked' && $sBook->activeRequest)
                                    <a href="{{ route('sell-requests.show', ['requestId' => $sBook->activeRequest->id]) }}" class="btn btn-sm btn-primary" style="flex: 1; text-align: center;">Buyer Info</a>
                                @endif
                                <a href="{{ route('sell-books.show', ['id' => $sBook->id]) }}" class="btn btn-sm btn-primary" style="flex: 1; text-align: center;">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div id="borrowed" class="tab-content">
        @if (empty($borrowedBooks))
            <div style="text-align: center; padding: 4rem 2rem; background: rgba(255,255,255,0.5); border-radius: var(--radius-xl);">
                <i class="fas fa-book-reader" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                <p>No borrowed books to show.</p>
            </div>
        @else
            <div id="desktop-view-wrapper-borrowed" class="hide-on-mobile">
                <x-book-card-grid
                    :books="$borrowedBooks"
                    :showOwner="true"
                    extraInfoKey="owner_name"
                    extraInfoLabel="Borrowed from"
                />
            </div>
            <div id="mobile-view-wrapper-borrowed" class="show-on-mobile">
                <x-book-card-list
                    :books="$borrowedBooks"
                    :showOwner="true"
                    extraInfoKey="owner_name"
                    extraInfoLabel="Borrowed from"
                />
            </div>
        @endif
    </div>

    <div id="lent" class="tab-content">
        @if (empty($lentBooks))
            <div style="text-align: center; padding: 4rem 2rem; background: rgba(255,255,255,0.5); border-radius: var(--radius-xl);">
                <i class="fas fa-hand-holding-heart" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                <p>No books lent yet.</p>
            </div>
        @else
            <div id="desktop-view-wrapper-lent" class="hide-on-mobile">
                <x-book-card-grid
                    :books="$lentBooks"
                    :showOwner="true"
                    extraInfoKey="borrower_name"
                    extraInfoLabel="Lent to"
                />
            </div>
            <div id="mobile-view-wrapper-lent" class="show-on-mobile">
                <x-book-card-list
                    :books="$lentBooks"
                    :showOwner="true"
                    extraInfoKey="borrower_name"
                    extraInfoLabel="Lent to"
                />
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function switchTab(evt, tabId) {
    const tabcontents = document.getElementsByClassName("tab-content");
    for (let i = 0; i < tabcontents.length; i++) {
        tabcontents[i].classList.remove("active");
    }
    const tablinks = document.getElementsByClassName("tab-btn");
    for (let i = 0; i < tablinks.length; i++) {
        tablinks[i].classList.remove("active");
    }
    document.getElementById(tabId).classList.add("active");
    evt.currentTarget.classList.add("active");
}

function copyProfileLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert("Profile link copied to clipboard!");
    }).catch(err => {
        console.error('Could not copy text: ', err);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const glassCard = document.querySelector('.glass-card');
    if (glassCard) {
        glassCard.classList.add('active');
    }
});
</script>
@endpush
