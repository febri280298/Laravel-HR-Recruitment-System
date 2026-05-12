<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');
        if ($request->role) $query->whereHas('role', fn($q)=>$q->where('slug',$request->role));
        if ($request->search) $query->where(fn($q)=>$q->where('name','like','%'.$request->search.'%')->orWhere('email','like','%'.$request->search.'%'));
        if ($request->status) $query->where('status',$request->status);
        $users = $query->latest()->paginate(20);
        $roles = Role::all();
        return view('admin.users.index', compact('users','roles'));
    }

    public function create() { return view('admin.users.create', ['roles' => Role::all()]); }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required','email'=>'required|email|unique:users,email','password'=>['required','confirmed', Password::min(8)->letters()->numbers()],'role_id'=>'required|exists:roles,id']);
        User::create(['name'=>$request->name,'email'=>$request->email,'nik'=>$request->nik,'password'=>Hash::make($request->password),'role_id'=>$request->role_id,'status'=>'active']);
        return redirect()->route('admin.users')->with('success','User berhasil dibuat!');
    }

    public function edit(User $user) { return view('admin.users.edit', compact('user'), ['roles' => Role::all()]); }

    public function update(Request $request, User $user)
    {
        $request->validate(['name'=>'required','email'=>'required|email|unique:users,email,'.$user->id,'role_id'=>'required|exists:roles,id']);
        $data = $request->only('name','email','role_id','status');
        if ($request->filled('password')) $data['password'] = Hash::make($request->password);
        $user->update($data);
        return redirect()->route('admin.users')->with('success','User berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) return back()->with('error','Tidak dapat menghapus akun sendiri!');
        $user->delete();
        return back()->with('success','User berhasil dihapus!');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);
        return back()->with('success','Status user berhasil diubah!');
    }
}
