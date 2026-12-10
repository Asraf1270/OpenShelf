@php
    $isEdit = isset($sellBook);
    $currentTitle = old('title', $sellBook->title ?? '');
    $currentAuthor = old('author', $sellBook->author ?? '');
    $currentCategory = old('category', $sellBook->category ?? '');
    $currentCondition = old('condition', $sellBook->condition ?? '');
    $currentPrice = old('price', $sellBook->price ?? '');
    $currentDiscountType = old('discount_type', $sellBook->discount_type ?? 'none');
    $currentDiscountValue = old('discount_value', $sellBook->discount_value ?? '');
    $currentDescription = old('description', $sellBook->description ?? '');
    $currentPages = old('pages', $sellBook->pages ?? '');
    $currentIsbn = old('isbn', $sellBook->isbn ?? '');
    $currentPublisher = old('publisher', $sellBook->publisher ?? '');
    $currentPubYear = old('publication_year', $sellBook->publication_year ?? '');
    $currentBoughtAt = old('bought_at', $sellBook->bought_at ?? '');
    $currentEdition = old('edition', $sellBook->edition ?? '');
    $currentLanguage = old('language', $sellBook->language ?? 'Bangla');

    $hasExtraInfo = ! empty($currentPages)
        || ! empty($currentIsbn)
        || ! empty($currentPublisher)
        || ! empty($currentPubYear)
        || ! empty($currentBoughtAt)
        || ! empty($currentEdition)
        || ($isEdit && ! empty($sellBook->language));
@endphp

