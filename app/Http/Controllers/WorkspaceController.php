<?php

namespace App\Http\Controllers;

use App\Models\AiApproval;
use App\Models\AiMessage;
use App\Models\AttendanceRecord;
use App\Models\CrmDeal;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    public function projects()
    {
        $projects = [
            ['name' => 'Project Atlas (Shwapno)', 'lead' => 'Nasim Ahmed', 'team' => 'Team B', 'progress' => 74, 'due' => '18 Dec', 'status' => 'At risk', 'bg' => '#FEF2F2', 'fg' => '#B91C1C'],
            ['name' => 'BRAC Learning LMS Revamp', 'lead' => 'Tahmid Chowdhury', 'team' => 'Team A', 'progress' => 88, 'due' => '22 Dec', 'status' => 'On track', 'bg' => '#ECFDF5', 'fg' => '#047857'],
            ['name' => 'bKash Merchant Settlement', 'lead' => 'Sabbir Rahman', 'team' => 'Team B', 'progress' => 62, 'due' => '28 Dec', 'status' => 'On track', 'bg' => '#ECFDF5', 'fg' => '#047857'],
            ['name' => 'Aarong B2B Ordering Portal', 'lead' => 'Nusrat Jahan', 'team' => 'Design', 'progress' => 45, 'due' => '5 Jan', 'status' => 'In progress', 'bg' => '#EEF0FF', 'fg' => '#4338CA'],
            ['name' => 'Internal HR & Payroll v2', 'lead' => 'Farhana Akter', 'team' => 'HR & Admin', 'progress' => 92, 'due' => '15 Dec', 'status' => 'Review', 'bg' => '#FFFBEB', 'fg' => '#B45309'],
        ];

        return view('pages.projects', compact('projects'));
    }

    public function tasks()
    {
        $tasks = [
            ['title' => 'Checkout API with bKash payment', 'project' => 'Project Atlas', 'assignee' => 'Nasim Ahmed', 'priority' => 'High', 'due' => '3 Dec', 'status' => 'Overdue'],
            ['title' => 'Crash on Android 11 login', 'project' => 'Project Atlas', 'assignee' => 'Sabbir Rahman', 'priority' => 'High', 'due' => '2 Dec', 'status' => 'Overdue'],
            ['title' => 'Order status webhooks', 'project' => 'Project Atlas', 'assignee' => 'Lamia Sultana', 'priority' => 'Medium', 'due' => '4 Dec', 'status' => 'In progress'],
            ['title' => 'Promo code validation', 'project' => 'Project Atlas', 'assignee' => 'Tahmid Chowdhury', 'priority' => 'Medium', 'due' => '5 Dec', 'status' => 'In progress'],
            ['title' => 'LMS course player UI', 'project' => 'BRAC Learning', 'assignee' => 'Nusrat Jahan', 'priority' => 'Low', 'due' => '12 Dec', 'status' => 'Review'],
            ['title' => 'Attendance export CSV', 'project' => 'Internal HR v2', 'assignee' => 'Ruma Begum', 'priority' => 'Low', 'due' => '14 Dec', 'status' => 'Done'],
        ];

        return view('pages.tasks', compact('tasks'));
    }

    public function calendar()
    {
        $events = [
            ['day' => 'Mon 1 Dec', 'time' => '10:00 AM', 'title' => 'Weekly Delivery Sync', 'tag' => 'Team B'],
            ['day' => 'Tue 2 Dec', 'time' => '02:30 PM', 'title' => 'Tanvir Islam Probation Review', 'tag' => 'HR'],
            ['day' => 'Wed 3 Dec', 'time' => '11:00 AM', 'title' => 'Shwapno Atlas Demo', 'tag' => 'Client'],
            ['day' => 'Thu 4 Dec', 'time' => '04:00 PM', 'title' => 'Architecture & Security Review', 'tag' => 'Engineering'],
            ['day' => 'Sun 7 Dec', 'time' => '09:30 AM', 'title' => 'Sprint Planning — December', 'tag' => 'All Teams'],
        ];

        return view('pages.calendar', compact('events'));
    }

    public function meetings()
    {
        $meetings = [
            ['title' => 'Daily Standup — Team B', 'time' => '10:00 AM – 10:15 AM', 'host' => 'Nasim Ahmed', 'attendees' => '8 people', 'status' => 'Completed'],
            ['title' => 'FinEdge BD Pricing Call', 'time' => '02:00 PM – 02:45 PM', 'host' => 'Tanvir Islam', 'attendees' => '4 people', 'status' => 'Upcoming'],
            ['title' => 'HR Policy & Leave Review', 'time' => '04:00 PM – 04:30 PM', 'host' => 'Farhana Akter', 'attendees' => '3 people', 'status' => 'Upcoming'],
            ['title' => 'Atlas QA Sign-off', 'time' => '05:00 PM – 05:30 PM', 'host' => 'Ruma Begum', 'attendees' => '5 people', 'status' => 'Scheduled'],
        ];

        return view('pages.meetings', compact('meetings'));
    }

    public function teams()
    {
        $teams = Employee::all()->groupBy('team');
        return view('pages.teams', compact('teams'));
    }

    public function kpi()
    {
        $kpis = [
            ['team' => 'Team A (Product)', 'lead' => 'Tahmid Chowdhury', 'delivery' => '91%', 'kpi' => '88%', 'status' => 'On target'],
            ['team' => 'Team B (Delivery)', 'lead' => 'Nasim Ahmed', 'delivery' => '58%', 'kpi' => '64%', 'status' => 'Needs attention'],
            ['team' => 'Team C (Support)', 'lead' => 'Lamia Sultana', 'delivery' => '94%', 'kpi' => '91%', 'status' => 'Exceeding'],
            ['team' => 'Sales & Growth', 'lead' => 'Tanvir Islam', 'delivery' => '82%', 'kpi' => '79%', 'status' => 'On target'],
            ['team' => 'Design', 'lead' => 'Nusrat Jahan', 'delivery' => '89%', 'kpi' => '86%', 'status' => 'On target'],
        ];

        return view('pages.kpi', compact('kpis'));
    }

    public function assistant()
    {
        $messages = AiMessage::orderBy('id')->get();
        return view('ai.assistant', compact('messages'));
    }

    public function sendAssistantMessage(Request $request)
    {
        $data = $request->validate(['message' => 'required|string|max:2000']);
        $prompt = trim($data['message']);

        AiMessage::create(['role' => 'user', 'content' => $prompt]);

        $empCount = Employee::count();
        $pendingLeave = LeaveRequest::where('status', 'pending')->count();
        $pipeline = number_format(CrmDeal::whereNotIn('stage', ['Won', 'Lost'])->sum('amount_lakh'), 1);
        $won = number_format(CrmDeal::where('stage', 'Won')->sum('amount_lakh'), 1);
        $pendingAi = AiApproval::where('status', 'pending')->count();
        $lateCount = AttendanceRecord::where('status', 'late')->count();

        $lower = mb_strtolower($prompt);
        $isReport = str_contains($lower, 'report') || str_contains($lower, 'pdf') || str_contains($lower, 'doc') || str_contains($lower, 'রিপোর্ট') || str_contains($lower, 'সারাংশ');

        $reportHtml = null;
        $matchedEmployee = Employee::all()->first(fn ($e) => str_contains($lower, mb_strtolower(explode(' ', $e->name)[0])));

        if ($isReport) {
            $reply = "আপনার অনুরোধ অনুযায়ী লাইভ ডাটাবেস থেকে NEXORA AI Executive Report তৈরি করা হয়েছে। নিচে সারসংক্ষেপ দেওয়া হলো এবং আপনি এটি PDF হিসেবে সেভ করতে পারবেন।";
            $reportHtml = "<div style='margin-top:10px;padding:12px;border:1px solid #E6E8EE;border-radius:10px;background:#FAFBFC;font-size:13px'>"
                . "<strong>📊 NEXORA AI — Live Executive Report</strong><br>"
                . "• Total Employees: <strong>{$empCount}</strong> (Late today: {$lateCount})<br>"
                . "• Pending Leave Requests: <strong>{$pendingLeave}</strong><br>"
                . "• Open CRM Pipeline: <strong>৳ {$pipeline} L</strong> (Won: ৳ {$won} L)<br>"
                . "• Pending AI Approvals: <strong>{$pendingAi}</strong>"
                . "</div>";
        } elseif ($matchedEmployee) {
            $att = AttendanceRecord::where('employee_id', $matchedEmployee->id)->latest('date')->first();
            $inTime = $att?->check_in ?? 'Not checked in';
            $st = $att ? ucfirst(str_replace('_', ' ', $att->status)) : 'No record';
            $reply = "{$matchedEmployee->name} ({$matchedEmployee->department}) — আজকের স্ট্যাটাস: {$st}, Check-in: {$inTime}।";
        } elseif (str_contains($lower, 'late') || str_contains($lower, 'missing') || str_contains($lower, 'office') || str_contains($lower, 'attendance') || str_contains($lower, 'intime')) {
            $records = AttendanceRecord::with('employee')->get();
            $present = $records->where('status', 'present')->count();
            $lateNames = $records->where('status', 'late')->map(fn ($r) => $r->employee->name . ' (' . $r->check_in . ')')->implode(', ');
            $leaveNames = $records->where('status', 'on_leave')->map(fn ($r) => $r->employee->name)->implode(', ');
            $reply = "আজকের উপস্থিতি: {$present} জন Present, {$lateCount} জন Late" . ($lateNames ? " ({$lateNames})" : '') . ", এবং ছুটিতে আছেন: " . ($leaveNames ?: 'কেউ না') . "।";
        } elseif (str_contains($lower, 'leave') || str_contains($lower, 'ছুটি')) {
            $pendingNames = LeaveRequest::with('employee')->where('status', 'pending')->get()->map(fn ($l) => $l->employee->name . ' (' . $l->date_range . ')')->implode(', ');
            $reply = "বর্তমানে {$pendingLeave}টি পেন্ডিং লিভ রিকোয়েস্ট আছে: " . ($pendingNames ?: 'কোনো পেন্ডিং রিকোয়েস্ট নেই') . "।";
        } elseif (str_contains($lower, 'crm') || str_contains($lower, 'deal') || str_contains($lower, 'pipeline') || str_contains($lower, 'sales')) {
            $reply = "বর্তমান CRM পাইপলাইন: ওপেন ডিল ৳ {$pipeline} L এবং Won ডিল ৳ {$won} L।";
        } else {
            $reply = "লাইভ ডাটাবেস অনুযায়ী বর্তমানে {$empCount} জন এমপ্লয়ি, {$pendingLeave}টি পেন্ডিং লিভ, ৳ {$pipeline} L ওপেন CRM পাইপলাইন এবং {$pendingAi}টি AI অ্যাপ্রুভাল পেন্ডিং আছে।";
        }

        $aiMsg = AiMessage::create([
            'role' => 'assistant',
            'content' => $reply,
            'report_html' => $reportHtml,
        ]);

        return response()->json(['message' => $aiMsg]);
    }

    public function clearAssistant()
    {
        AiMessage::truncate();
        return redirect()->route('ai.assistant');
    }

    public function printReport()
    {
        return view('ai.report', [
            'empCount' => Employee::count(),
            'lateCount' => AttendanceRecord::where('status', 'late')->count(),
            'pendingLeave' => LeaveRequest::where('status', 'pending')->count(),
            'pipeline' => number_format(CrmDeal::whereNotIn('stage', ['Won', 'Lost'])->sum('amount_lakh'), 1),
            'won' => number_format(CrmDeal::where('stage', 'Won')->sum('amount_lakh'), 1),
            'pendingAi' => AiApproval::where('status', 'pending')->count(),
            'departments' => Employee::selectRaw('department, count(*) as total')->groupBy('department')->get(),
        ]);
    }

    public function announcements()
    {
        $announcements = [
            ['title' => 'Trial 9:30 AM Monday flex start for Delivery', 'author' => 'Farhana Akter (HR)', 'date' => 'Today, 9:15 AM', 'body' => 'Starting next Monday, Delivery team members may check in up to 9:30 AM without late flags.'],
            ['title' => 'Victory Day (16 Dec) Office Holiday', 'author' => 'HR & Admin', 'date' => 'Yesterday', 'body' => 'Meghna Digital Ltd. will remain closed on 16 December for Victory Day.'],
            ['title' => 'Project Atlas Milestone 3 Demo', 'author' => 'Imran Hossain', 'date' => '28 Nov', 'body' => 'Client demo with Shwapno Retail is confirmed for 3 Dec at 11:00 AM.'],
        ];

        return view('pages.announcements', compact('announcements'));
    }

    public function notifications()
    {
        $notifications = [
            ['title' => 'NEXORA AI proposed Action A-1042', 'time' => '10 mins ago', 'unread' => true],
            ['title' => 'Sabbir Rahman requested 2 days Casual leave', 'time' => '1 hour ago', 'unread' => true],
            ['title' => 'Ruma Begum requested 1 day Sick leave', 'time' => '2 hours ago', 'unread' => true],
            ['title' => 'Aarong Wholesale follow-up is overdue', 'time' => 'Yesterday', 'unread' => false],
            ['title' => 'Shila Das joined Support (Team C)', 'time' => '1 Dec', 'unread' => false],
        ];

        return view('pages.notifications', compact('notifications'));
    }

    public function departments()
    {
        $departments = Employee::selectRaw('department, count(*) as total')->groupBy('department')->get();
        return view('pages.departments', compact('departments'));
    }

    public function auditLog()
    {
        $logs = [
            ['time' => '10:44 AM', 'actor' => 'Md. Abdullah', 'action' => 'Logged in as Super Admin', 'target' => 'Auth'],
            ['time' => '09:12 AM', 'actor' => 'NEXORA AI', 'action' => 'Proposed Action A-1042 (6 task reassignments)', 'target' => 'AI Approvals'],
            ['time' => '09:04 AM', 'actor' => 'Farhana Akter', 'action' => 'Approved leave for Nusrat Jahan (3 days)', 'target' => 'Leave'],
            ['time' => 'Yesterday', 'actor' => 'Nasim Ahmed', 'action' => 'Moved Checkout API to Review', 'target' => 'Project Atlas'],
            ['time' => 'Yesterday', 'actor' => 'Tanvir Islam', 'action' => 'Added deal FinEdge BD (৳ 13.5 L)', 'target' => 'CRM'],
        ];

        return view('pages.audit_log', compact('logs'));
    }

    public function settings()
    {
        return view('pages.settings');
    }

    public function aiInsights()
    {
        $insights = [
            ['title' => 'Delivery Monday Late Pattern', 'impact' => 'High', 'detail' => 'Late check-ins in Team B increased 18% on Mondays over 90 days.'],
            ['title' => 'Project Atlas Schedule Risk', 'impact' => 'High', 'detail' => '6 overdue tasks are concentrated on 2 engineers. Rebalancing recovers ~9 days.'],
            ['title' => 'Leave Burnout Alert', 'impact' => 'Medium', 'detail' => 'Nasim Ahmed has not taken leave since August.'],
        ];

        return view('ai.insights', compact('insights'));
    }

    public function projectDetail(int $id = 1)
    {
        return view('pages.project_detail', ['id' => $id]);
    }

    public function landing()
    {
        return view('pages.landing');
    }
}
