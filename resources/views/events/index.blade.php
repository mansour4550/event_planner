@extends('layouts.app')

@section('title', 'Events - Event Planner')

@push('styles')
<style>
    /* Remove the container padding for hero to be full width */
    .main-content {
        padding: 0 !important;
    }

    /* Hero Section with Background Image */
    .hero-section {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                    url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1600') center/cover;
        height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-bottom: 0;
        position: relative;
    }

    .hero-content h1 {
        font-size: 4rem;
        font-weight: 900;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        line-height: 1.1;
        text-shadow: 2px 4px 8px rgba(0,0,0,0.3);
    }

    .hero-content p {
        font-size: 1.5rem;
        font-weight: 400;
        opacity: 0.95;
        text-shadow: 1px 2px 4px rgba(0,0,0,0.3);
    }

    /* Content Section */
    .content-section {
        max-width: 1400px;
        margin: 0 auto;
        padding: 3rem 2rem;
        background: white;
    }

    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
    }

    .section-title span {
        color: #6366f1;
    }

    /* Filters */
    .filters-container {
        display: flex;
        gap: 1rem;
        margin-bottom: 2.5rem;
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
        min-width: 250px;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s;
        background: white;
    }

    .search-input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 1.1rem;
    }

    .filter-select {
        padding: 0.875rem 1.5rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        background: white;
        cursor: pointer;
        transition: all 0.3s;
        min-width: 180px;
    }

    .filter-select:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    /* Events Grid */
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .event-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s;
        cursor: pointer;
    }

    .event-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .event-image-container {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .event-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .event-card:hover .event-image {
        transform: scale(1.05);
    }

    .event-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: #10b981;
        color: white;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .event-content {
        padding: 1.5rem;
    }

    .event-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.75rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .event-meta {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        color: #6b7280;
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }

    .event-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .event-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid #e5e7eb;
    }

    .event-price {
        font-size: 1.125rem;
        font-weight: 700;
        color: #6366f1;
    }

    .event-capacity {
        font-size: 0.875rem;
        color: #6b7280;
    }

    /* Load More Button */
    .load-more-container {
        text-align: center;
        margin-top: 3rem;
    }

    .btn-load-more {
        padding: 1rem 3rem;
        background: #6366f1;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-load-more:hover {
        background: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
    }

    /* No Events */
    .no-events {
        text-align: center;
        padding: 4rem 2rem;
        color: #6b7280;
    }

    .no-events h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #1f2937;
    }

    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 2.5rem;
        }

        .hero-section {
            height: 300px;
        }

        .filters-container {
            flex-direction: column;
        }

        .events-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section with Background Image -->
<div class="hero-section">
    <div class="hero-content">
        <h1>MADE FOR THOSE<br>WHO DO</h1>
        <p>Discover and join amazing events</p>
    </div>
</div>

<!-- Content Section -->
<div class="content-section">
    <!-- Upcoming Events Section -->
    <div class="section-header">
        <h2 class="section-title">Upcoming <span>Events</span></h2>
    </div>

    <!-- Filters -->
    <div class="filters-container">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input 
                type="text" 
                class="search-input" 
                placeholder="Search"
                id="searchInput"
            >
        </div>
        
        <select class="filter-select" id="sortFilter">
            <option value="">Sort by</option>
            <option value="date_asc">Date (Earliest First)</option>
            <option value="date_desc">Date (Latest First)</option>
            <option value="price_asc">Price (Low to High)</option>
            <option value="price_desc">Price (High to Low)</option>
        </select>
        
        <select class="filter-select" id="categoryFilter">
            <option value="">Filter by category</option>
            @foreach(\App\Models\Category::all() as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Events Grid -->
    @if($events->count() > 0)
        <div class="events-grid">
            @foreach($events as $event)
                <a href="{{ route('events.show', $event) }}" style="text-decoration: none; color: inherit;">
                    <div class="event-card">
                        <div class="event-image-container">
                            @if($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="event-image">
                            @else
                                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800" alt="{{ $event->title }}" class="event-image">
                            @endif
                            
                            @if($event->is_free)
                                <span class="event-badge">FREE</span>
                            @endif
                        </div>
                        
                        <div class="event-content">
                            <h3 class="event-title">{{ $event->title }}</h3>
                            
                            <div class="event-meta">
                                <div class="event-meta-item">
                                    📅 {{ $event->start_date->format('M d, Y, h:i A') }}
                                </div>
                                <div class="event-meta-item">
                                    📍 {{ $event->place }}
                                </div>
                            </div>
                            
                            <div class="event-footer">
                                <div class="event-price">
                                    @if($event->is_free)
                                        FREE
                                    @else
                                        ${{ number_format($event->price, 2) }}
                                    @endif
                                </div>
                                <div class="event-capacity">
                                    {{ $event->getRemainingSpots() }} / {{ $event->capacity }} spots
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Load More / Pagination -->
        @if($events->hasPages())
            <div class="load-more-container">
                {{ $events->links() }}
            </div>
        @endif
    @else
        <div class="no-events">
            <h2>No events available</h2>
            <p>Check back later for upcoming events.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.event-card');
        
        cards.forEach(card => {
            const title = card.querySelector('.event-title').textContent.toLowerCase();
            const parent = card.closest('a');
            
            if (title.includes(searchTerm)) {
                parent.style.display = 'block';
            } else {
                parent.style.display = 'none';
            }
        });
    });

    // Sort functionality
    document.getElementById('sortFilter').addEventListener('change', function(e) {
        const sortBy = e.target.value;
        if (sortBy) {
            window.location.href = '{{ route("events.index") }}?sort=' + sortBy;
        }
    });

    // Category filter
    document.getElementById('categoryFilter').addEventListener('change', function(e) {
        const category = e.target.value;
        if (category) {
            window.location.href = '{{ route("events.index") }}?category=' + category;
        } else {
            window.location.href = '{{ route("events.index") }}';
        }
    });
</script>
@endpush
