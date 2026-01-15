<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $r)
    {
        $date = $r->input('date', now()->toDateString());

        $employees = Employee::with(['position'])->orderBy('name')->get();

        // map attendance by employee_id for that date
        $attendanceMap = Attendance::whereDate('date', $date)->get()->keyBy('employee_id');

        return view('admin.attendances.index', compact('date','employees','attendanceMap'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'employee_id'=>'required|exists:employees,id',
            'date'=>'required|date',
            'check_in'=>'nullable',
            'check_out'=>'nullable',
            'status'=>'required|in:Present,Late,Permission', // PDF :contentReference[oaicite:15]{index=15}
        ]);

        Attendance::updateOrCreate(
            ['employee_id'=>$data['employee_id'], 'date'=>$data['date']],
            $data
        );

        return back()->with('success','Attendance saved');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return back()->with('success','Attendance deleted');
    }
}
