<?php

namespace App\Http\Controllers;

use App\Models\AiApproval;
use App\Models\AttendanceRecord;
use App\Models\CrmDeal;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class NexoraController extends Controller
{
    public function dashboard(Request $request)
    {
        $role = $request->query('role', 'hr');
        $headcount = Employee::count();
        $presentCount = AttendanceRecord::whereIn('status', ['present', 'late'])->count();
        $lateCount = AttendanceRecord::where('status', 'late')->count();
        $onLeaveCount = AttendanceRecord::where('status', 'on_leave')->count();
        $absentCount = AttendanceRecord::where('status', 'absent')->count();
        $pendingLeaveCount = LeaveRequest::where('status', 'pending')->count();
        $probationCount = Employee::where('status', 'probation')->count();
        $presentPct = $headcount > 0 ? round(($presentCount / $headcount) * 100) : 0;

        $roleMeta = match ($role) {
            'lead' => [
                'subtitle' => 'Team Leader · Team B (Delivery)',
                'greeting' => 'Team B today — Nasim',
                'briefing_title' => 'Team B AI Alert',
                'briefing_text' => 'Team KPI is 16 points under target (64%). On-time delivery is 58%. NEXORA AI prepared a plan to rebalance 6 overdue Atlas tasks.',
                'stats' => [
                    ['l' => 'Present today', 'v' => '33 / 38', 'n' => '2 late · 2 on leave', 'c' => '#0F172A'],
                    ['l' => 'Open tasks', 'v' => '23', 'n' => '9 overdue', 'c' => '#B91C1C'],
                    ['l' => 'Done this week', 'v' => '18', 'n' => 'Target 25', 'c' => '#047857'],
                    ['l' => 'On-time delivery', 'v' => '58%', 'n' => 'Company avg 81%', 'c' => '#B45309'],
                    ['l' => 'Team KPI', 'v' => '64%', 'n' => '16 pts under target', 'c' => '#4338CA'],
                ],
            ],
            'ops' => [
                'subtitle' => 'Operations & Business · Meghna Digital Ltd.',
                'greeting' => 'Operations overview — Tanvir',
                'briefing_title' => 'Operations Briefing',
                'briefing_text' => 'Open CRM pipeline stands at ৳ 48.6 L across 14 deals. Aarong Wholesale follow-up is overdue and FinEdge BD pricing call is due.',
                'stats' => [
                    ['l' => 'Open pipeline', 'v' => '৳ ' . number_format(CrmDeal::whereNotIn('stage', ['Won', 'Lost'])->sum('amount_lakh'), 1) . ' L', 'n' => CrmDeal::whereNotIn('stage', ['Won', 'Lost'])->count() . ' active deals', 'c' => '#4338CA'],
                    ['l' => 'Won this quarter', 'v' => '৳ ' . number_format(CrmDeal::where('stage', 'Won')->sum('amount_lakh'), 1) . ' L', 'n' => CrmDeal::where('stage', 'Won')->count() . ' deals closed', 'c' => '#047857'],
                    ['l' => 'Active projects', 'v' => '5', 'n' => '1 at risk (Atlas)', 'c' => '#B45309'],
                    ['l' => 'AI Approvals', 'v' => (string) AiApproval::where('status', 'pending')->count(), 'n' => 'Waiting for review', 'c' => '#0F172A'],
                    ['l' => 'Win rate', 'v' => '38%', 'n' => 'Last 90 days', 'c' => '#047857'],
                ],
            ],
            'employee' => [
                'subtitle' => 'Employee Workspace · Product (Team A)',
                'greeting' => 'Good morning, Tahmid',
                'briefing_title' => 'My Weekly Summary',
                'briefing_text' => 'You completed 5 of 7 tasks on time this week (86% KPI). Two Atlas tasks are due today. Nusrat is on leave until 12 Dec.',
                'stats' => [
                    ['l' => 'Tasks done', 'v' => '5 / 7', 'n' => '2 due today', 'c' => '#4338CA'],
                    ['l' => 'My KPI', 'v' => '86%', 'n' => '+4% vs last month', 'c' => '#047857'],
                    ['l' => 'Check-in today', 'v' => '09:02 AM', 'n' => 'On time', 'c' => '#047857'],
                    ['l' => 'Leave balance', 'v' => '18 days', 'n' => '6 Casual · 12 Sick', 'c' => '#0F172A'],
                    ['l' => 'Meetings today', 'v' => '2', 'n' => 'Next at 2:00 PM', 'c' => '#B45309'],
                ],
            ],
            default => [
                'subtitle' => 'HR Manager · ' . now()->format('l, j F'),
                'greeting' => 'Good morning, Farhana',
                'briefing_title' => 'HR briefing',
                'briefing_text' => "Delivery’s late check-ins have risen for 3 months, mostly on Mondays. {$probationCount} probation reviews are due this week and Nasim Ahmed hasn’t taken leave since August.",
                'stats' => [
                    ['l' => 'Headcount', 'v' => (string) $headcount, 'n' => '+2 this month', 'c' => '#0F172A'],
                    ['l' => 'Present today', 'v' => $presentPct . '%', 'n' => $presentCount . ' people', 'c' => '#047857'],
                    ['l' => 'On leave today', 'v' => (string) $onLeaveCount, 'n' => 'Approved leave', 'c' => '#4338CA'],
                    ['l' => 'Pending leave', 'v' => (string) $pendingLeaveCount, 'n' => 'Waiting for HR', 'c' => '#B45309'],
                    ['l' => 'Probation ending', 'v' => (string) $probationCount, 'n' => 'Reviews due this week', 'c' => '#0F172A'],
                ],
            ],
        };

        $stats = $roleMeta['stats'];

        $leave = LeaveRequest::with('employee')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $deptCounts = Employee::selectRaw('department, count(*) as total')
            ->groupBy('department')
            ->orderByDesc('total')
            ->get();
        $maxDept = max(1, $deptCounts->max('total') ?? 1);

        $departments = $deptCounts->map(fn ($d) => [
            'n' => $d->department,
            'v' => $d->total,
            'w' => (int) round(($d->total / $maxDept) * 100),
        ]);

        $people = [
            ['tag' => 'Probation', 'n' => 'Tanvir Islam', 'd' => 'Review due 2 Dec · Sales', 'bg' => '#EEF0FF', 'fg' => '#4338CA'],
            ['tag' => 'Joining', 'n' => 'Shila Das', 'd' => 'Starts 1 Dec · Support', 'bg' => '#ECFDF5', 'fg' => '#047857'],
            ['tag' => 'Anniversary', 'n' => 'Imran Hossain', 'd' => '6 years on 20 Nov', 'bg' => '#FFFBEB', 'fg' => '#B45309'],
            ['tag' => 'No leave', 'n' => 'Nasim Ahmed', 'd' => 'Last leave: August', 'bg' => '#FEF2F2', 'fg' => '#B91C1C'],
        ];

        return view('dashboard.hr', compact(
            'role',
            'roleMeta',
            'stats',
            'leave',
            'departments',
            'people',
            'presentCount',
            'lateCount',
            'onLeaveCount',
            'absentCount'
        ));
    }

    public function crm()
    {
        $stages = [
            'Lead' => '#94A3B8',
            'Contacted' => '#0EA5E9',
            'Proposal' => '#4F46E5',
            'Negotiation' => '#7C3AED',
            'Won' => '#059669',
            'Lost' => '#DC2626',
        ];

        $allDeals = CrmDeal::latest()->get();
        $columns = collect($stages)->map(function ($dot, $stage) use ($allDeals) {
            $deals = $allDeals->where('stage', $stage)->values();
            $sum = $deals->sum('amount_lakh');
            return [
                'n' => $stage,
                'dot' => $dot,
                'sum' => '৳ ' . number_format($sum, 1) . ' L',
                'deals' => $deals,
            ];
        })->values();

        $openPipeline = $allDeals->whereNotIn('stage', ['Won', 'Lost'])->sum('amount_lakh');
        $openCount = $allDeals->whereNotIn('stage', ['Won', 'Lost'])->count();
        $wonSum = $allDeals->where('stage', 'Won')->sum('amount_lakh');
        $wonCount = $allDeals->where('stage', 'Won')->count();

        return view('crm.index', compact('columns', 'openPipeline', 'openCount', 'wonSum', 'wonCount'));
    }

    public function storeDeal(Request $request)
    {
        $data = $request->validate([
            'company' => 'required|string|max:120',
            'what' => 'required|string|max:160',
            'stage' => 'required|in:Lead,Contacted,Proposal,Negotiation,Won,Lost',
            'amount_lakh' => 'required|numeric|min:0.1',
            'owner_initials' => 'nullable|string|max:4',
            'next_step' => 'nullable|string|max:120',
        ]);

        $data['owner_initials'] = strtoupper($data['owner_initials'] ?: 'TR');
        CrmDeal::create($data);

        return redirect()->route('crm.index')->with('success', 'New deal added to ' . $data['stage'] . '.');
    }

    public function approvals(Request $request)
    {
        $queue = AiApproval::orderBy('id')->get();
        $selectedId = (int) $request->query('id', $queue->first()?->id ?? 0);
        $selected = $queue->firstWhere('id', $selectedId) ?? $queue->first();
        $waitingCount = $queue->where('status', 'pending')->count();

        return view('ai.approvals', compact('queue', 'selected', 'waitingCount'));
    }

    public function updateApproval(Request $request, AiApproval $approval)
    {
        $action = $request->input('action', 'pending');
        if (in_array($action, ['approved', 'rejected', 'pending'], true)) {
            $approval->update(['status' => $action]);
        }

        return redirect()->route('ai.approvals', ['id' => $approval->id]);
    }

    public function employees()
    {
        $employees = Employee::orderBy('code')->get();
        return view('pages.employees', compact('employees'));
    }

    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'department' => 'required|string|max:60',
            'team' => 'nullable|string|max:60',
            'role' => 'required|string|max:80',
            'email' => 'required|email|unique:employees,email',
        ]);

        $parts = preg_split('/\s+/', trim($data['name']));
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
        $nextNum = 101 + Employee::count();

        Employee::create([
            'code' => 'E-' . $nextNum,
            'name' => $data['name'],
            'initials' => $initials ?: 'NX',
            'department' => $data['department'],
            'team' => $data['team'] ?: 'Team A',
            'role' => $data['role'],
            'email' => $data['email'],
            'status' => 'active',
            'joined_at' => now()->toDateString(),
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee added.');
    }

    public function showEmployee(Employee $employee)
    {
        $requiredDocs = Employee::requiredDocuments();
        $docs = $employee->documents ?? [];

        return view('pages.employee_profile', compact('employee', 'requiredDocs', 'docs'));
    }

    public function updateEmployeeDocuments(Request $request, Employee $employee)
    {
        $requiredDocs = Employee::requiredDocuments();
        $submitted = $request->input('docs', []);
        $updated = [];
        foreach (array_keys($requiredDocs) as $key) {
            $updated[$key] = in_array($key, $submitted, true);
        }

        $employee->update(['documents' => $updated]);

        return back()->with('success', 'Employee document checklist updated.');
    }

    public function uploadEmployeeDocument(Request $request, Employee $employee, string $docKey)
    {
        $requiredDocs = Employee::requiredDocuments();
        abort_unless(array_key_exists($docKey, $requiredDocs), 404);

        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        $path = $request->file('file')->store("employee_docs/{$employee->id}", 'public');
        $docs = $employee->documents ?? [];
        $docs[$docKey] = $path;
        $employee->update(['documents' => $docs]);

        return back()->with('success', $requiredDocs[$docKey] . ' uploaded successfully.');
    }

    public function viewEmployeeDocument(Employee $employee, string $docKey)
    {
        $docs = $employee->documents ?? [];
        $val = $docs[$docKey] ?? null;

        if (is_string($val) && file_exists(storage_path('app/public/' . $val))) {
            return response()->file(storage_path('app/public/' . $val));
        }

        abort(404, 'Document file not uploaded yet.');
    }

    public function attendance()
    {
        $records = AttendanceRecord::with('employee')->orderBy('id')->get();
        return view('pages.attendance', compact('records'));
    }

    public function leave()
    {
        $leaves = LeaveRequest::with('employee')->latest()->get();
        $employees = Employee::orderBy('name')->get();
        return view('pages.leave', compact('leaves', 'employees'));
    }

    public function updateLeave(Request $request, LeaveRequest $leave)
    {
        $status = $request->input('status');
        if (in_array($status, ['approved', 'rejected', 'pending'], true)) {
            $leave->update(['status' => $status]);
        }
        return back()->with('success', 'Leave request updated.');
    }

    public function reports()
    {
        $totalEmployees = Employee::count();
        $totalDeals = CrmDeal::count();
        $pipelineValue = CrmDeal::whereNotIn('stage', ['Lost'])->sum('amount_lakh');
        $pendingApprovals = AiApproval::where('status', 'pending')->count();
        $deptCounts = Employee::selectRaw('department, count(*) as total')->groupBy('department')->get();

        return view('pages.reports', compact('totalEmployees', 'totalDeals', 'pipelineValue', 'pendingApprovals', 'deptCounts'));
    }
}
