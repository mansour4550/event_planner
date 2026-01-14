@extends('layouts.app')

@section('title', 'Categories')

@push('styles')
<style>
    .page-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 3rem;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1f2937;
    }

    .btn-create-category {
        background: #6366f1;
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-create-category:hover {
        background: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .category-card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .category-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .category-count {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .category-actions {
        display: flex;
        gap: 0.75rem;
    }

    .btn-edit {
        padding: 0.625rem 1.5rem;
        background: #e5e7eb;
        color: #374151;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 0.9rem;
    }

    .btn-edit:hover {
        background: #d1d5db;
    }

    .btn-delete {
        padding: 0.625rem 1.5rem;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 0.9rem;
    }

    .btn-delete:hover {
        background: #dc2626;
    }

    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.2s ease;
    }

    .modal-overlay.active {
        display: flex;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .modal-content {
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        margin-bottom: 2rem;
    }

    .modal-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1f2937;
        text-align: center;
    }

    .form-group {
        margin-bottom: 2rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.95rem;
    }

    .form-input {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
        background: #f9fafb;
    }

    .form-input:focus {
        outline: none;
        border-color: #6366f1;
        background: white;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .modal-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .btn-cancel {
        padding: 0.875rem 2.5rem;
        background: white;
        color: #6366f1;
        border: 2px solid #6366f1;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1rem;
    }

    .btn-cancel:hover {
        background: #f3f4f6;
    }

    .btn-submit {
        padding: 0.875rem 2.5rem;
        background: #6366f1;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1rem;
    }

    .btn-submit:hover {
        background: #4f46e5;
        transform: translateY(-1px);
        box-shadow: 0 8px 16px rgba(99, 102, 241, 0.3);
    }

    .no-categories {
        text-align: center;
        padding: 4rem 2rem;
        color: #6b7280;
    }

    .no-categories h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #1f2937;
    }

    .alert {
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }
</style>
@endpush

@section('content')
<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">Categories</h1>
        <button class="btn-create-category" onclick="openModal('createModal')">
            Create Category
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($categories->count() > 0)
        <div class="categories-grid">
            @foreach($categories as $category)
                <div class="category-card">
                    <h3 class="category-name">{{ $category->name }}</h3>
                    <p class="category-count">{{ $category->events_count }} event{{ $category->events_count != 1 ? 's' : '' }}</p>
                    <div class="category-actions">
                        <button class="btn-edit" onclick="openEditModal({{ $category->id }}, '{{ $category->name }}')">
                            Edit
                        </button>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-categories">
            <h2>No categories yet</h2>
            <p>Create your first category to get started.</p>
        </div>
    @endif
</div>

<!-- Create Category Modal -->
<div id="createModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'createModal')">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2 class="modal-title">Create category</h2>
        </div>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Category name</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-input" 
                    placeholder="Enter category name"
                    required
                >
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('createModal')">
                    Cancel
                </button>
                <button type="submit" class="btn-submit">
                    Create
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'editModal')">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h2 class="modal-title">Edit category</h2>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Category name</label>
                <input 
                    type="text" 
                    name="name" 
                    id="editCategoryName"
                    class="form-input" 
                    placeholder="Enter category name"
                    required
                >
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('editModal')">
                    Cancel
                </button>
                <button type="submit" class="btn-submit">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function closeModalOnOverlay(event, modalId) {
        if (event.target.classList.contains('modal-overlay')) {
            closeModal(modalId);
        }
    }

    function openEditModal(categoryId, categoryName) {
        document.getElementById('editCategoryName').value = categoryName;
        document.getElementById('editForm').action = '/admin/categories/' + categoryId;
        openModal('editModal');
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal('createModal');
            closeModal('editModal');
        }
    });
</script>
@endpush
