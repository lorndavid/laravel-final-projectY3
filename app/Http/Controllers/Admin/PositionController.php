<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(){
        $positions = Position::latest()->paginate(15);
        return view('admin.positions.index', compact('positions'));
    }

    public function create(){
        return view('admin.positions.form', ['position'=>new Position()]);
    }

    public function store(Request $r){
        $data = $r->validate([
            'name'=>'required|string|max:255|unique:positions,name',
            'base_salary'=>'required|numeric|min:0',
        ]);
        Position::create($data);
        return redirect()->route('admin.positions.index')->with('success','Position created');
    }

    public function edit(Position $position){
        return view('admin.positions.form', compact('position'));
    }

    public function update(Request $r, Position $position){
        $data = $r->validate([
            'name'=>'required|string|max:255|unique:positions,name,'.$position->id,
            'base_salary'=>'required|numeric|min:0',
        ]);
        $position->update($data);
        return redirect()->route('admin.positions.index')->with('success','Position updated');
    }

    public function destroy(Position $position){
        $position->delete();
        return back()->with('success','Position deleted');
    }
}
