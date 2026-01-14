@extends('layouts.app')

@section('title', 'All Registrations')

@push('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 800;
        color: #1f2937;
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

    .registrations-table tbody tr:last-child td {
        border-bottom: none;
    }

    .event-name {
        font-weight: 600;
        color: #1f2937;
    }

    .category-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #e0e7ff;
        color: #6366f1;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.5rem;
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

    .pagination a:hover {
        background: #f3f4f6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #6366f1;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1 class="page-title">List of registrations</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Registrations</div>
        <div class="stat-value">{{ $registrations->total() }}</div>
    </div>
</div>

<div class="registrations-card">
    @if($registrations->count() > 0)
        <table class="registrations-table">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Start Date</th>
                    <th>User Name</th>
                    <th>User Email</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $registration)
                    <tr>
                        <td>
                            <span class="event-name">{{ $registration->event->title }}</span>
                            <span class="category-badge">{{ $registration->event->category->name }}</span>
                        </td>
                        <td>{{ $registration->event->start_date->format('M d, Y, h:i A') }}</td>
                        <td>{{ $registration->user->name }}</td>
                        <td>{{ $registration->user->email }}</td>
                        <td>{{ $registration->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <h2>No registrations yet</h2>
            <p>Users haven't registered for any events yet.</p>
        </div>
    @endif
</div>

@if($registrations->hasPages())
    <div class="pagination">
        {{ $registrations->links() }}
    </div>
@endif
@endsection
