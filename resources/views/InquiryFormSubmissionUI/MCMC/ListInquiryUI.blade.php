@extends('layouts.layout')

{{-- FIXED: Added page-name to remove "PageName" from layout --}}
@section('page-name', 'Newly Submitted Inquiries')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Module2/list-inquiry.css') }}">
<style>
    /* Container for proper alignment */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    /* Page header styling */
    .page-header {
        margin-bottom: 25px;
    }
    
    .page-header h1 {
        font-size: 28px;
        color: #2B2a74;
        margin-bottom: 10px;
        font-weight: bold;
    }
    
    .page-header p {
        color: #666;
        font-size: 16px;
    }
    
    /* Badge styling */
    .badge {
        display: inline-block;
        padding: 0.25em 0.6em;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 0.25rem;
        text-transform: capitalize;
        color: #fff;
    }
    
    .badge-genuine {
        background-color: #28a745;
    }
    
    .badge-nonserious {
        background-color: #dc3545;
    }
    
    .badge-secondary,
    .badge-uncategorized {
        background-color: #6c757d;
    }
    
    /* Table styling */
    .table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .table th {
        background-color: #2B2a74;
        color: white;
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
    }
    
    .table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .table tr:hover {
        background-color: #f5f5f5;
    }
    
    /* Button styling */
    .btn {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
    }
    
    .btn-primary {
        background-color: #2B2a74;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #5a146d;
        color: white;
    }
    
    /* Responsive fixes */
    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }
        
        .page-header h1 {
            font-size: 22px;
        }
        
        .table {
            display: block;
            overflow-x: auto;
        }
        
        .table th,
        .table td {
            white-space: nowrap;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Newly Submitted Inquiries</h1>
        <p>Below is the list of all new inquiries submitted by public users.</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>News Title</th>
                <th>Submission Date</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inquiries as $inquiry)
            <tr>
                <td>{{ $inquiry->InquiryTitle }}</td>
                <td>{{ \Carbon\Carbon::parse($inquiry->SubmissionDate)->format('d M Y, h:i A') }}</td>
                <td>
                    @if ($inquiry->SubmissionCategory === 'Genuine')
                        <span class="badge badge-genuine">Genuine</span>
                    @elseif ($inquiry->SubmissionCategory === 'Non-Serious')
                        <span class="badge badge-nonserious">Non-Serious</span>
                    @else
                        <span class="badge badge-secondary">Uncategorized</span>
                    @endif
                    @if ($inquiry->latestAssignment && $inquiry->latestAssignment->JurisdictionStatus === 0)
                        <br><span style="color: red; font-weight: bold;">Agency Rejected: {{ $inquiry->latestAssignment->JurisdictionComment }}</span>
                    @endif
                 </td>
                <td>
                    <a href="{{ route('inquiry.own.view', $inquiry->InquiryID) }}" class="btn btn-primary">View Details</a>
                 </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">No inquiries submitted yet.侧
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection