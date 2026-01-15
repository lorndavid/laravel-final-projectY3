<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(){
        $employees = Employee::with('position')->latest()->paginate(15);
        return view('admin.employees.index', compact('employees'));
    }

    public function create(){
        $positions = Position::orderBy('name')->get();
        return view('admin.employees.form', ['employee'=>new Employee(), 'positions'=>$positions]);
    }

    public function store(Request $r){
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'position_id'=>'required|exists:positions,id',
            'phone'=>'nullable|string|max:50',
            'email'=>'nullable|email|max:255',
            'start_date'=>'nullable|date',
        ]);
        Employee::create($data);
        return redirect()->route('admin.employees.index')->with('success','Employee created');
    }

    public function edit(Employee $employee){
        $positions = Position::orderBy('name')->get();
        return view('admin.employees.form', compact('employee','positions'));
    }

    public function update(Request $r, Employee $employee){
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'position_id'=>'required|exists:positions,id',
            'phone'=>'nullable|string|max:50',
            'email'=>'nullable|email|max:255',
            'start_date'=>'nullable|date',
        ]);
        $employee->update($data);
        return redirect()->route('admin.employees.index')->with('success','Employee updated');
    }

    public function destroy(Employee $employee){
        $employee->delete();
        return back()->with('success','Employee deleted');
    }
}
