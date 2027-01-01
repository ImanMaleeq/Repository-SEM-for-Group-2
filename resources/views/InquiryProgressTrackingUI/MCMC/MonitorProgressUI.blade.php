@extends('layouts.layout')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/module4/mcmc.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/module4/monitor-progress.css') }}"> --}}
@endsection
@section('page-name', 'Monitor Progress')
@section('content')
<div class="container">
    <h2 style="margin-bottom: 25px;">Monitor Inquiry Progress</h2>

    @forelse($progressList as $progress)
        @php
            $statusDisplay = $progress->VerificationStatus
            ?? ($progress->InvestigationBeginDate ? 'Under Investigation' : 'N/A');

            $statusClass = '';

            if ($progress->VerificationStatus === 'Verified as True') {
                $statusClass = 'status-true';
            } elseif ($progress->VerificationStatus === 'Identified as Fake') {
                $statusClass = 'status-fake';
            } elseif ($progress->InvestigationBeginDate && !$progress->VerificationStatus) {
                $statusClass = 'status-investigation';
            }
        @endphp

        <div class="progress-card {{ $statusClass }}">
            <p><strong>Inquiry Title:</strong> {{ $inquiry->InquiryTitle ?? 'N/A' }}</p>
            <p>
                <strong>Inquiry Source:</strong>
                <a href="{{ $inquiry->SubmissionLink }}" target="_blank" class="news-link">
                    🔗 Open News
                </a>
            </p>

            <p>
                <strong>Status:</strong>

                <span class="status-badge {{ $statusClass }}">
                    {{ $statusDisplay }}
                </span>
            </p>

        {{-- Visual timeline --}}
        <strong>Progress Timeline:</strong><br>
        <div class="timeline">

        {{-- STEP 1 --}}
            <div class="timeline-step active">
                <div class="circle"></div>

                    <div class="label">
                        📥 Inquiry Submitted
                        <br>

                        <small>
                            {{ \Carbon\Carbon::parse($inquiry->SubmissionDate)->format('d M Y') }}
                        </small>
                    </div>

                </div>

                <div class="timeline-line {{ $progress->InvestigationBeginDate ? 'active' : '' }}"></div>

                {{-- STEP 2 --}}
                <div class="timeline-step {{ $progress->InvestigationBeginDate ? 'active' : '' }}">
                    <div class="circle"></div>

                    <div class="label">
                        🔍 Under Investigation
                        @if($progress->InvestigationBeginDate)
                            <br>
                            <small>
                                {{ \Carbon\Carbon::parse($progress->InvestigationBeginDate)->format('d M Y') }}
                            </small>
                        @endif
                    </div>
                </div>

                <div class="timeline-line {{ $progress->VerificationStatus ? 'active' : '' }}"></div>

                @php
                    $verificationClass = '';

                    if ($progress->VerificationStatus === 'Verified as True') {
                        $verificationClass = 'verified-true';
                    } elseif ($progress->VerificationStatus === 'Identified as Fake') {
                        $verificationClass = 'verified-fake';
                    } elseif ($progress->VerificationStatus === 'Rejected') {
                        $verificationClass = 'verified-rejected';
                    }
                @endphp

                {{-- STEP 3 --}}
                <div class="timeline-step {{ $progress->VerificationStatus ? 'active' : '' }}">
        <div class="circle {{ $verificationClass }}"></div>

        <div class="label">

            @if($progress->VerificationStatus === 'Verified as True')
                ✅ Verified as True

            @elseif($progress->VerificationStatus === 'Identified as Fake')
                ❌ Identified as Fake

            @elseif($progress->VerificationStatus === 'Rejected')
                🚫 Rejected

            @else
                ⏳ Awaiting Verification
            @endif

            @if($progress->VerificationDateTime)
                <br>
                <small>
                    {{ \Carbon\Carbon::parse($progress->VerificationDateTime)->format('d M Y') }}
                </small>
            @endif

        </div>
        </div>
        </div>

            <p>
                <strong>Investigation Details:</strong>
                {{ $progress->InvestigationDetails ?? 'No details provided.' }}
            </p>

            <p>
                <strong>Supporting Document:</strong>

                @if($progress->InvestigationDoc)
                    <a href="{{ route('progress.view.pdf', $progress->StatusID) }}" target="_blank">
                        📄 View / Download File
                    </a>

                @else
                    None uploaded
                @endif
            </p>

        </div>

        {{-- NOTIFICATIONS --}}
        @if($progress->Notify)
            <div class="notify">

                @if($progress->Notify === 'Reassignment requested')
                    <p>
                        <strong>⚠ Reassignment Requested</strong>
                    </p>

                @elseif($progress->Notify === 'Inquiry is completed')
                    <p>
                        <strong>
                            ✅ {{ $progress->AgencyName }} has marked this inquiry as completed.
                        </strong>
                    </p>

                @elseif($progress->Notify === 'Further clarification needed')
                    <p>
                        <strong>
                            🗂 Further clarification needed from {{ $progress->AgencyName }}.
                        </strong>
                    </p>
                @endif

            </div>
        @endif

    @empty

<div class="progress-card">

    <p>
        <strong>Inquiry Title:</strong> {{ $inquiry->InquiryTitle }}<br>
    </p>
    <p>
        <strong>Inquiry Source:</strong>
        <a href="{{ $inquiry->SubmissionLink }}" target="_blank" class="news-link">
            🔗 Open News
        </a>
    </p>

    <p>
        <strong>Status:</strong>
        <span class="status-badge pending-status">
            Pending Progress
        </span>
    </p>

    <strong>Progress Timeline:</strong>

    <div class="timeline">

        <div class="timeline-step active">
            <div class="circle"></div>

            <div class="label">
                📥 Inquiry Submitted
                <br>
                <small>
                    {{ \Carbon\Carbon::parse($inquiry->SubmissionDate)->format('d M Y') }}
                </small>
            </div>
        </div>

        <div class="timeline-line"></div>

        <div class="timeline-step">
            <div class="circle"></div>

            <div class="label">
                🔍 Awaiting Investigation
            </div>
        </div>

        <div class="timeline-line"></div>

        <div class="timeline-step">
            <div class="circle"></div>

            <div class="label">
                ⏳ Awaiting Verification
            </div>
        </div>

    </div>

    <p>
        <strong>Investigation Details:</strong>
        No progress has been submitted by the assigned agency yet.
    </p>

</div>

@endforelse

    <div class="done-button">
        <a href="{{ route('mcmc.all.inquiry') }}">Done</a>
    </div>
</div>
@endsection
