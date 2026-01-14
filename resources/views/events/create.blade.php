@extends('layouts.app')

@section('title', 'Create Event')

@push('styles')
<style>
    .form-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .form-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .form-header h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .form-header p {
        color: #6b7280;
        font-size: 1rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.95rem;
    }

    .form-label .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .form-input, .form-textarea, .form-select {
        width: 100%;
        padding: 0.875rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
        font-family: inherit;
    }

    .form-input:focus, .form-textarea:focus, .form-select:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .form-textarea {
        min-height: 150px;
        resize: vertical;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .form-error {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #e5e7eb;
    }

    .btn-cancel {
        padding: 0.875rem 2rem;
        background: #f3f4f6;
        color: #374151;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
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
    }

    .btn-submit:hover {
        background: #4f46e5;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    }

    .form-hint {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    .image-preview {
        margin-top: 0.5rem;
        max-width: 200px;
        border-radius: 8px;
        display: none;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-container {
            padding: 1.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <div class="form-header">
        <h1>Create Event</h1>
        <p>Fill in the details to create a new event</p>
    </div>

    <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Event Title -->
        <div class="form-group">
            <label class="form-label">
                Event Title <span class="required">*</span>
            </label>
            <input 
                type="text" 
                name="title" 
                class="form-input" 
                value="{{ old('title') }}" 
                placeholder="Enter event title"
                required
            >
            @error('title')
                <div class="form-error">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <!-- Category -->
        <div class="form-group">
            <label class="form-label">
                Category <span class="required">*</span>
            </label>
            <select name="category_id" class="form-select" required>
                <option value="">Select a category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="form-error">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <!-- Date and Time -->
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">
                    Start Date & Time <span class="required">*</span>
                </label>
                <input 
                    type="datetime-local" 
                    name="start_date" 
                    class="form-input" 
                    value="{{ old('start_date') }}" 
                    required
                >
                @error('start_date')
                    <div class="form-error">⚠️ {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    End Date & Time <span class="required">*</span>
                </label>
                <input 
                    type="datetime-local" 
                    name="end_date" 
                    class="form-input" 
                    value="{{ old('end_date') }}" 
                    required
                >
                @error('end_date')
                    <div class="form-error">⚠️ {{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Place -->
        <div class="form-group">
            <label class="form-label">
                Place <span class="required">*</span>
            </label>
            <input 
                type="text" 
                name="place" 
                class="form-input" 
                value="{{ old('place') }}" 
                placeholder="Enter event location"
                required
            >
            @error('place')
                <div class="form-error">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <!-- Price and Capacity -->
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">
                    Price <span class="required">*</span>
                </label>
                <input 
                    type="number" 
                    step="0.01" 
                    name="price" 
                    class="form-input" 
                    value="{{ old('price', '0.00') }}" 
                    placeholder="0.00"
                    required
                >
                <div class="form-hint">Enter 0 for free events</div>
                @error('price')
                    <div class="form-error">⚠️ {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    Capacity <span class="required">*</span>
                </label>
                <input 
                    type="number" 
                    name="capacity" 
                    class="form-input" 
                    value="{{ old('capacity') }}" 
                    placeholder="Maximum number of attendees"
                    min="1"
                    required
                >
                @error('capacity')
                    <div class="form-error">⚠️ {{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Event Image -->
        <div class="form-group">
            <label class="form-label">
                Event Image
            </label>
            <input 
                type="file" 
                name="image" 
                class="form-input" 
                accept="image/jpeg,image/png,image/jpg,image/gif"
                onchange="previewImage(event)"
            >
            <div class="form-hint">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</div>
            <img id="imagePreview" class="image-preview" alt="Image preview">
            @error('image')
                <div class="form-error">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <!-- Event Description -->
        <div class="form-group">
            <label class="form-label">
                Event Description <span class="required">*</span>
            </label>
            <textarea 
                name="description" 
                class="form-textarea" 
                placeholder="Describe your event in detail..."
                required
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="form-error">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="{{ route('events.index') }}" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn-submit">Create Event</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const preview = document.getElementById('imagePreview');
        const file = event.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