@error('general')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<div class="text-center mb-4">
    <label for="cover_image" style="cursor: pointer;">
        @if ($isEdit && $sellBook->cover_image)
            <div id="coverPreview" class="cover-preview">
                <img src="{{ $sellBook->cover_url }}" alt="{{ $sellBook->title }}" style="width:100%;height:100%;object-fit:cover;">
            </div>
        @else
            <div id="coverPreview" class="cover-placeholder">
                <i class="fas fa-cloud-upload-alt fa-2x"></i>
                <span>Click to upload cover {{ $isEdit ? '(optional)' : '*' }}</span>
            </div>
        @endif
    </label>
    <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/gif,image/webp" style="display: none;" onchange="previewCover(this)">
    <div class="small text-muted">Max size: 10MB. Supported: JPG, PNG, GIF, WebP</div>
    @error('cover_image')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label class="form-label">Book Name *</label>
    <input type="text" name="title" class="form-input" value="{{ $currentTitle }}" maxlength="200" placeholder="Enter book title" required>
    @error('title')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label class="form-label">Author Name *</label>
    <input type="text" name="author" class="form-input" value="{{ $currentAuthor }}" maxlength="100" placeholder="Enter author name" required>
    @error('author')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label class="form-label">Category *</label>
        <select name="category" class="form-select" required>
            <option value="">Select category</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($currentCategory === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label class="form-label">Condition *</label>
        <select name="condition" class="form-select" required>
            <option value="">Select condition</option>
            @foreach ($conditions as $key => $desc)
                <option value="{{ $key }}" @selected($currentCondition === $key) title="{{ $desc }}">{{ $key }} — {{ $desc }}</option>
            @endforeach
        </select>
        @error('condition')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="sell-pricing-card">
    <div class="sell-pricing-header">
        <div>
            <h3><i class="fas fa-tag" style="color: var(--secondary, #4C9F8A);"></i> Pricing &amp; Discount</h3>
            <p class="text-muted" style="margin: 0; font-size: 0.85rem;">Set a reasonable price. Discount is optional and can be added or edited later.</p>
        </div>
        <div class="price-preview-pill" id="pricePreviewPill">
            Final Price: <strong id="finalPricePreview">৳0</strong>
        </div>
    </div>

    <div class="form-row" style="margin-top: 1rem;">
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Selling Price (৳ BDT) *</label>
            <input type="number" name="price" id="sellPriceInput" class="form-input" value="{{ $currentPrice }}" min="1" max="100000" step="1" placeholder="e.g. 250" oninput="updateFinalPrice()" required>
            @error('price')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Discount Type <span class="text-muted">(Optional)</span></label>
            <select name="discount_type" id="discountTypeSelect" class="form-select" onchange="toggleDiscountInput(); updateFinalPrice();">
                <option value="none" @selected($currentDiscountType === 'none' || empty($currentDiscountType))>No Discount (add later)</option>
                <option value="percent" @selected($currentDiscountType === 'percent')>Percentage (% OFF)</option>
                <option value="flat" @selected($currentDiscountType === 'flat')>Flat Amount (৳ OFF)</option>
            </select>
            @error('discount_type')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group" id="discountValueWrapper" style="margin-top: 1rem; margin-bottom: 0; {{ ($currentDiscountType === 'percent' || $currentDiscountType === 'flat') ? '' : 'display:none;' }}">
        <label class="form-label" id="discountValueLabel">Discount Value</label>
        <input type="number" name="discount_value" id="discountValueInput" class="form-input" value="{{ $currentDiscountValue }}" min="0" step="0.01" placeholder="e.g. 20" oninput="updateFinalPrice()">
        @error('discount_value')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group" style="margin-top: 1.5rem;">
    <label class="form-label">Description <span class="text-muted">(Optional)</span></label>
    <div class="editor-shell">
        <div class="editor-toolbar">
            <button type="button" class="tool-btn compact" onclick="wrapSelection('**', '**')" title="Bold"><i class="fas fa-bold"></i></button>
            <button type="button" class="tool-btn compact" onclick="wrapSelection('*', '*')" title="Italic"><i class="fas fa-italic"></i></button>
            <button type="button" class="tool-btn compact" onclick="formatHeading(1)" title="Heading 1">H1</button>
            <button type="button" class="tool-btn compact" onclick="formatHeading(2)" title="Heading 2">H2</button>
            <button type="button" class="tool-btn compact" onclick="wrapSelection('> ', '')" title="Quote"><i class="fas fa-quote-right"></i></button>
            <button type="button" class="tool-btn compact" onclick="togglePreview()" title="Preview"><i class="fas fa-eye"></i> Preview</button>
            <button type="button" class="tool-btn compact" onclick="clearDescription()" title="Clear"><i class="fas fa-trash"></i> Clear</button>
        </div>
        <textarea name="description" id="bookDescription" class="form-textarea" rows="5" maxlength="5000" placeholder="Describe the book condition, highlights, markings, or why you recommend it..." oninput="updateCharCount(this)">{{ $currentDescription }}</textarea>
        <div class="char-counter" id="charCount">0/5000 characters</div>
        <div class="editor-preview" id="descriptionPreview"></div>
    </div>
    @error('description')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-center mt-4 mb-4">
    <button type="button" class="toggle-more-btn {{ $hasExtraInfo ? '' : 'collapsed' }}" id="toggleMoreBtn" onclick="toggleMoreInfo(event)">
        <i class="fas fa-chevron-down"></i>
        <span>Add More Details (Optional)</span>
    </button>
</div>

<div id="moreInfoSection" class="more-info-section {{ $hasExtraInfo ? '' : 'hidden' }}">
    <h3 style="font-size: var(--font-size-lg); margin-bottom: var(--space-4);">
        <i class="fas fa-info-circle" style="color: var(--secondary, #4C9F8A); margin-right: var(--space-2);"></i>
        Other Book Information
    </h3>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label">Page No.</label>
            <input type="number" name="pages" class="form-input" value="{{ $currentPages }}" min="1" max="50000" placeholder="e.g. 320">
            @error('pages')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">ISBN</label>
            <input type="text" name="isbn" class="form-input" value="{{ $currentIsbn }}" maxlength="30" placeholder="e.g. 978-984-...">
            @error('isbn')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label">Publisher</label>
            <input type="text" name="publisher" class="form-input" value="{{ $currentPublisher }}" maxlength="255" placeholder="e.g. Prothoma, O'Reilly">
            @error('publisher')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Publication Year</label>
            <input type="text" name="publication_year" class="form-input" value="{{ $currentPubYear }}" maxlength="10" placeholder="e.g. 2023">
            @error('publication_year')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label">When Did You Buy This Book?</label>
            <input type="text" name="bought_at" class="form-input" value="{{ $currentBoughtAt }}" maxlength="100" placeholder="e.g. Jan 2025 or 6 months ago">
            @error('bought_at')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Edition</label>
            <input type="text" name="edition" class="form-input" value="{{ $currentEdition }}" maxlength="100" placeholder="e.g. 3rd Edition">
            @error('edition')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Language</label>
        <input type="text" name="language" class="form-input" value="{{ $currentLanguage }}" maxlength="50" placeholder="e.g. Bangla, English">
        @error('language')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>
