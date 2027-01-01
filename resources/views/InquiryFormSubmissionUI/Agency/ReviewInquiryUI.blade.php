@extends('layouts.layout')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/module2/review-inquiry.css') }}">
@endpush

@section('content')
<div class="container">
    <h1>Inquiry History</h1>

    <div class="inquiry-summary">
        <h2>{{ $inquiry->InquiryTitle }}</h2>
        <p><strong>Submitted:</strong> {{ date('d M Y, h:i A', strtotime($inquiry->SubmissionDate)) }}</p>
    </div>

    <div class="timeline">
        @foreach($historyLogs as $log)
        <h2>Progress Update:</h2>
                    <strong>Investigation Begin Date:</strong> {{ $log->InvestigationBeginDate
                        ? date('d M Y, h:i A', strtotime($log->InvestigationBeginDate))
                        : '-'
                    }}<br>
                    <strong>VerificationStatus:</strong> {{ $log->VerificationStatus ?? '-' }}<br>
                    <strong>Verification Date:</strong> {{ $log->VerificationDateTime
                        ? date('d M Y, h:i A', strtotime($log->VerificationDateTime))
                        : '-'
                    }}

            <p>
            <strong>Agency:</strong> {{ $log->AgencyName }}<br>
            <strong>Details:</strong> {{ $log->InvestigationDetails ?? '-' }}
            </p>
        </div>
        @endforeach
    </div>
@endsection
