<?php

namespace Database\Seeders;

use App\Models\AiApproval;
use App\Models\AttendanceRecord;
use App\Models\CrmDeal;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Md. Abdullah',
            'email' => 'abdullah21bd@gmail.com',
            'role' => 'super_admin',
            'password' => Hash::make('Abdullah#321'),
        ]);

        User::create([
            'name' => 'Farhana Akter',
            'email' => 'farhana@nexora.local',
            'role' => 'hr',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Nasim Ahmed',
            'email' => 'nasim@nexora.local',
            'role' => 'lead',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Tanvir Islam',
            'email' => 'tanvir@nexora.local',
            'role' => 'ops',
            'password' => Hash::make('password'),
        ]);
        $employees = [
            ['code' => 'E-101', 'name' => 'Tahmid Chowdhury', 'initials' => 'TC', 'department' => 'Product', 'team' => 'Team A', 'role' => 'Senior Engineer', 'email' => 'tahmid@nexora.local', 'status' => 'active', 'joined_at' => '2022-03-15'],
            ['code' => 'E-102', 'name' => 'Ruma Begum', 'initials' => 'RB', 'department' => 'Delivery', 'team' => 'Team B', 'role' => 'QA Engineer', 'email' => 'ruma@nexora.local', 'status' => 'active', 'joined_at' => '2023-01-10'],
            ['code' => 'E-103', 'name' => 'Lamia Sultana', 'initials' => 'LS', 'department' => 'Support', 'team' => 'Team C', 'role' => 'Support Specialist', 'email' => 'lamia@nexora.local', 'status' => 'active', 'joined_at' => '2023-07-01'],
            ['code' => 'E-104', 'name' => 'Sabbir Rahman', 'initials' => 'SR', 'department' => 'Delivery', 'team' => 'Team B', 'role' => 'Backend Developer', 'email' => 'sabbir@nexora.local', 'status' => 'active', 'joined_at' => '2022-11-20'],
            ['code' => 'E-105', 'name' => 'Tanvir Islam', 'initials' => 'TI', 'department' => 'Sales', 'team' => 'Growth', 'role' => 'Account Executive', 'email' => 'tanvir@nexora.local', 'status' => 'probation', 'joined_at' => '2026-09-02'],
            ['code' => 'E-106', 'name' => 'Shila Das', 'initials' => 'SD', 'department' => 'Support', 'team' => 'Team C', 'role' => 'Customer Success', 'email' => 'shila@nexora.local', 'status' => 'probation', 'joined_at' => '2026-12-01'],
            ['code' => 'E-107', 'name' => 'Imran Hossain', 'initials' => 'IH', 'department' => 'Product', 'team' => 'Team A', 'role' => 'Product Manager', 'email' => 'imran@nexora.local', 'status' => 'active', 'joined_at' => '2020-11-20'],
            ['code' => 'E-108', 'name' => 'Nasim Ahmed', 'initials' => 'NA', 'department' => 'Delivery', 'team' => 'Team B', 'role' => 'Tech Lead', 'email' => 'nasim@nexora.local', 'status' => 'active', 'joined_at' => '2021-05-12'],
            ['code' => 'E-109', 'name' => 'Nusrat Jahan', 'initials' => 'NJ', 'department' => 'Design', 'team' => 'Design', 'role' => 'UI/UX Designer', 'email' => 'nusrat@nexora.local', 'status' => 'on_leave', 'joined_at' => '2024-02-14'],
            ['code' => 'E-110', 'name' => 'Farhana Akter', 'initials' => 'FA', 'department' => 'HR & Admin', 'team' => 'People', 'role' => 'HR Manager', 'email' => 'farhana@nexora.local', 'status' => 'active', 'joined_at' => '2021-08-01'],
        ];

        $docSets = [
            ['nid' => true, 'photo' => true, 'cv' => true, 'appointment' => true, 'bank' => true, 'tin' => true, 'emergency' => true, 'certificates' => true],
            ['nid' => true, 'photo' => true, 'cv' => true, 'appointment' => true, 'bank' => true, 'tin' => false, 'emergency' => true, 'certificates' => false],
            ['nid' => true, 'photo' => true, 'cv' => true, 'appointment' => false, 'bank' => true, 'tin' => false, 'emergency' => false, 'certificates' => true],
            ['nid' => true, 'photo' => false, 'cv' => true, 'appointment' => true, 'bank' => false, 'tin' => false, 'emergency' => true, 'certificates' => false],
        ];

        $empModels = [];
        foreach ($employees as $idx => $emp) {
            $emp['phone'] = '+880 1711-' . str_pad((string) (100101 + $idx), 6, '0', STR_PAD_LEFT);
            $emp['documents'] = $docSets[$idx % count($docSets)];
            $empModels[$emp['code']] = Employee::create($emp);
        }

        $leaves = [
            ['employee_id' => $empModels['E-101']->id, 'type' => 'Annual', 'date_range' => '22 – 26 Dec', 'days' => 5, 'reason' => 'Family trip to Cox’s Bazar', 'status' => 'pending'],
            ['employee_id' => $empModels['E-102']->id, 'type' => 'Sick', 'date_range' => '30 Nov', 'days' => 1, 'reason' => 'Fever and rest', 'status' => 'pending'],
            ['employee_id' => $empModels['E-103']->id, 'type' => 'Casual', 'date_range' => '4 Dec', 'days' => 1, 'reason' => 'Personal errand', 'status' => 'pending'],
            ['employee_id' => $empModels['E-104']->id, 'type' => 'Casual', 'date_range' => '1 – 2 Dec', 'days' => 2, 'reason' => 'Family event in Sylhet', 'status' => 'pending'],
            ['employee_id' => $empModels['E-109']->id, 'type' => 'Annual', 'date_range' => '10 – 12 Dec', 'days' => 3, 'reason' => 'Scheduled vacation', 'status' => 'approved'],
            ['employee_id' => $empModels['E-105']->id, 'type' => 'Sick', 'date_range' => '18 Nov', 'days' => 1, 'reason' => 'Dental appointment', 'status' => 'approved'],
            ['employee_id' => $empModels['E-107']->id, 'type' => 'Casual', 'date_range' => '14 Nov', 'days' => 1, 'reason' => 'Bank work', 'status' => 'approved'],
            ['employee_id' => $empModels['E-108']->id, 'type' => 'Casual', 'date_range' => '25 Oct', 'days' => 1, 'reason' => 'Home maintenance', 'status' => 'rejected'],
        ];
        foreach ($leaves as $l) {
            LeaveRequest::create($l);
        }

        $today = now()->toDateString();
        $attendance = [
            ['employee_id' => $empModels['E-101']->id, 'date' => $today, 'check_in' => '09:02 AM', 'status' => 'present', 'note' => 'On time'],
            ['employee_id' => $empModels['E-102']->id, 'date' => $today, 'check_in' => '09:41 AM', 'status' => 'late', 'note' => 'Traffic at Mohakhali'],
            ['employee_id' => $empModels['E-103']->id, 'date' => $today, 'check_in' => '08:55 AM', 'status' => 'present', 'note' => 'On time'],
            ['employee_id' => $empModels['E-104']->id, 'date' => $today, 'check_in' => '09:35 AM', 'status' => 'late', 'note' => 'Late check-in'],
            ['employee_id' => $empModels['E-105']->id, 'date' => $today, 'check_in' => '09:10 AM', 'status' => 'present', 'note' => 'Client call'],
            ['employee_id' => $empModels['E-106']->id, 'date' => $today, 'check_in' => '09:00 AM', 'status' => 'present', 'note' => 'Onboarding'],
            ['employee_id' => $empModels['E-107']->id, 'date' => $today, 'check_in' => '08:50 AM', 'status' => 'present', 'note' => 'On time'],
            ['employee_id' => $empModels['E-108']->id, 'date' => $today, 'check_in' => '09:05 AM', 'status' => 'present', 'note' => 'On time'],
            ['employee_id' => $empModels['E-109']->id, 'date' => $today, 'check_in' => null, 'status' => 'on_leave', 'note' => 'Approved Annual Leave'],
            ['employee_id' => $empModels['E-110']->id, 'date' => $today, 'check_in' => '08:48 AM', 'status' => 'present', 'note' => 'On time'],
        ];
        foreach ($attendance as $a) {
            AttendanceRecord::create($a);
        }

        $deals = [
            ['company' => 'Pathao Foods', 'what' => 'Rider app maintenance', 'stage' => 'Lead', 'amount_lakh' => 4.0, 'owner_initials' => 'TI', 'next_step' => 'Call due today', 'next_color' => '#B45309'],
            ['company' => 'Daraz Seller Hub', 'what' => 'Seller analytics', 'stage' => 'Lead', 'amount_lakh' => 5.5, 'owner_initials' => 'TI', 'next_step' => null, 'next_color' => '#5B6475'],
            ['company' => 'Grameen Kalyan', 'what' => 'Clinic booking system', 'stage' => 'Contacted', 'amount_lakh' => 7.2, 'owner_initials' => 'TR', 'next_step' => 'Follow up 2 Dec', 'next_color' => '#5B6475'],
            ['company' => 'BRAC Learning', 'what' => 'LMS revamp', 'stage' => 'Proposal', 'amount_lakh' => 12.0, 'owner_initials' => 'TR', 'next_step' => 'Proposal sent 25 Nov', 'next_color' => '#5B6475'],
            ['company' => 'Aarong Wholesale', 'what' => 'B2B ordering portal', 'stage' => 'Proposal', 'amount_lakh' => 6.4, 'owner_initials' => 'TI', 'next_step' => 'Overdue follow-up', 'next_color' => '#B91C1C'],
            ['company' => 'FinEdge BD', 'what' => 'Phase 2: merchant loans', 'stage' => 'Negotiation', 'amount_lakh' => 13.5, 'owner_initials' => 'TR', 'next_step' => 'Pricing call 1 Dec', 'next_color' => '#5B6475'],
            ['company' => 'Shwapno Retail', 'what' => 'Atlas Mobile App', 'stage' => 'Won', 'amount_lakh' => 15.0, 'owner_initials' => 'TR', 'next_step' => null, 'next_color' => '#5B6475'],
            ['company' => 'Arong Crafts', 'what' => 'Website redesign', 'stage' => 'Won', 'amount_lakh' => 7.0, 'owner_initials' => 'TI', 'next_step' => null, 'next_color' => '#5B6475'],
            ['company' => 'Chaldal', 'what' => 'Warehouse dashboard', 'stage' => 'Lost', 'amount_lakh' => 3.0, 'owner_initials' => 'TI', 'next_step' => 'Reason: budget', 'next_color' => '#5B6475'],
            ['company' => 'bKash Merchant', 'what' => 'Settlement portal', 'stage' => 'Contacted', 'amount_lakh' => 9.8, 'owner_initials' => 'TR', 'next_step' => 'Demo scheduled', 'next_color' => '#4338CA'],
        ];
        foreach ($deals as $d) {
            CrmDeal::create($d);
        }

        $approvals = [
            [
                'action_code' => 'A-1042',
                'type' => 'Reassign tasks',
                'type_bg' => '#EEF0FF',
                'type_fg' => '#4338CA',
                'when_label' => '9:04 AM',
                'title' => 'Reassign 6 overdue Atlas tasks from Team B',
                'subtitle' => 'Affects 4 people · Project Atlas',
                'why' => 'Nasim and Sabbir hold 41% of Team B’s open work and 6 of their Atlas tasks are overdue. Tahmid (Team A) and Lamia (Team C) are under 60% load and have done similar work before. Expected effect: Atlas recovers about 9 of its 16 late days.',
                'plan_items' => [
                    ['t' => 'Checkout API with bKash payment', 'f' => 'Nasim', 'fl' => '11 tasks', 'to' => 'Tahmid', 'nl' => '64%', 'd' => '3 Dec'],
                    ['t' => 'Crash on Android 11 login', 'f' => 'Sabbir', 'fl' => '8 tasks', 'to' => 'Tahmid', 'nl' => '71%', 'd' => '2 Dec'],
                    ['t' => 'Order status webhooks', 'f' => 'Nasim', 'fl' => '11 tasks', 'to' => 'Lamia', 'nl' => '58%', 'd' => '4 Dec'],
                    ['t' => 'Promo code validation', 'f' => 'Sabbir', 'fl' => '8 tasks', 'to' => 'Lamia', 'nl' => '66%', 'd' => '5 Dec'],
                    ['t' => 'Delivery slot API', 'f' => 'Nasim', 'fl' => '11 tasks', 'to' => 'Tahmid', 'nl' => '78%', 'd' => '6 Dec'],
                    ['t' => 'Rider app QA checklist', 'f' => 'Sabbir', 'fl' => '8 tasks', 'to' => 'Lamia', 'nl' => '73%', 'd' => '6 Dec'],
                ],
                'changes_summary' => '6 task assignees',
                'notifies_summary' => '4 people + 2 leaders',
                'status' => 'pending',
            ],
            [
                'action_code' => 'A-1043',
                'type' => 'Deadline change',
                'type_bg' => '#FFFBEB',
                'type_fg' => '#B45309',
                'when_label' => '9:05 AM',
                'title' => 'Move “Loyalty points screen” to 6 Dec',
                'subtitle' => 'Depends on Checkout API',
                'why' => 'Checkout API is blocked on bKash sandbox credentials. Shifting the Loyalty points screen by 3 days prevents idle QA handoff.',
                'plan_items' => [
                    ['t' => 'Loyalty points screen', 'f' => '3 Dec', 'fl' => 'Due', 'to' => '6 Dec', 'nl' => 'On track', 'd' => '6 Dec'],
                ],
                'changes_summary' => '1 task due date',
                'notifies_summary' => '2 people + Imran',
                'status' => 'pending',
            ],
            [
                'action_code' => 'A-1044',
                'type' => 'Announcement',
                'type_bg' => '#F1F5F9',
                'type_fg' => '#334155',
                'when_label' => 'Yesterday',
                'title' => 'Trial 9:30 AM Monday start for Delivery',
                'subtitle' => 'Draft ready · 38 recipients',
                'why' => 'Delivery’s Monday late check-ins have risen for 3 months. A 9:30 AM Monday flex start reduces late flags without affecting sprint velocity.',
                'plan_items' => [
                    ['t' => 'Post Monday flex announcement', 'f' => 'Draft', 'fl' => 'HR', 'to' => 'Delivery (38)', 'nl' => 'Ready', 'd' => 'Monday'],
                ],
                'changes_summary' => '1 announcement',
                'notifies_summary' => '38 Delivery staff',
                'status' => 'pending',
            ],
        ];
        foreach ($approvals as $ap) {
            AiApproval::create($ap);
        }
    }
}
