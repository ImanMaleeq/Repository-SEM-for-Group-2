@extends('layouts.layout')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/Module3/assign-inquiry.css') }}">
@endpush

@section('content')
<div class="container">
    <h1>Inquiry Details</h1>

    <form action="{{ route('mcmc.assign.inquiry', $inquiry->InquiryID) }}" method="POST">
        @csrf

        <div class="inquiry-details-card">
            <span class="inquiry-id-badge">ID: {{ $inquiry->InquiryID }}</span>
            <p><strong>Title:</strong> {{ $inquiry->InquiryTitle }}</p>
            <p><strong>Description:</strong> {{ $inquiry->InquiryDescription }}</p>
            <p><strong>Submission Date:</strong> {{ \Carbon\Carbon::parse($inquiry->SubmissionDate)->format('d M Y') }}</p>
            <p><strong>Submission Category:</strong> {{ $inquiry->SubmissionCategory }}</p>
            <p><strong>Inquiry Topic:</strong> {{ $inquiry->InquiryTopic ?? 'Not specified' }}</p>

            <div class="evidence-section">
                <p><strong>Submission Link:</strong>
                    <a href="{{ $inquiry->SubmissionLink }}" target="_blank">{{ $inquiry->SubmissionLink }}</a>
                </p>
                @if($inquiry->SubmissionEvidence)
                    <p><strong>Evidence File:</strong>
                        <a href="{{ asset('storage/evidence/' . $inquiry->SubmissionEvidence) }}" target="_blank">View Evidence</a>
                    </p>
                @else
                    <p><strong>Evidence File:</strong> Not Provided</p>
                @endif
            </div>

            {{-- Suggestion Box --}}
            @if($suggestedAgencyID)
                <div style="background:#e8f5e9; border-left:4px solid #2e7d32; padding:10px 14px; border-radius:6px; margin-bottom:12px;">
                    <i class="fas fa-robot" style="color:#2e7d32;"></i>
                    <strong style="color:#2e7d32;">Auto Suggestion:</strong>
                    Based on inquiry topic <strong>{{ $inquiry->InquiryTopic }}</strong>,
                    the recommended agency is
                    <strong>{{ $agencies->firstWhere('AgencyID', $suggestedAgencyID)->AgencyName ?? 'Unknown' }}</strong>.
                </div>
            @else
                <div style="background:#fff3e0; border-left:4px solid #e65100; padding:10px 14px; border-radius:6px; margin-bottom:12px;">
                    <i class="fas fa-exclamation-circle" style="color:#e65100;"></i>
                    <strong style="color:#e65100;">No suggestion available</strong> — please select an agency manually.
                </div>
            @endif

            {{-- Agency Dropdown --}}
            <p><strong>Agency:</strong>
                <select name="AgencyID" class="category-select" required>
                    <option value="">-- Select Agency --</option>
                    @foreach($agencies as $agency)
                        <option value="{{ $agency->AgencyID }}"
                            {{ $suggestedAgencyID == $agency->AgencyID ? 'selected' : '' }}>
                            {{ $agency->AgencyName }}
                            {{ $suggestedAgencyID == $agency->AgencyID ? '⭐ Suggested' : '' }}
                        </option>
                    @endforeach
                </select>
            </p>

            {{-- Inquiry Comment --}}
            <p><strong>Comment:</strong>
                <textarea name="InquiryComment" rows="3" class="category-select" required></textarea>
            </p>
        </div>

        <div class="text-center mt-4">
            <br>
            <a href="{{ route('mcmc.new.inquiry') }}" class="btn-back">Back to List</a>
            <button type="submit" class="btn-save">Save</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'OK'
    });
</script>
@endif
@endpush