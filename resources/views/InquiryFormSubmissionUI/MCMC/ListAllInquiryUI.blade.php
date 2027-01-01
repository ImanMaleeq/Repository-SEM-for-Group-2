@extends('layouts.layout')

@section('page-name', 'Inquiry Record History')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Module2/all-inquiry.css') }}">
<style>
    /* Container for proper alignment - same as Profile page */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    /* Keep your original dashboard-header styling */
    .dashboard-header {
        text-align: left;
        margin-bottom: 30px;
    }
    
    .dashboard-header h1 {
        font-size: 28px;
        color: #2B2a74;
        margin-bottom: 10px;
        font-weight: bold;
    }
    
    .dashboard-header p {
        color: #666;
        font-size: 16px;
    }
    
    /* Filter form styling - matches your UI */
    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 20px 0 30px 0;
        background: #fff;
        padding: 0;
        align-items: center;
    }
    
    .filter-form input,
    .filter-form select {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        background: white;
    }
    
    .filter-form button {
        padding: 8px 16px;
        background-color: #2B2a74;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }
    
    .filter-form button:hover {
        background-color: #1a1955;
    }
    
    /* Inquiry cards styling - matches your UI */
    .inquiries-section {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .inquiry-card {
        width: 100%;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .inquiry-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }
    
    .inquiry-id {
        font-weight: bold;
        color: #2B2a74;
        font-size: 14px;
    }
    
    .inquiry-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        color: white;
    }
    
    .badge-genuine {
        background-color: #28a745;
    }
    
    .badge-nonserious {
        background-color: #dc3545;
    }
    
    .badge-uncategorized {
        background-color: #6c757d;
    }
    
    .inquiry-title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #333;
    }
    
    .inquiry-description {
        color: #666;
        margin-bottom: 15px;
        line-height: 1.5;
    }
    
    .inquiry-dates {
        margin-bottom: 15px;
        font-size: 13px;
        color: #888;
    }
    
    .inquiry-dates div {
        display: inline-block;
        margin-right: 20px;
    }
    
    .inquiry-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #eee;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .btn-view {
        background-color: #2B2a74;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
    }
    
    .btn-view:hover {
        background-color: #1a1955;
        color: white;
    }
    
    /* Responsive fixes */
    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }
        
        .dashboard-header h1 {
            font-size: 22px;
        }
        
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-form input,
        .filter-form select,
        .filter-form button {
            width: 100%;
        }
        
        .inquiry-footer {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    {{-- YOUR ORIGINAL HEADING - KEPT EXACTLY AS IN YOUR UI --}}
    <div class="dashboard-header">
        <h1>Inquiry Record History</h1>
        <p>View, filter, and manage previously submitted public inquiries</p>
    </div>

    {{-- FILTER FORM --}}
    <form method="GET" action="{{ route('mcmc.all.inquiry') }}" class="filter-form">
        <input type="date" name="start_date" value="{{ request('start_date') }}" placeholder="dd/mm/yyyy">
        <input type="date" name="end_date" value="{{ request('end_date') }}" placeholder="dd/mm/yyyy">
        <select name="status">
            <option value="">All Status</option>
            <option value="Genuine" {{ request('status') == 'Genuine' ? 'selected' : '' }}>Genuine</option>
            <option value="NonSerious" {{ request('status') == 'NonSerious' ? 'selected' : '' }}>Non-Serious</option>
        </select>
        <select name="agency">
            <option value="">All Agencies</option>
            @foreach($agencies as $agency)
                <option value="{{ $agency->id }}" {{ request('agency') == $agency->id ? 'selected' : '' }}>{{ $agency->name }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    {{-- INQUIRIES LIST --}}
    <div class="inquiries-section">
        @forelse($inquiries as $inq)
            <div class="inquiry-card">
                <div class="inquiry-header">
                    <span class="inquiry-id">{{ $inq->InquiryID }}</span>
                    <span class="inquiry-status badge-{{ strtolower($inq->SubmissionCategory ?? 'uncategorized') }}">
                        {{ $inq->SubmissionCategory ?? 'Uncategorized' }}
                    </span>
                </div>
                <div class="inquiry-title">{{ $inq->InquiryTitle }}</div>
                <div class="inquiry-description">{{ $inq->InquiryDescription }}</div>
                <div class="inquiry-dates">
                    <div><i class="fas fa-calendar-plus"></i> Submitted: {{ date('d M Y', strtotime($inq->SubmissionDate)) }}</div>
                </div>
                <div class="inquiry-footer">
                    <div>
                        <i class="fas fa-building"></i>
                        {{ $inq->latestAssignment?->agency?->AgencyName ?? 'Unassigned' }}
                    </div>
                    <a href="{{ route('mcmc.all.details', $inq->InquiryID) }}" class="btn-view">View Details</a>
                </div>
            </div>
        @empty
            <div class="inquiry-card" style="text-align: center;">
                <p>No inquiries found.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection