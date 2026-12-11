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
    public function dashboard()
    {
        $headcount = Employee::count();
        $presentCount = AttendanceRecord::whereIn('status', ['present', 'late'])->count();
        $lateCount = AttendanceRecord::where('status', 'late')->count();
        $onLeaveCount = AttendanceRecord::where('status', 'on_leave')->count();
        $absentCount = AttendanceRecord::where('status', 'absent')->count();
        $pendingLeaveCount = LeaveRequest::where('status', 'pending')->count();
        $probationCount = Employee::where('status', 'probation')->count();
        $presentPct = $headcount > 0 ? round(($presentCount / $headcount) * 100) : 0;

        $stats = [
            ['l' => 'Headcount', 'v' => (string) $headcount, 'n' => '+2 this month', 'c' => '#0F172A'],
            ['l' => 'Present today', 'v' => $presentPct . '%', 'n' => $presentCount . ' people', 'c' => '#047857'],
            ['l' => 'On leave today', 'v' => (string) $onLeaveCount, 'n' => 'Approved leave', 'c' => '#4338CA'],
            ['l' => 'Pending leave', 'v' => (string) $pendingLeaveCount, 'n' => 'Waiting for HR', 'c' => '#B45309'],
            ['l' => 'Probation ending', 'v' => (string) $probationCount, 'n' => 'Reviews due this week', 'c' => '#0F172A'],
        ];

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
