@extends('layouts.app')

@section('title', 'My Registrations')

@push('styles')
<style>
    .page-title {
        font-size: 2rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    .registrations-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .registrations-table {
        width: 100%;
        border-collapse: collapse;
    }

    .registrations-table thead {
        background: #6366f1;
        color: white;
    }

    .registrations-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .registrations-table td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        color: #374151;
    }

    .registrations-table tbody tr:hover {
        background: #f9fafb;
    }

    .event-link {
        color: #6366f1;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .event-link:hover {
        text-decoration: underline;
    }

    .category-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #e0e7ff;
        color: #6366f1;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .no-data {
        text-align: center;
        padding: 4rem 2rem;
        color: #6b7280;
    }

    .no-data h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #1f2937;
    }

    .no-data p {
        margin-bottom: 1.5rem;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination a, .pagination span {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        background: white;
        color: #6366f1;
        text-decoration: none;
        border: 1px solid #e5e7eb;
        font-weight: 500;
    }

    .pagination .active {
        background: #6366f1;
        color: white;
    }
</style>
@endpush

@section('content')
<h1 class="page-title">List of registrations</h1>

<div class="registrations-card">
    @if($registrations->count() > 0)
        <table class="registrations-table">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Start Date</th>
                    <th>User Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $event)
                    <tr>
                        <td>
                            <a href="{{ route('events.show', $event) }}" class="event-link">
                                {{ $event->title }}
                                <span class="category-badge">{{ $event->category->name }}</span>
                            </a>
                        </td>
                        <td>{{ $event->start_date->format('M d, Y, h:i A') }}</td>
                        <td>{{ auth()->user()->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <h2>You haven't registered for any events yet</h2>
            <p>Browse events and register to see them here.</p>
            <a href="{{ route('events.index') }}" class="btn btn-primary">Browse Events</a>
        </div>
    @endif
</div>

@if($registrations->hasPages())
    <div class="pagination">
        {{ $registrations->links() }}
    </div>
@endif
@endsection
