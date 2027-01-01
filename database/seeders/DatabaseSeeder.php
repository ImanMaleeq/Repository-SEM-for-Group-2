<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with demo accounts and sample inquiries.
     */
    public function run(): void
    {
        $now = now();

        // Demo users (plaintext passwords match baseline LoginController v1.0)
        DB::table('user')->upsert([
            [
                'UserID' => 'U1',
                'Email' => 'mcmc@mysebenarnya.my',
                'Password' => 'password123',
                'Name' => 'Ahmad MCMC',
                'PhoneNum' => '0123456789',
                'Role' => 'mcmc',
                'Created_At' => $now,
                'Login_At' => $now,
                'Updated_At' => $now,
            ],
            [
                'UserID' => 'U2',
                'Email' => 'pdrm@mysebenarnya.my',
                'Password' => 'password123',
                'Name' => 'Insp. Farid PDRM',
                'PhoneNum' => '0123456790',
                'Role' => 'agency',
                'Created_At' => $now,
                'Login_At' => $now,
                'Updated_At' => $now,
            ],
            [
                'UserID' => 'U3',
                'Email' => 'jkm@mysebenarnya.my',
                'Password' => 'password123',
                'Name' => 'Siti JKM',
                'PhoneNum' => '0123456791',
                'Role' => 'agency',
                'Created_At' => $now,
                'Login_At' => $now,
                'Updated_At' => $now,
            ],
            [
                'UserID' => 'U4',
                'Email' => 'public@mysebenarnya.my',
                'Password' => 'password123',
                'Name' => 'Ali Public',
                'PhoneNum' => '0123456792',
                'Role' => 'publicuser',
                'Created_At' => $now,
                'Login_At' => $now,
                'Updated_At' => $now,
            ],
        ], ['UserID'], ['Email', 'Password', 'Name', 'PhoneNum', 'Role', 'Login_At', 'Updated_At']);

        DB::table('mcmc')->upsert([
            [
                'mcmcID' => 'M1',
                'UserID' => 'U1',
                'Position' => 'Senior Officer',
            ],
        ], ['mcmcID'], ['UserID', 'Position']);

        DB::table('agency')->upsert([
            [
                'AgencyID' => 'A1',
                'UserID' => 'U2',
                'AgencyName' => 'PDRM',
            ],
            [
                'AgencyID' => 'A2',
                'UserID' => 'U3',
                'AgencyName' => 'JKM',
            ],
        ], ['AgencyID'], ['UserID', 'AgencyName']);

        DB::table('publicuser')->upsert([
            [
                'PublicID' => 'P1',
                'UserID' => 'U4',
                'Gender' => 'male',
            ],
        ], ['PublicID'], ['UserID', 'Gender']);

        // 3 Realistic sample inquiries covering Pending, Under Investigation, and Completed states
        DB::table('inquiry')->upsert([
            [
                'InquiryID' => 'IN0001',
                'PublicID' => 'P1',
                'InquiryTitle' => 'Viral Online Banking Phishing SMS Claim',
                'InquiryDescription' => 'Received an SMS claiming to be from a local bank asking users to click a shortened link to unlock accounts.',
                'SubmissionDate' => $now->copy()->subHours(6),
                'SubmissionStatus' => 'Pending',
                'SubmissionLink' => 'https://example.com/viral-phishing-sms',
                'SubmissionEvidence' => null,
                'SubmissionCategory' => null,
                'InquiryTopic' => 'Crime',
            ],
            [
                'InquiryID' => 'IN0002',
                'PublicID' => 'P1',
                'InquiryTitle' => 'Unverified Investment Scheme Poster on Social Media',
                'InquiryDescription' => 'Viral post promising guaranteed 300% returns in 48 hours using edited news broadcast screenshots.',
                'SubmissionDate' => $now->copy()->subDays(3),
                'SubmissionStatus' => 'assigned',
                'SubmissionLink' => 'https://example.com/investment-claim',
                'SubmissionEvidence' => null,
                'SubmissionCategory' => 'Genuine',
                'InquiryTopic' => 'Crime',
            ],
            [
                'InquiryID' => 'IN0003',
                'PublicID' => 'P1',
                'InquiryTitle' => 'RM500 Cash Aid Registration Link Rumour',
                'InquiryDescription' => 'Forwarded message claiming RM500 welfare aid requires submitting MyKad details via a third-party form.',
                'SubmissionDate' => $now->copy()->subDays(6),
                'SubmissionStatus' => 'Completed',
                'SubmissionLink' => 'https://example.com/welfare-aid-rumour',
                'SubmissionEvidence' => null,
                'SubmissionCategory' => 'Genuine',
                'InquiryTopic' => 'Welfare',
            ],
        ], ['InquiryID'], [
            'PublicID', 'InquiryTitle', 'InquiryDescription', 'SubmissionDate',
            'SubmissionStatus', 'SubmissionLink', 'SubmissionEvidence',
            'SubmissionCategory', 'InquiryTopic',
        ]);

        DB::table('inquiryassignment')->upsert([
            [
                'AssignmentID' => 'AS0001',
                'AgencyID' => 'A1',
                'mcmcID' => 'M1',
                'InquiryID' => 'IN0002',
                'AssignDate' => $now->copy()->subDays(2),
                'JurisdictionStatus' => 1,
                'InquiryComment' => 'Assigned to PDRM Commercial Crime unit for verification.',
                'JurisdictionComment' => 'Accepted',
            ],
            [
                'AssignmentID' => 'AS0002',
                'AgencyID' => 'A2',
                'mcmcID' => 'M1',
                'InquiryID' => 'IN0003',
                'AssignDate' => $now->copy()->subDays(5),
                'JurisdictionStatus' => 1,
                'InquiryComment' => 'Assigned to JKM to verify official welfare aid announcement.',
                'JurisdictionComment' => 'Accepted',
            ],
        ], ['AssignmentID'], [
            'AgencyID', 'mcmcID', 'InquiryID', 'AssignDate',
            'JurisdictionStatus', 'InquiryComment', 'JurisdictionComment',
        ]);

        DB::table('inquiryprogress')->upsert([
            [
                'StatusID' => 'ST0001',
                'InquiryID' => 'IN0002',
                'AgencyID' => 'A1',
                'AssignmentID' => 'AS0001',
                'InvestigationBeginDate' => $now->copy()->subDays(2),
                'VerificationStatus' => null,
                'VerificationDateTime' => null,
                'InvestigationDetails' => 'Cross-checking domain registration and coordinating with banks.',
                'InvestigationDoc' => null,
                'Notify' => null,
            ],
            [
                'StatusID' => 'ST0002',
                'InquiryID' => 'IN0003',
                'AgencyID' => 'A2',
                'AssignmentID' => 'AS0002',
                'InvestigationBeginDate' => $now->copy()->subDays(5),
                'VerificationStatus' => 'Verified as True',
                'VerificationDateTime' => $now->copy()->subDay(),
                'InvestigationDetails' => 'Confirmed genuine aid portal announcement; public advised to use official domain only.',
                'InvestigationDoc' => null,
                'Notify' => 'Inquiry is completed',
            ],
        ], ['StatusID'], [
            'InquiryID', 'AgencyID', 'AssignmentID', 'InvestigationBeginDate',
            'VerificationStatus', 'VerificationDateTime', 'InvestigationDetails',
            'InvestigationDoc', 'Notify',
        ]);
    }
}
