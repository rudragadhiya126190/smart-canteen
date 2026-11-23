@extends('layouts.owner')

@section('page_title', 'Menu Categories')
@section('page_subtitle', 'Create, organize, and toggle food groups shown to students')

@section('topbar_actions')
    <button type="button"
            class="z-btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg"></i>
        <span class="d-none d-sm-inline">Add Category</span>
    </button>
@endsection

@push('styles')
<style>
    .z-icon-preset-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(94px, 1fr));
        gap: 8px;
    }

    .z-icon-preset-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 10px 6px;
        border-radius: 10px;
        border: 1.5px solid var(--z-border, #E2E5E9);
        background-color: var(--z-bg-surface, #FFFFFF);
        color: var(--z-text-secondary, #5A5A5A);
        font-size: 0.72rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .z-icon-preset-btn i {
        font-size: 1.2rem;
    }

    .z-icon-preset-btn:hover {
        border-color: var(--z-primary, #E23744);
        color: var(--z-primary, #E23744);
        background-color: var(--z-primary-tint, #FFF5F6);
    }

    .z-icon-preset-btn.active {
        border-color: var(--z-primary, #E23744);
        background-color: var(--z-primary-tint, #FFF5F6);
        color: var(--z-primary, #E23744);
        box-shadow: 0 0 0 2px rgba(226, 55, 68, 0.14);
    }

    .z-cat-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: var(--z-primary-tint, #FFF5F6);
        color: var(--z-primary, #E23744);
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .z-filter-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 8px;
        border: 1px solid var(--z-border, #E2E5E9);
        background-color: var(--z-bg-surface, #FFFFFF);
        color: var(--z-text-secondary, #5A5A5A);
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .z-filter-tab:hover {
        border-color: var(--z-primary, #E23744);
        color: var(--z-primary, #E23744);
    }

    .z-filter-tab.active {
        background-color: var(--z-primary-tint, #FFF5F6);
        border-color: var(--z-primary, #E23744);
        color: var(--z-primary, #E23744);
    }

    .z-toggle-btn {
        border: none;
        cursor: pointer;
        transition: transform 0.15s ease, opacity 0.15s ease;
    }

    .z-toggle-btn:hover {
        transform: translateY(-1px);
        opacity: 0.9;
    }
</style>
@endpush

@section('owner_content')
    <!-- Summary & Filter Toolbar -->
    <div class="z-table-wrap mb-4">
        <div class="p-3 p-md-4 bg-white">
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Status Filter Pills -->
                <div class="col-lg-auto d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('owner.categories.index', array_filter(['search' => $search])) }}"
                       class="z-filter-tab {{ $status === 'all' ? 'active' : '' }}">
                        <span>All</span>
                        <span class="badge rounded-pill bg-light text-dark border">{{ $counts['all'] }}</span>
                    </a>

                    <a href="{{ route('owner.categories.index', array_filter(['status' => 'active', 'search' => $search])) }}"
                       class="z-filter-tab {{ $status === 'active' ? 'active' : '' }}">
                        <span class="z-live-dot" style="width: 7px; height: 7px;"></span>
                        <span>Active</span>
                        <span class="badge rounded-pill bg-light text-dark border">{{ $counts['active'] }}</span>
                    </a>

                    <a href="{{ route('owner.categories.index', array_filter(['status' => 'inactive', 'search' => $search])) }}"
                       class="z-filter-tab {{ $status === 'inactive' ? 'active' : '' }}">
                        <span>Inactive</span>
                        <span class="badge rounded-pill bg-light text-dark border">{{ $counts['inactive'] }}</span>
                    </a>
                </div>

                <!-- Live Keyword Search Form -->
                <div class="col-lg-5">
                    <form action="{{ route('owner.categories.index') }}"
                          method="GET"
                          id="categorySearchForm"
                          class="d-flex align-items-center gap-2 m-0">
                        @if ($status !== 'all')
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif

                        <div class="z-input-group flex-grow-1">
                            <span class="z-input-icon"><i class="bi bi-search"></i></span>
                            <input type="text"
                                   name="search"
                                   id="categorySearchInput"
                                   value="{{ $search }}"
                                   class="z-input"
                                   placeholder="Search categories (e.g., Snacks, Beverages)...">
                        </div>

                        <button type="submit" class="z-btn-outline flex-shrink-0">
                            Search
                        </button>

                        @if ($search !== '' || $status !== 'all')
                            <a href="{{ route('owner.categories.index') }}"
                               class="z-btn-outline text-decoration-none flex-shrink-0"
                               title="Reset filters">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Table (.z-table-wrap + .z-table) -->
    <div class="z-table-wrap">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-4 py-3 border-bottom bg-white">
            <div>
                <h2 class="z-heading fs-6 mb-0">All Canteen Categories</h2>
                <span class="small z-text-muted">
                    Showing {{ $categories->count() }} {{ Str::plural('category', $categories->count()) }}
                    @if ($search !== '')
                        matching &ldquo;{{ $search }}&rdquo;
                    @endif
                </span>
            </div>

            <button type="button"
                    class="z-btn-primary d-sm-none"
                    data-bs-toggle="modal"
                    data-bs-target="#addCategoryModal">
                <i class="bi bi-plus-lg"></i> Add Category
            </button>
        </div>

        <div class="table-responsive">
            <table class="z-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Category</th>
                        <th>Icon Class</th>
                        <th>Food Items</th>
                        <th>Status (Click to Toggle)</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        @php
                            $iconClass = $category->icon ?: 'bi-cup-hot';
                        @endphp
                        <tr>
                            <td class="z-text-muted fw-semibold">{{ $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="z-cat-icon-box">
                                        <i class="bi {{ $iconClass }}"></i>
                                    </span>
                                    <div>
                                        <div class="fw-bold z-text-primary">{{ $category->name }}</div>
                                        <div class="small z-text-muted">
                                            Updated {{ $category->updated_at?->diffForHumans() ?? 'recently' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <code class="px-2 py-1 rounded small" style="background: var(--z-bg-band, #EAECEF); color: var(--z-charcoal, #1C1C1C);">
                                    {{ $iconClass }}
                                </code>
                            </td>

                            <td>
                                <span class="z-status-pill z-status-neutral">
                                    <i class="bi bi-egg-fried"></i>
                                    {{ $category->food_items_count }} {{ Str::plural('item', $category->food_items_count) }}
                                </span>
                            </td>

                            <td>
                                <form action="{{ route('owner.categories.toggle', $category) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="z-status-pill z-toggle-btn {{ $category->is_active ? 'z-status-green' : 'z-status-red' }}"
                                            title="Click to switch status">
                                        <i class="bi {{ $category->is_active ? 'bi-check-circle-fill' : 'bi-pause-circle-fill' }}"></i>
                                        <span>{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                                    </button>
                                </form>
                            </td>

                            <td class="text-end">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <button type="button"
                                            class="z-btn-outline py-1 px-2"
                                            onclick="openEditCategoryModal(this)"
                                            data-update-url="{{ route('owner.categories.update', $category) }}"
                                            data-name="{{ $category->name }}"
                                            data-icon="{{ $iconClass }}"
                                            data-active="{{ $category->is_active ? '1' : '0' }}"
                                            title="Edit category">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-none d-md-inline">Edit</span>
                                    </button>

                                    <form action="{{ route('owner.categories.destroy', $category) }}"
                                          method="POST"
                                          class="d-inline m-0"
                                          onsubmit="return confirm('Delete category &quot;{{ addslashes($category->name) }}&quot;?{{ $category->food_items_count > 0 ? ' Warning: This will also delete its ' . $category->food_items_count . ' linked food item(s)!' : '' }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="z-btn-outline py-1 px-2 z-text-brand"
                                                title="Delete category">
                                            <i class="bi bi-trash3"></i>
                                            <span class="d-none d-md-inline">Delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-tags fs-1 z-text-muted d-block mb-2"></i>
                                <div class="fw-bold z-text-primary mb-1">No categories found</div>
                                <p class="small z-text-secondary mb-3">
                                    @if ($search !== '' || $status !== 'all')
                                        No categories match your current search or filter criteria.
                                    @else
                                        Create your first menu category to begin organizing canteen dishes.
                                    @endif
                                </p>
                                @if ($search !== '' || $status !== 'all')
                                    <a href="{{ route('owner.categories.index') }}" class="z-btn-outline text-decoration-none">
                                        Clear Filters
                                    </a>
                                @else
                                    <button type="button"
                                            class="z-btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#addCategoryModal">
                                        <i class="bi bi-plus-lg"></i> Add First Category
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== ADD CATEGORY MODAL ==================== -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div>
                        <h5 class="modal-title z-heading fs-5 mb-0" id="addCategoryModalLabel">Add New Category</h5>
                        <span class="small z-text-muted">Group dishes cleanly on the student menu</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('owner.categories.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">

                    <div class="modal-body px-4 py-4">
                        <!-- Category Name -->
                        <div class="mb-3">
                            <label for="addCategoryName" class="form-label small fw-semibold z-text-primary">
                                Category Name <span class="z-text-brand">*</span>
                            </label>
                            <div class="z-input-group {{ $errors->has('name') && old('_form_mode') === 'create' ? 'is-invalid-group' : '' }}">
                                <span class="z-input-icon"><i class="bi bi-tag-fill"></i></span>
                                <input type="text"
                                       name="name"
                                       id="addCategoryName"
                                       class="z-input"
                                       value="{{ old('_form_mode') === 'create' ? old('name') : '' }}"
                                       placeholder="e.g., South Indian, Hot Snacks, Beverages"
                                       maxlength="100"
                                       required>
                            </div>
                        </div>

                        <!-- Clickable Bootstrap Icon Presets -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label for="addCategoryIcon" class="form-label small fw-semibold z-text-primary mb-0">
                                    Select Icon Preset
                                </label>
                                <span class="small z-text-muted">
                                    Preview:
                                    <span class="z-cat-icon-box ms-1" style="width: 28px; height: 28px; font-size: 0.9rem;">
                                        <i class="bi {{ old('_form_mode') === 'create' && old('icon') ? old('icon') : 'bi-cup-hot' }}" id="addIconPreview"></i>
                                    </span>
                                </span>
                            </div>

                            <div class="z-icon-preset-grid mb-2" data-icon-picker="add">
                                @foreach ($iconPresets as $presetClass => $presetLabel)
                                    @php
                                        $isAddSelected = (old('_form_mode') === 'create' ? old('icon', 'bi-cup-hot') : 'bi-cup-hot') === $presetClass;
                                    @endphp
                                    <button type="button"
                                            class="z-icon-preset-btn {{ $isAddSelected ? 'active' : '' }}"
                                            data-icon="{{ $presetClass }}"
                                            onclick="selectIconPreset('add', '{{ $presetClass }}')">
                                        <i class="bi {{ $presetClass }}"></i>
                                        <span>{{ $presetLabel }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="z-input-group">
                                <span class="z-input-icon"><i class="bi bi-stars"></i></span>
                                <input type="text"
                                       name="icon"
                                       id="addCategoryIcon"
                                       class="z-input"
                                       value="{{ old('_form_mode') === 'create' ? old('icon', 'bi-cup-hot') : 'bi-cup-hot' }}"
                                       placeholder="bi-cup-hot"
                                       maxlength="60"
                                       oninput="syncIconPreview('add', this.value)">
                            </div>
                        </div>

                        <!-- Active Status Switch -->
                        <div class="p-3 rounded-3 d-flex align-items-center justify-content-between"
                             style="background: var(--z-bg-canvas, #F2F3F5);">
                            <div>
                                <div class="fw-semibold small z-text-primary">Visible to Students</div>
                                <div class="small z-text-muted">Active categories appear immediately in the menu</div>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       name="is_active"
                                       id="addCategoryActive"
                                       value="1"
                                       {{ old('_form_mode') === 'create' ? (old('is_active', '1') ? 'checked' : '') : 'checked' }}>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top px-4 py-3 bg-white">
                        <button type="button" class="z-btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="z-btn-primary">
                            <i class="bi bi-check-lg"></i> Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== EDIT CATEGORY MODAL ==================== -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header border-bottom px-4 py-3 bg-white">
                    <div>
                        <h5 class="modal-title z-heading fs-5 mb-0" id="editCategoryModalLabel">Edit Category</h5>
                        <span class="small z-text-muted">Update category details, icon, or visibility</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="" method="POST" id="editCategoryForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form_mode" value="edit">

                    <div class="modal-body px-4 py-4">
                        <!-- Category Name -->
                        <div class="mb-3">
                            <label for="editCategoryName" class="form-label small fw-semibold z-text-primary">
                                Category Name <span class="z-text-brand">*</span>
                            </label>
                            <div class="z-input-group">
                                <span class="z-input-icon"><i class="bi bi-tag-fill"></i></span>
                                <input type="text"
                                       name="name"
                                       id="editCategoryName"
                                       class="z-input"
                                       maxlength="100"
                                       required>
                            </div>
                        </div>

                        <!-- Clickable Bootstrap Icon Presets -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label for="editCategoryIcon" class="form-label small fw-semibold z-text-primary mb-0">
                                    Select Icon Preset
                                </label>
                                <span class="small z-text-muted">
                                    Preview:
                                    <span class="z-cat-icon-box ms-1" style="width: 28px; height: 28px; font-size: 0.9rem;">
                                        <i class="bi bi-cup-hot" id="editIconPreview"></i>
                                    </span>
                                </span>
                            </div>

                            <div class="z-icon-preset-grid mb-2" data-icon-picker="edit">
                                @foreach ($iconPresets as $presetClass => $presetLabel)
                                    <button type="button"
                                            class="z-icon-preset-btn"
                                            data-icon="{{ $presetClass }}"
                                            onclick="selectIconPreset('edit', '{{ $presetClass }}')">
                                        <i class="bi {{ $presetClass }}"></i>
                                        <span>{{ $presetLabel }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="z-input-group">
                                <span class="z-input-icon"><i class="bi bi-stars"></i></span>
                                <input type="text"
                                       name="icon"
                                       id="editCategoryIcon"
                                       class="z-input"
                                       placeholder="bi-cup-hot"
                                       maxlength="60"
                                       oninput="syncIconPreview('edit', this.value)">
                            </div>
                        </div>

                        <!-- Active Status Switch -->
                        <div class="p-3 rounded-3 d-flex align-items-center justify-content-between"
                             style="background: var(--z-bg-canvas, #F2F3F5);">
                            <div>
                                <div class="fw-semibold small z-text-primary">Visible to Students</div>
                                <div class="small z-text-muted">Toggle off to hide this category temporarily</div>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       name="is_active"
                                       id="editCategoryActive"
                                       value="1">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top px-4 py-3 bg-white">
                        <button type="button" class="z-btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="z-btn-primary">
                            <i class="bi bi-check-lg"></i> Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function selectIconPreset(mode, iconClass) {
        const input = document.getElementById(mode === 'add' ? 'addCategoryIcon' : 'editCategoryIcon');
        if (input) {
            input.value = iconClass;
        }
        syncIconPreview(mode, iconClass);
    }

    function syncIconPreview(mode, rawValue) {
        const cleaned = (rawValue || '').trim().replace(/^bi\s+/i, '') || 'bi-cup-hot';
        const preview = document.getElementById(mode === 'add' ? 'addIconPreview' : 'editIconPreview');
        if (preview) {
            preview.className = 'bi ' + cleaned;
        }

        const picker = document.querySelector(`[data-icon-picker="${mode}"]`);
        if (picker) {
            picker.querySelectorAll('.z-icon-preset-btn').forEach((btn) => {
                btn.classList.toggle('active', btn.dataset.icon === cleaned);
            });
        }
    }

    function openEditCategoryModal(button) {
        const form = document.getElementById('editCategoryForm');
        const nameInput = document.getElementById('editCategoryName');
        const iconInput = document.getElementById('editCategoryIcon');
        const activeToggle = document.getElementById('editCategoryActive');

        form.action = button.dataset.updateUrl;
        nameInput.value = button.dataset.name || '';
        iconInput.value = button.dataset.icon || 'bi-cup-hot';
        activeToggle.checked = button.dataset.active === '1';

        syncIconPreview('edit', iconInput.value);

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editCategoryModal'));
        modal.show();
    }

    // Debounced live keyword search
    (function () {
        const searchInput = document.getElementById('categorySearchInput');
        const searchForm = document.getElementById('categorySearchForm');
        let debounceTimer = null;

        if (searchInput && searchForm) {
            searchInput.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    searchForm.submit();
                }, 450);
            });
        }
    })();

    // Re-open Add Category Modal automatically if creation validation failed
    @if ($errors->any() && old('_form_mode') === 'create')
        document.addEventListener('DOMContentLoaded', () => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('addCategoryModal')).show();
        });
    @endif
</script>
@endpush