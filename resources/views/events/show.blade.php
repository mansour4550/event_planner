@extends('layouts.app')

@section('title', $event->title)

@push('styles')
<style>
    .event-detail-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .event-detail-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .event-hero-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    .event-detail-content {
        padding: 2.5rem;
    }

    .event-detail-header {
        margin-bottom: 2rem;
    }

    .event-title {
        font-size: 2rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 1.5rem;
        line-height: 1.3;
    }

    .event-meta-grid {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 1rem;
        margin-bottom: 2rem;
        background: #f9fafb;
        padding: 1.5rem;
        border-radius: 12px;
    }

    .event-meta-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #374151;
        font-size: 1rem;
    }

    .event-meta-icon {
        font-size: 1.25rem;
    }

    .event-meta-text {
        font-weight: 500;
    }

    .event-description-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
    }

    .event-description {
        color: #4b5563;
        line-height: 1.7;
        font-size: 1rem;
    }

    .event-info-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        background: #f9fafb;
        border-radius: 12px;
        margin-bottom: 2rem;
    }

    .event-price-info {
        display: flex;
        flex-direction: column;
    }

    .price-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .price-value {
        font-size: 2rem;
        font-weight: 800;
        color: #6366f1;
    }

    .price-free {
        color: #10b981;
    }

    .event-capacity-info {
        text-align: right;
    }

    .capacity-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .capacity-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
    }

    .event-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-register {
        flex: 1;
        padding: 1rem 2rem;
        background: #6366f1;
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-register:hover {
        background: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(99, 102, 241, 0.3);
    }

    .btn-unregister {
        flex: 1;
        padding: 1rem 2rem;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-unregister:hover {
        background: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(239, 68, 68, 0.3);
    }

    .btn-back {
        padding: 1rem 2rem;
        background: #e5e7eb;
        color: #374151;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-back:hover {
        background: #d1d5db;
    }

    .event-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: #10b981;
        color: white;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }

    .event-full-badge {
        background: #ef4444;
    }

    .registered-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: #d1fae5;
        color: #065f46;
        border-radius: 12px;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .category-badge {
        display: inline-block;
        padding: 0.375rem 0.875rem;
        background: #e0e7ff;
        color: #6366f1;
        border-radius: 12px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .event-hero-image {
            height: 250px;
        }

        .event-detail-content {
            padding: 1.5rem;
        }

        .event-title {
            font-size: 1.5rem;
        }

        .event-info-bar {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .event-capacity-info {
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="event-detail-container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('events.index') }}" class="btn-back">← Back to Events</a>
    </div>

    <div class="event-detail-card">
        <!-- Event Image -->
        @if($event->image)
            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="event-hero-image">
        @else
            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200" alt="{{ $event->title }}" class="event-hero-image">
        @endif

        <div class="event-detail-content">
            <!-- Category Badge -->
            <span class="category-badge">{{ $event->category->name }}</span>

            <!-- Registration Status -->
            @if($isRegistered)
                <div class="registered-badge">
                    ✅ You're registered for this event
                </div>
            @endif

            @if($event->isFull())
                <span class="event-badge event-full-badge">FULL</span>
            @elseif($event->is_free)
                <span class="event-badge">FREE EVENT</span>
            @endif

            <!-- Event Header -->
            <div class="event-detail-header">
                <h1 class="event-title">{{ $event->title }}</h1>

                <!-- Event Meta Information -->
                <div class="event-meta-grid">
                    <div class="event-meta-item">
                        <span class="event-meta-icon">📅</span>
                        <span class="event-meta-text">{{ $event->start_date->format('D, M d, Y, h:i A') }}</span>
                    </div>
                    
                    <div class="event-meta-item">
                        <span class="event-meta-icon">📍</span>
                        <span class="event-meta-text">{{ $event->place }}</span>
                    </div>

                    <div class="event-meta-item">
                        <span class="event-meta-icon">👤</span>
                        <span class="event-meta-text">Organized by {{ $event->creator->name }}</span>
                    </div>

                    <div class="event-meta-item">
                        <span class="event-meta-icon">⏰</span>
                        <span class="event-meta-text">Ends: {{ $event->end_date->format('D, M d, Y, h:i A') }}</span>
                    </div>
                </div>
            </div>

            <!-- Event Description -->
            <div class="event-description-section">
                <h2 class="section-title">About This Event</h2>
                <p class="event-description">{{ $event->description }}</p>
            </div>

            <!-- Price and Capacity -->
            <div class="event-info-bar">
                <div class="event-price-info">
                    <span class="price-label">Price</span>
                    @if($event->is_free)
                        <span class="price-value price-free">FREE</span>
                    @else
                        <span class="price-value">${{ number_format($event->price, 2) }}</span>
                    @endif
                </div>

                <div class="event-capacity-info">
                    <span class="capacity-label">Available Spots</span>
                    <span class="capacity-value">{{ $remainingSpots }} / {{ $event->capacity }}</span>
                </div>
            </div>

            <!-- Actions -->
            @auth
                <div class="event-actions">
                    @if($isRegistered)
                        <form action="{{ route('events.unregister', $event) }}" method="POST" style="flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-unregister">Unregister</button>
                        </form>
                    @else
                        @if(!$event->isFull())
                            <form action="{{ route('events.register', $event) }}" method="POST" style="flex: 1;">
                                @csrf
                                <button type="submit" class="btn-register">Register Now</button>
                            </form>
                        @else
                            <button class="btn-register" disabled style="opacity: 0.5; cursor: not-allowed;">Event Full</button>
                        @endif
                    @endif
                </div>
            @else
                <div class="event-actions">
                    <a href="{{ route('login') }}" class="btn-register" style="text-align: center; text-decoration: none;">
                        Login to Register
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
