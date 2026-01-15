<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(15);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.form', ['supplier' => new Supplier()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'phone'=> 'nullable|string|max:50',
            'address'=>'nullable|string|max:255',
        ]);

        Supplier::create($data);
        return redirect()->route('admin.suppliers.index')->with('success','Supplier created');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.form', compact('supplier'));
    }

    public function update(Request $r, Supplier $supplier)
    {
        $data = $r->validate([
            'name' => 'required|string|max:255',
            'phone'=> 'nullable|string|max:50',
            'address'=>'nullable|string|max:255',
        ]);

        $supplier->update($data);
        return redirect()->route('admin.suppliers.index')->with('success','Supplier updated');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success','Supplier deleted');
    }
}
