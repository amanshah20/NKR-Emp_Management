<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display employee profile
     */
    public function index()
    {
        $user = auth()->user();
        $employee = $user->employee;

        return view('employee.profile', compact('user', 'employee'));
    }
}
