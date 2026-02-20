<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees
     */
    public function index()
    {
        $employees = Employee::with('user.role')
            ->latest()
            ->paginate(15);

        return view('admin.employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee
     */
    public function create()
    {
        $departments = ['IT', 'HR', 'Finance', 'Marketing', 'Operations', 'Sales'];
        return view('admin.employees.create', compact('departments'));
    }

    /**
     * Store a newly created employee
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'employee_id' => 'required|string|unique:employees,employee_id',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'department' => 'required|string',
            'designation' => 'required|string',
            'joining_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'emergency_contact' => 'nullable|string|max:20',
        ]);

        // Generate temporary password
        $tempPassword = 'Emp' . rand(100000, 999999) . '!';

        // Get employee role (role_id = 2)
        $employeeRole = Role::where('name', 'employee')->first();

        // Create user account
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($tempPassword),
            'role_id' => $employeeRole->id,
            'is_active' => true,
            'force_password_change' => true, // Force password change on first login
        ]);

        // Create employee profile
        Employee::create([
            'user_id' => $user->id,
            'employee_id' => $validated['employee_id'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'address' => $validated['address'],
            'department' => $validated['department'],
            'designation' => $validated['designation'],
            'joining_date' => $validated['joining_date'],
            'salary' => $validated['salary'],
            'emergency_contact' => $validated['emergency_contact'],
        ]);

        // In production, send email with credentials
        // For now, store in session to display on next page
        session()->flash('new_employee_credentials', [
            'email' => $validated['email'],
            'password' => $tempPassword,
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee created successfully. Temporary password: ' . $tempPassword);
    }

    /**
     * Display the specified employee
     */
    public function show(Employee $employee)
    {
        $employee->load('user.role', 'user.attendance', 'user.tasks', 'user.leaves');
        
        // Get statistics
        $totalAttendance = $employee->user->attendance()->count();
        $totalTasks = $employee->user->tasks()->count();
        $completedTasks = $employee->user->tasks()->where('status', 'completed')->count();
        $totalLeaves = $employee->user->leaves()->where('status', 'approved')->count();

        return view('admin.employees.show', compact('employee', 'totalAttendance', 'totalTasks', 'completedTasks', 'totalLeaves'));
    }

    /**
     * Show the form for editing the specified employee
     */
    public function edit(Employee $employee)
    {
        $departments = ['IT', 'HR', 'Finance', 'Marketing', 'Operations', 'Sales'];
        return view('admin.employees.edit', compact('employee', 'departments'));
    }

    /**
     * Update the specified employee
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($employee->user_id)],
            'employee_id' => ['required', 'string', Rule::unique('employees')->ignore($employee->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'department' => 'required|string',
            'designation' => 'required|string',
            'joining_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'emergency_contact' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
        ]);

        // Update user
        $employee->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'],
        ]);

        // Update employee profile
        $employee->update([
            'employee_id' => $validated['employee_id'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'address' => $validated['address'],
            'department' => $validated['department'],
            'designation' => $validated['designation'],
            'joining_date' => $validated['joining_date'],
            'salary' => $validated['salary'],
            'emergency_contact' => $validated['emergency_contact'],
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified employee
     */
    public function destroy(Employee $employee)
    {
        $employee->user->delete(); // This will cascade delete employee record
        
        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Reset employee password (Admin only)
     */
    public function resetPassword(Employee $employee)
    {
        // Generate new temporary password
        $tempPassword = 'Reset' . rand(100000, 999999) . '!';
        
        $employee->user->update([
            'password' => Hash::make($tempPassword),
            'force_password_change' => true,
        ]);

        // In production, send email with new password
        
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', 'Password reset successfully. New temporary password: ' . $tempPassword);
    }
}
