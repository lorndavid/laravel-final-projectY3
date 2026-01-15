<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(){
        $customers = Customer::latest()->paginate(15);
        return view('admin.members.index', compact('customers'));
    }

    public function create(){
        return view('admin.members.form', ['customer'=>new Customer()]);
    }

    public function store(Request $r){
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'phone'=>'nullable|string|max:50',
            'email'=>'nullable|email|max:255',
            'address'=>'nullable|string|max:255',
        ]);
        Customer::create($data);
        return redirect()->route('admin.members.index')->with('success','Customer created');
    }

    public function edit(Customer $member){
        $customer = $member;
        return view('admin.members.form', compact('customer'));
    }

    public function update(Request $r, Customer $member){
        $data = $r->validate([
            'name'=>'required|string|max:255',
            'phone'=>'nullable|string|max:50',
            'email'=>'nullable|email|max:255',
            'address'=>'nullable|string|max:255',
        ]);
        $member->update($data);
        return redirect()->route('admin.members.index')->with('success','Customer updated');
    }

    public function destroy(Customer $member){
        $member->delete();
        return back()->with('success','Customer deleted');
    }
}
