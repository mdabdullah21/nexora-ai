<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NexoraController extends Controller
{
    public function dashboard()
    {
        $stats = [
            ['l' => 'Headcount', 'v' => '248', 'n' => '+6 this month', 'c' => '#0F172A'],
            ['l' => 'Present today', 'v' => '89%', 'n' => '221 people', 'c' => '#047857'],
            ['l' => 'On leave today', 'v' => '9', 'n' => 'All approved', 'c' => '#4338CA'],
            ['l' => 'Pending leave', 'v' => '4', 'n' => 'Oldest: 2 days', 'c' => '#B45309'],
            ['l' => 'Probation ending', 'v' => '3', 'n' => 'Reviews due this week', 'c' => '#0F172A'],
        ];

        $leave = [
            ['i' => 'TC', 'n' => 'Tahmid Chowdhury', 't' => 'Team A', 'd' => '22 – 26 Dec · 5 days', 'type' => 'Annual'],
            ['i' => 'RB', 'n' => 'Ruma Begum', 't' => 'Team B', 'd' => '30 Nov · 1 day', 'type' => 'Sick'],
            ['i' => 'LS', 'n' => 'Lamia Sultana', 't' => 'Team C', 'd' => '4 Dec · 1 day', 'type' => 'Casual'],
            ['i' => 'SR', 'n' => 'Sabbir Rahman', 't' => 'Team B', 'd' => '1 – 2 Dec · 2 days', 'type' => 'Casual'],
        ];

        $departments = [
            ['n' => 'Product', 'v' => 42, 'w' => 100],
            ['n' => 'Delivery', 'v' => 38, 'w' => 90],
            ['n' => 'Support', 'v' => 36, 'w' => 86],
            ['n' => 'Sales', 'v' => 29, 'w' => 69],
            ['n' => 'Design', 'v' => 18, 'w' => 43],
            ['n' => 'HR & Admin', 'v' => 14, 'w' => 33],
        ];

        return view('dashboard.hr', compact('stats', 'leave', 'departments'));
    }

    public function crm()
    {
        $columns = [
            ['n' => 'Lead', 'dot' => '#94A3B8', 'sum' => '৳ 9.5 L', 'deals' => [
                ['co' => 'Pathao Foods', 'what' => 'Rider app maintenance', 'v' => '৳ 4.0 L', 'o' => 'TI', 'next' => 'Call due today', 'nc' => '#B45309'],
                ['co' => 'Daraz Seller Hub', 'what' => 'Seller analytics', 'v' => '৳ 5.5 L', 'o' => 'TI', 'next' => null, 'nc' => ''],
            ]],
            ['n' => 'Contacted', 'dot' => '#0EA5E9', 'sum' => '৳ 7.2 L', 'deals' => [
                ['co' => 'Grameen Kalyan', 'what' => 'Clinic booking system', 'v' => '৳ 7.2 L', 'o' => 'TR', 'next' => 'Follow up 2 Dec', 'nc' => '#5B6475'],
            ]],
            ['n' => 'Proposal', 'dot' => '#4F46E5', 'sum' => '৳ 18.4 L', 'deals' => [
                ['co' => 'BRAC Learning', 'what' => 'LMS revamp', 'v' => '৳ 12.0 L', 'o' => 'TR', 'next' => 'Proposal sent 25 Nov', 'nc' => '#5B6475'],
                ['co' => 'Aarong Wholesale', 'what' => 'B2B ordering portal', 'v' => '৳ 6.4 L', 'o' => 'TI', 'next' => 'Overdue follow-up', 'nc' => '#B91C1C'],
            ]],
            ['n' => 'Negotiation', 'dot' => '#7C3AED', 'sum' => '৳ 13.5 L', 'deals' => [
                ['co' => 'FinEdge BD', 'what' => 'Phase 2: merchant loans', 'v' => '৳ 13.5 L', 'o' => 'TR', 'next' => 'Pricing call 1 Dec', 'nc' => '#5B6475'],
            ]],
            ['n' => 'Won', 'dot' => '#059669', 'sum' => '৳ 22.0 L', 'deals' => [
                ['co' => 'Shwapno Retail', 'what' => 'Atlas Mobile App', 'v' => '৳ 15.0 L', 'o' => 'TR', 'next' => null, 'nc' => ''],
                ['co' => 'Arong Crafts', 'what' => 'Website redesign', 'v' => '৳ 7.0 L', 'o' => 'TI', 'next' => null, 'nc' => ''],
            ]],
            ['n' => 'Lost', 'dot' => '#DC2626', 'sum' => '৳ 3.0 L', 'deals' => [
                ['co' => 'Chaldal', 'what' => 'Warehouse dashboard', 'v' => '৳ 3.0 L', 'o' => 'TI', 'next' => 'Reason: budget', 'nc' => '#5B6475'],
            ]],
        ];

        return view('crm.index', compact('columns'));
    }

    public function approvals(Request $request)
    {
        $status = $request->session()->get('approval_status', 'pending');

        $plan = [
            ['t' => 'Checkout API with bKash payment', 'f' => 'Nasim', 'fl' => '11 tasks', 'to' => 'Tahmid', 'nl' => '64%', 'd' => '3 Dec'],
            ['t' => 'Crash on Android 11 login', 'f' => 'Sabbir', 'fl' => '8 tasks', 'to' => 'Tahmid', 'nl' => '71%', 'd' => '2 Dec'],
            ['t' => 'Order status webhooks', 'f' => 'Nasim', 'fl' => '11 tasks', 'to' => 'Lamia', 'nl' => '58%', 'd' => '4 Dec'],
            ['t' => 'Promo code validation', 'f' => 'Sabbir', 'fl' => '8 tasks', 'to' => 'Lamia', 'nl' => '66%', 'd' => '5 Dec'],
        ];

        return view('ai.approvals', compact('status', 'plan'));
    }

    public function updateApproval(Request $request)
    {
        $action = $request->input('action', 'pending');
        if (in_array($action, ['approved', 'rejected', 'pending'], true)) {
            $request->session()->put('approval_status', $action);
        }

        return redirect()->route('ai.approvals');
    }

    public function module(string $section)
    {
        $titles = [
            'employees' => 'Employees',
            'attendance' => 'Attendance',
            'leave' => 'Leave Requests',
            'reports' => 'Reports',
        ];

        return view('pages.module', [
            'active' => $section,
            'title' => $titles[$section] ?? ucfirst($section),
        ]);
    }
}
