@extends('layouts.layout')
@section('page-name', 'Inquiry Progress')
@section('head')
    <link rel="stylesheet" href="{{ asset('css/module4/public-details.css') }}">
@endsection

@section('content')
<div class="container">
    <h2 style="margin-bottom: 25px;">Inquiry Progress</h2>

        @forelse($progressList as $progress)

        @php
            $statusDisplay = $progress->VerificationStatus
                ?? ($progress->InvestigationBeginDate ? 'Under Investigation' : 'Pending');

            $statusClass = '';

            if ($progress->VerificationStatus === 'Verified as True') {
                $statusClass = 'status-true';
            }
            elseif ($progress->VerificationStatus === 'Identified as Fake') {
                $statusClass = 'status-fake';
            }
            elseif ($progress->InvestigationBeginDate && !$progress->VerificationStatus) {
                $statusClass = 'status-investigation';
            }

            $verificationClass = '';

            if ($progress->VerificationStatus === 'Verified as True') {
                $verificationClass = 'verified-true';
            }
            elseif ($progress->VerificationStatus === 'Identified as Fake') {
                $verificationClass = 'verified-fake';
            }
            elseif ($progress->VerificationStatus === 'Rejected') {
                $verificationClass = 'verified-rejected';
            }
        @endphp

        <div class="progress-card {{ $statusClass }}">

            <p>
                <strong>Inquiry Title:</strong>
                {{ $inquiry->InquiryTitle }}
            </p>
            <p>
                <strong>Inquiry Source:</strong>
                <a href="{{ $inquiry->SubmissionLink }}" target="_blank" class="news-link">
                    🔗 Open News
                </a>
            </p>

            <p>
                <strong>Status:</strong>

                <span class="status-badge">
                    {{ $statusDisplay }}
                </span>
            </p>

            <strong>Progress Timeline:</strong>

            <div class="timeline">

                {{-- STEP 1 --}}
                <div class="timeline-step active">
                    <div class="circle"></div>

                    <div class="label">
                        📥 Submitted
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
                        🔍 Investigation

                        @if($progress->InvestigationBeginDate)
                            <small>
                                {{ \Carbon\Carbon::parse($progress->InvestigationBeginDate)->format('d M Y') }}
                            </small>
                        @endif
                    </div>
                </div>

                <div class="timeline-line {{ $progress->VerificationStatus ? 'active' : '' }}"></div>

                {{-- STEP 3 --}}
                <div class="timeline-step {{ $progress->VerificationStatus ? 'active' : '' }}">
                    <div class="circle {{ $verificationClass }}"></div>

                    <div class="label">

                        @if($progress->VerificationStatus === 'Verified as True')
                            ✅ Verified True

                        @elseif($progress->VerificationStatus === 'Identified as Fake')
                            ❌ Fake News

                        @elseif($progress->VerificationStatus === 'Rejected')
                            🚫 Rejected

                        @else
                            ⏳ Awaiting Verification
                        @endif

                        @if($progress->VerificationDateTime)
                            <small>
                                {{ \Carbon\Carbon::parse($progress->VerificationDateTime)->format('d M Y') }}
                            </small>
                        @endif

                    </div>
                </div>

            </div>

            @if($progress->VerificationStatus === 'Rejected')
                <p>
                    The inquiry you submitted was dismissed due to irrelevance or insufficient evidence.
                </p>
            @endif

            <p>
                <strong>Investigation Details:</strong>
                {{ $progress->InvestigationDetails ?? 'No details provided.' }}
            </p>

        </div>

    @empty

        <div class="progress-card">

            <p>
                <strong>Inquiry Title:</strong>
                {{ $inquiry->InquiryTitle }}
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
                    Pending Review
                </span>
            </p>

            <strong>Progress Timeline:</strong>

            <div class="timeline">

                <div class="timeline-step active">
                    <div class="circle"></div>

                    <div class="label">
                        📥 Submitted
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

        </div>

    @endforelse

    <div class="done-button">
        <a href="{{ route('public.list') }}">Done</a>
    </div>
</div>
@endsection
