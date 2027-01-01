<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Inquiry;
use App\Models\Agency;
use App\Models\InquiryAssignment;
use Illuminate\Support\Facades\Auth;
use App\Models\PublicUser;
use App\Models\User;
use App\Models\MCMC;
use App\Models\InquiryProgress;
use PDF;
use App\Exports\InquiryAssignmentExport;
use Maatwebsite\Excel\Facades\Excel;


class InquiryAssignmentController extends Controller
{
    public function m_ReviewInquiry($id)
    {
        $inquiry = Inquiry::with('latestAssignment.agency')->where('InquiryID', $id)->firstOrFail();

        return view('InquiryAssignmentUI.MCMC.ReviewInquiryUI', compact('inquiry'));
    }


    // === PUBLIC ===
    public function publicOwnList()
    {
        $user = Auth::user();

        if (!$user || !$user->publicUser) {
            return redirect()->route('login')->with('error', 'You must be logged in as a public user.');
        }

        $publicID = $user->publicUser->PublicID;

        // Subquery to get the latest assignment per inquiry
        $latestAssignments = DB::table('inquiryassignment as ia1')
            ->select('ia1.InquiryID', 'ia1.AgencyID', 'ia1.AssignDate')
            ->whereRaw('ia1.AssignDate = (
            SELECT MAX(ia2.AssignDate)
            FROM inquiryassignment as ia2
            WHERE ia2.InquiryID = ia1.InquiryID
        )');

        // Main query to get inquiries with latest assignment, agency info, and progress
        $inquiries = DB::table('inquiry')
            ->leftJoinSub($latestAssignments, 'latest_ia', function ($join) {
                $join->on('inquiry.InquiryID', '=', 'latest_ia.InquiryID');
            })
            ->leftJoin('agency', 'latest_ia.AgencyID', '=', 'agency.AgencyID')
            ->leftJoin('inquiryprogress', 'inquiry.InquiryID', '=', 'inquiryprogress.InquiryID')
            ->select(
                'inquiry.*',
                'agency.AgencyName',
                'latest_ia.AssignDate',
                'inquiryprogress.VerificationDateTime',
                'inquiryprogress.VerificationStatus',
                'inquiryprogress.InvestigationDetails'
            )
            ->where('inquiry.PublicID', $publicID)
            ->orderBy('SubmissionDate', 'desc')
            ->get()
            ->unique('InquiryID');

        return view('InquiryAssignmentUI.Public.OwnAssignedInquiryUI', compact('inquiries'));
    }



    // === MCMC ===

    // Show Assign Inquiry Form
    // === MCMC ===

    // Show Assign Inquiry Form
    public function showAssignForm($id)
    {
        // Get inquiry data
        $inquiry = Inquiry::findOrFail($id);

        // Get all distinct agencies from database
        $agencies = Agency::select('AgencyID', 'AgencyName')->distinct()->get();

        // Agency suggestion based on InquiryTopic
        $topicAgencyMap = [
            'Crime'   => 'A1', // PDRM
            'Welfare' => 'A2', // JKM
            'Others'  => null,
        ];

        $suggestedAgencyID = $topicAgencyMap[$inquiry->InquiryTopic] ?? null;

        return view('InquiryAssignmentUI.MCMC.AssignInquiryUI', compact(
            'inquiry',
            'agencies',
            'suggestedAgencyID'
        ));
    }


