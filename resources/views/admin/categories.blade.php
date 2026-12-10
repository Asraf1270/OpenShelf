@extends('admin.layouts.app')

@section('title', 'Categories - OpenShelf Admin')
@section('page_title', 'Category Management')

@push('styles')
<style>
    .categories-page { max-width: 1050px; margin: 0 auto; }
    .page-actions {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.75rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .page-actions h1 { margin: 0 0 0.35rem; font-weight: 850; letter-spacing: -0.8px; }
    .page-actions p { margin: 0; color: var(--text-muted); font-size: 0.95rem; }

    .cat-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    .cat-stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.25rem;
        text-align: center;
    }
    .cat-stat-value { font-size: 2rem; font-weight: 850; line-height: 1.1; }
    .cat-stat-label {
        margin-top: 0.35rem;
        color: var(--text-muted);
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .add-card {
        background: var(--surface);
        padding: 1.5rem 1.75rem;
        border-radius: 18px;
        margin-bottom: 1.75rem;
        border: 1px solid var(--border);
    }
    .add-card h3 { margin: 0 0 0.35rem; font-size: 1.1rem; }
    .add-card-sub { margin: 0 0 1.15rem; color: var(--text-muted); font-size: 0.875rem; }
    .add-form-grid {
        display: grid;
        grid-template-columns: 1fr 140px auto auto;
        gap: 0.85rem;
        align-items: center;
    }
    .checkbox-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        border: 1px solid var(--border);
        background: var(--bg-body);
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        user-select: none;
    }

    .toolbar-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
    }
    .cat-search-box { position: relative; flex: 1; min-width: 220px; max-width: 360px; }
    .cat-search-box i { position: absolute; left: 0.95rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
    .cat-search-box input { padding-left: 2.4rem; }
    .filter-tabs { display: flex; gap: 0.5rem; flex-wrap: wrap; }
    .filter-tab {
        padding: 0.55rem 1rem;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--bg-body);
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
    }
    .filter-tab.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    .table-card {
        background: var(--surface);
        border-radius: 18px;
        overflow-x: auto;
        border: 1px solid var(--border);
    }
    .cat-table { width: 100%; border-collapse: collapse; min-width: 720px; }
    .cat-table th, .cat-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        text-align: left;
        vertical-align: middle;
    }
    .cat-table th {
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-muted);
    }
    .cat-table tbody tr:last-child td { border-bottom: none; }
    .cat-table tbody tr:hover { background: rgba(76, 159, 138, 0.04); }

    .order-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 28px;
        padding: 0 0.5rem;
        border-radius: 8px;
        background: var(--bg-body);
        border: 1px solid var(--border);
        font-weight: 700;
        font-size: 0.82rem;
        color: var(--text-muted);
    }
    .cat-title { font-weight: 750; font-size: 1rem; }
    .cat-slug { font-size: 0.78rem; color: var(--text-muted); margin-top: 0.15rem; }
    .count-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.7rem;
        border-radius: 999px;
        background: var(--bg-body);
        border: 1px solid var(--border);
        font-size: 0.82rem;
        font-weight: 600;
    }
    .status-active { background: rgba(16, 185, 129, 0.14); color: #10b981; }
    .status-inactive { background: rgba(100, 116, 139, 0.16); color: #64748b; }

    .actions { display: flex; gap: 0.5rem; }
    .btn-icon {
        width: 36px; height: 36px; border-radius: 10px;
        background: var(--bg-body); border: 1px solid var(--border);
        cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
        color: var(--text-muted); transition: var(--transition);
    }
    .btn-icon:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
    .btn-icon.toggle:hover { background: #f59e0b; border-color: #f59e0b; color: #fff; }
    .btn-icon.delete:hover { background: #ef4444; border-color: #ef4444; color: #fff; }

    .form-field { margin-bottom: 1rem; }
    .form-field label { display: block; font-weight: 600; font-size: 0.88rem; margin-bottom: 0.45rem; }
    .helper-note { font-size: 0.82rem; color: var(--text-muted); margin-top: 0.35rem; }

    @media (max-width: 768px) {
        .add-form-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="categories-page">
    <div class="page-actions">
        <div>
            <h1>Category Control</h1>
            <p>Manage all categories used across Add Book, Edit Book, Borrow Catalog, and Sell Marketplace.</p>
        </div>
        <form method="POST" action="{{ route('admin.categories.index') }}">
            @csrf
            <input type="hidden" name="action" value="collect">
            <button type="submit" class="btn-admin btn-outline" title="Import any categories found on existing books/listings and refresh book counts">
                <i class="fas fa-sync-alt"></i> Sync from Books
            </button>
        </form>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="cat-stats-grid">
        <div class="cat-stat-card">
            <div class="cat-stat-value" style="color: var(--primary);">{{ $totalCategories }}</div>
            <div class="cat-stat-label">Total Categories</div>
        </div>
        <div class="cat-stat-card">
            <div class="cat-stat-value" style="color: #10b981;">{{ $activeCategories }}</div>
            <div class="cat-stat-label">Active in Forms</div>
        </div>
        <div class="cat-stat-card">
            <div class="cat-stat-value" style="color: #64748b;">{{ $inactiveCategories }}</div>
            <div class="cat-stat-label">Hidden / Inactive</div>
        </div>
        <div class="cat-stat-card">
            <div class="cat-stat-value" style="color: var(--secondary);">{{ $totalItems }}</div>
            <div class="cat-stat-label">Categorized Items</div>
        </div>
    </div>

    <div class="add-card">
        <h3>Add New Category</h3>
        <p class="add-card-sub">New active categories appear immediately in Add Book, Edit Book, Sell Book, and Filter menus.</p>
        <form method="POST" action="{{ route('admin.categories.index') }}" class="add-form-grid">
            @csrf
            <input type="hidden" name="action" value="add">
            <input type="text" name="name" class="form-control-admin" placeholder="Category name (e.g. Literature, Engineering)" value="{{ old('name') }}" maxlength="100" required>
            <input type="number" name="sort_order" class="form-control-admin" placeholder="Order" value="{{ old('sort_order') }}" min="0" max="9999" title="Display order (smaller appears first)">
            <label class="checkbox-pill">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Active</span>
            </label>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="fas fa-plus"></i> Add Category
            </button>
        </form>
    </div>

    <div class="toolbar-card">
        <div class="cat-search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="categorySearch" class="form-control-admin" placeholder="Filter categories by name...">
        </div>
        <div class="filter-tabs">
            <button type="button" class="filter-tab active" data-status="all">All ({{ $totalCategories }})</button>
            <button type="button" class="filter-tab" data-status="active">Active ({{ $activeCategories }})</button>
            <button type="button" class="filter-tab" data-status="inactive">Inactive ({{ $inactiveCategories }})</button>
        </div>
    </div>

    <div class="table-card">
        <table class="cat-table" id="categoriesTable">
            <thead>
                <tr>
                    <th style="width: 75px;">Order</th>
                    <th>Category</th>
                    <th>Borrow Books</th>
                    <th>Sell Listings</th>
                    <th>Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr data-name="{{ mb_strtolower($category->name) }}" data-status="{{ $category->is_active ? 'active' : 'inactive' }}">
                        <td><span class="order-badge">{{ $category->sort_order ?? 0 }}</span></td>
                        <td>
                            <div class="cat-title">{{ $category->name }}</div>
                            @if (! empty($category->slug))
                                <div class="cat-slug">/{{ $category->slug }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="count-pill"><i class="fas fa-book"></i> {{ $category->books_count }}</span>
                        </td>
                        <td>
                            <span class="count-pill"><i class="fas fa-tag"></i> {{ $category->sell_books_count }}</span>
                        </td>
                        <td>
                            <span class="status-badge {{ $category->is_active ? 'status-active' : 'status-inactive' }}">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <button
                                    class="btn-icon"
                                    type="button"
                                    title="Edit Category"
                                    onclick="openEditModal({{ $category->id }}, @js($category->name), {{ (int) ($category->sort_order ?? 0) }}, {{ $category->is_active ? 'true' : 'false' }})">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form method="POST" action="{{ route('admin.categories.index') }}" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id" value="{{ $category->id }}">
                                    <button
                                        type="submit"
                                        class="btn-icon toggle"
                                        title="{{ $category->is_active ? 'Deactivate Category' : 'Activate Category' }}">
                                        <i class="fas {{ $category->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    </button>
                                </form>

                                <button
                                    class="btn-icon delete"
                                    type="button"
                                    title="Delete Category"
                                    onclick="openDeleteModal({{ $category->id }}, @js($category->name), {{ (int) $category->books_count }}, {{ (int) $category->sell_books_count }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:3rem;text-align:center;color:var(--text-muted);">
                            No categories found. Add one above or click "Sync from Books".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 style="margin:0;">Edit Category</h3>
        </div>
        <form method="POST" action="{{ route('admin.categories.index') }}">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">

                <div class="form-field">
                    <label for="editName">Category Name</label>
                    <input type="text" name="name" id="editName" class="form-control-admin" maxlength="100" required>
                    <div class="helper-note">Renaming automatically updates all existing borrow books and sell listings in this category.</div>
                </div>

                <div class="form-field">
                    <label for="editSortOrder">Display Order</label>
                    <input type="number" name="sort_order" id="editSortOrder" class="form-control-admin" min="0" max="9999" required>
                </div>

                <label class="checkbox-pill">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="editIsActive" value="1">
                    <span>Active (visible in Add/Edit forms &amp; filters)</span>
                </label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin btn-outline" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn-admin btn-admin-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Category Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 style="margin:0; color:#ef4444;">Delete Category</h3>
        </div>
        <form method="POST" action="{{ route('admin.categories.index') }}">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" id="deleteId">

                <p id="deleteSummary" style="margin-top:0;"></p>

                <div id="reassignSection" class="form-field" style="display:none;">
                    <label for="reassignToSelect">Reassign existing items to:</label>
                    <select name="reassign_to" id="reassignToSelect" class="form-control-admin">
                        <option value="">-- Select replacement category --</option>
                    </select>
                    <div class="helper-note" id="reassignNote"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin btn-outline" onclick="closeModal('deleteModal')">Cancel</button>
                <button type="submit" class="btn-admin" style="background:#ef4444;color:#fff;">Delete Category</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const allCategories = @json($categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values());

    function openEditModal(id, name, sortOrder, isActive) {
        document.getElementById('editId').value = id;
        document.getElementById('editName').value = name;
        document.getElementById('editSortOrder').value = sortOrder;
        document.getElementById('editIsActive').checked = Boolean(isActive);
        document.getElementById('editModal').classList.add('active');
    }

    function openDeleteModal(id, name, booksCount, sellCount) {
        document.getElementById('deleteId').value = id;

        const summary = document.getElementById('deleteSummary');
        const reassignSection = document.getElementById('reassignSection');
        const reassignSelect = document.getElementById('reassignToSelect');
        const reassignNote = document.getElementById('reassignNote');
        const total = booksCount + sellCount;

        reassignSelect.innerHTML = '';

        if (total > 0) {
            summary.textContent = `"${name}" is currently assigned to ${booksCount} borrow book(s) and ${sellCount} sell listing(s). Choose what should happen to those items before deleting.`;
            reassignSection.style.display = 'block';
            reassignSelect.required = true;

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = '-- Select replacement category --';
            reassignSelect.appendChild(placeholder);

            allCategories.forEach((cat) => {
                if (cat.id === id) return;
                const opt = document.createElement('option');
                opt.value = cat.name;
                opt.textContent = cat.name;
                reassignSelect.appendChild(opt);
            });

            if (sellCount === 0) {
                const uncat = document.createElement('option');
                uncat.value = '__uncategorized__';
                uncat.textContent = 'Leave Uncategorized (clear category)';
                reassignSelect.appendChild(uncat);
                reassignNote.textContent = 'All borrow books in this category will be moved to your selected option.';
            } else {
                reassignNote.textContent = 'Sell listings require a category, so please select another category to move them into.';
            }
        } else {
            summary.textContent = `Are you sure you want to delete "${name}"? No books or sell listings currently use this category.`;
            reassignSection.style.display = 'none';
            reassignSelect.required = false;
        }

        document.getElementById('deleteModal').classList.add('active');
    }

    // Client-side search and status filter
    const searchInput = document.getElementById('categorySearch');
    const filterTabs = document.querySelectorAll('.filter-tab');
    let currentStatusFilter = 'all';

    function filterRows() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        document.querySelectorAll('#categoriesTable tbody tr[data-name]').forEach((row) => {
            const nameMatch = row.dataset.name.includes(q);
            const statusMatch = currentStatusFilter === 'all' || row.dataset.status === currentStatusFilter;
            row.style.display = (nameMatch && statusMatch) ? '' : 'none';
        });
    }

    searchInput?.addEventListener('input', filterRows);
    filterTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            filterTabs.forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            currentStatusFilter = tab.dataset.status;
            filterRows();
        });
    });

    // Close modals when clicking backdrop
    document.querySelectorAll('.modal').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    });
</script>
@endpush
