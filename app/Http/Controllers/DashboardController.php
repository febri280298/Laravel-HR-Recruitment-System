<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role->slug ?? 'applicant';
        return match($role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'hrd'       => redirect()->route('hrd.dashboard'),
            default     => redirect()->route('applicant.dashboard'),
        };
    }
}