    public function storeAssignment(Request $request, $id)
    {
        $validated = $request->validate([
            'AgencyID' => 'required',
            'InquiryComment' => 'required|string|max:255',
        ]);

        $mcmc = MCMC::where('UserID', Auth::user()->UserID)->first();

        if (!$mcmc) {
            return back()->with('error', 'MCMC record not found.');
        }

        // ❌ IMPORTANT FIX:
        // DO NOT set JurisdictionStatus here anymore

        // Generate ID
        do {
            $assignmentID = 'AS' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (InquiryAssignment::where('AssignmentID', $assignmentID)->exists());

        $assignment = new InquiryAssignment();
        $assignment->AssignmentID = $assignmentID;
        $assignment->AgencyID = $validated['AgencyID'];
        $assignment->mcmcID = $mcmc->mcmcID;
        $assignment->InquiryID = $id;
        $assignment->AssignDate = now();
        $assignment->JurisdictionStatus = null; // ✅ FIXED (not decided yet)
        $assignment->InquiryComment = $validated['InquiryComment'];
        $assignment->save();

        $inquiry = Inquiry::findOrFail($id);
        $inquiry->SubmissionStatus = 'assigned';
        $inquiry->save();

        return redirect()->route('mcmc.new.inquiry')
            ->with('success', 'Inquiry assigned successfully.');
    }




    public function a_AssignInquiry()
    {
        $inquiries = Inquiry::where('SubmissionStatus', 'pending')->get();
        $agencies = Agency::all();
        $assignments = InquiryAssignment::with(['inquiry', 'agency'])->latest('AssignDate')->get();

        return view('InquiryAssignmentUI.AssignInquiryUI', compact('inquiries', 'agencies', 'assignments'));
    }

    public function displayReportDashboard(Request $request)
    {
        $agencies = Agency::all();

        $query = InquiryAssignment::with('agency');

        if ($request->start_date) {
            $query->where('AssignDate', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->where('AssignDate', '<=', $request->end_date);
        }
        if ($request->agency_id) {
            $query->where('AgencyID', $request->agency_id);
        }

        $assignments = $query->get()->groupBy('agency.AgencyName');
        $agencyNames = $assignments->keys();
        $agencyCounts = $assignments->map->count()->values();

        return view('InquiryAssignmentUI.MCMC.DisplayReportUI', compact(
            'agencies',
            'agencyNames',
            'agencyCounts'
        ));
    }

    public function a_ListAssignedInquiry()
    {
        $user = Auth::user();

        $agency = Agency::where('UserID', $user->UserID)->first();

        if (!$agency) {
            return redirect()->route('display.home')
                ->with('error', 'You are not authorized as agency user.');
        }

        $assignments = InquiryAssignment::with(['inquiry', 'progress', 'agency'])
            ->where('AgencyID', $agency->AgencyID)
            ->where(function ($q) {
                $q->whereNull('JurisdictionStatus')
                    ->orWhere('JurisdictionStatus', 1);
            })
            ->where(function ($q) {
                $q->whereDoesntHave('progress')
                    ->orWhereHas('progress', function ($p) {
                        $p->whereNull('VerificationStatus')
                            ->orWhereNotIn('VerificationStatus', [
                                'REJECTED',
                                'Identified as Fake',
                                'Verified as True'
                            ]);
                    });
            })
            ->orderBy('AssignDate', 'desc')
            ->get();

        ##dd();
        #dd($assignments);
        return view(
            'InquiryAssignmentUI.Agency.ListAssignedInquiryUI',
            compact('assignments')
        );
    }

    public function handleAction(Request $request, $id)
    {

        $assignment = InquiryAssignment::findOrFail($id);
        $inquiry = $assignment->inquiry;

        if ($request->action === 'accept') {

            $assignment->update([
                'JurisdictionStatus' => 1,
                'JurisdictionComment' => 'Accepted'
            ]);

            if ($request->action === 'accept') {

                $assignment->update([
                    'JurisdictionStatus' => 1,
                    'JurisdictionComment' => 'Accepted'
                ]);

                do {
                    $statusID = 'ST' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                } while (InquiryProgress::where('StatusID', $statusID)->exists());

                InquiryProgress::updateOrCreate(
                    ['AssignmentID' => $assignment->AssignmentID],
                    [
                        'StatusID' => $statusID,
                        'InquiryID' => $assignment->InquiryID,
                        'AgencyID' => $assignment->AgencyID,
                        'InvestigationBeginDate' => now(),
                    ]
                );

                return back()->with('success', 'Accepted');
            }

            return back()->with('success', 'Accepted');
        }

        if ($request->action === 'reject') {

            $request->validate([
                'jurisdictionComment' => 'required|string|max:100'
            ]);

            DB::beginTransaction();

            try {
                $assignment->update([
                    'JurisdictionStatus' => 0,
                    'JurisdictionComment' => $request->jurisdictionComment
                ]);

                InquiryProgress::create([
                    'StatusID' => 'ST' . rand(1000, 9999),
                    'AssignmentID' => $assignment->AssignmentID,
                    'InquiryID' => $assignment->InquiryID,
                    'AgencyID' => $assignment->AgencyID,
                    'InvestigationBeginDate' => now(),
                    'VerificationStatus' => 'REJECTED',
                    'InvestigationDetails' => $request->jurisdictionComment
                ]);

                $inquiry->update([
                    'SubmissionStatus' => 'pending',
                    'SubmissionCategory' => null
                ]);

                DB::commit();

                return back()->with('success', 'Rejected');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', $e->getMessage());
            }
        }

        return back()->with('error', 'Invalid action');
    }

    public function a_InquiryDetails($id)
    {
        $assignment = InquiryAssignment::with(['inquiry', 'progress'])
            ->where('AssignmentID', $id)
            ->firstOrFail();

        $jurisdiction = $assignment->JurisdictionStatus;

        // 1. NOT CHECKED YET → ASK JURISDICTION QUESTION PAGE
        if (is_null($jurisdiction)) {
            return view('InquiryAssignmentUI.Agency.JurisdictionReviewUI', [
                'assignment' => $assignment
            ]);
        }

        // 2. REJECTED → BACK TO LIST
        if ($jurisdiction == 0) {
            return redirect()
                ->route('agency.inquirylist')
                ->with('error', 'Inquiry is not under your jurisdiction.');
        }

        // 3. ACCEPTED → GO TO STATUS UPDATE PAGE
        if ($jurisdiction == 1) {

            // check if progress exists
            $progress = InquiryProgress::where('AssignmentID', $id)->first();

            return redirect()->route('progress.update.status', [
                'id' => $assignment->InquiryID
            ]);
        }

        // fallback safety
        return redirect()->route('agency.inquirylist');
    }



    // Inquiry Report Page
    public function showInquiryReport(Request $request)
    {
        $agencies = Agency::all();

        $query = InquiryAssignment::with('agency');

        if ($request->start_date) {
            $query->where('AssignDate', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->where('AssignDate', '<=', $request->end_date);
        }
        if ($request->agency_id) {
            $query->where('AgencyID', $request->agency_id);
        }

        $assignments = $query->get();

        $grouped = $assignments->groupBy(function ($item) {
            return $item->agency->AgencyName;
        });

        $agencyNames = $grouped->keys()->toArray();
        $agencyCounts = $grouped->map(function ($items) {
            return $items->count();
        })->values()->toArray();

        return view('InquiryAssignmentUI.MCMC.DisplayReportUI', compact('agencies', 'agencyNames', 'agencyCounts'));
    }
    //Export PDF
    public function exportInquiryReportPDF(Request $request)
    {
        $agencies = Agency::all();

        $query = InquiryAssignment::with('agency');

        if ($request->start_date) {
            $query->where('AssignDate', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->where('AssignDate', '<=', $request->end_date);
        }
        if ($request->agency_id) {
            $query->where('AgencyID', $request->agency_id);
        }

        $assignments = $query->get();

        $pdf = PDF::loadView('InquiryAssignmentUI.MCMC.PdfReportUI', compact('assignments', 'agencies'));

        return $pdf->download('Inquiry_Assignment_Report.pdf');
    }
    // Export Excel
    public function exportInquiryReportExcel(Request $request)
    {
        $query = InquiryAssignment::with('agency');

        if ($request->start_date) {
            $query->where('AssignDate', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->where('AssignDate', '<=', $request->end_date);
        }
        if ($request->agency_id) {
            $query->where('AgencyID', $request->agency_id);
        }

        $assignments = $query->get();

        $grouped = $assignments->groupBy(function ($item) {
            return $item->agency->AgencyName;
        });

        $report = [];

        foreach ($grouped as $agencyName => $items) {
            $assigned = $items->count();

            $report[] = [
                'agency' => $agencyName,
                'assigned' => $assigned
            ];
        }

        $overallStats = [
            'totalAssigned' => $assignments->count(),
        ];

        return Excel::download(new \App\Exports\InquiryAssignmentExport([
            'report' => $report,
            'overallStats' => $overallStats
        ]), 'Inquiry_Assignment_Report.xlsx');
    }
}
