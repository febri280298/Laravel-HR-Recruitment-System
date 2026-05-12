<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index() {
        $departments = Department::withCount('jobPositions')->latest()->paginate(15);
        return view('admin.departments.index', compact('departments'));
    }

    public function create() { return view('admin.departments.create'); }

    public function store(Request $request) {
        $request->validate(['name'=>'required|string|max:255','code'=>'required|unique:departments,code|max:20']);
        Department::create(array_merge($request->only('name','code','description'),['status'=>'active']));
        return redirect()->route('admin.departments.index')->with('success','Departemen berhasil dibuat!');
    }

    public function edit(Department $department) { return view('admin.departments.edit', compact('department')); }

    public function update(Request $request, Department $department) {
        $request->validate(['name'=>'required','code'=>'required|unique:departments,code,'.$department->id]);
        $department->update($request->only('name','code','description','status'));
        return redirect()->route('admin.departments.index')->with('success','Departemen berhasil diperbarui!');
    }

    public function destroy(Department $department) {
        if ($department->jobPositions()->count()) return back()->with('error','Departemen masih memiliki lowongan aktif!');
        $department->delete();
        return back()->with('success','Departemen dihapus!');
    }
}
