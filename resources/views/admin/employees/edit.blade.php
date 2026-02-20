@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="page-header">
    <h1>Edit Employee</h1>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Back to List</a>
</div>

<div class="form-container">
    <form action="{{ route('admin.employees.update', $employee) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="form-section">
            <h3>Account Information</h3>
            
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $employee->user->name) }}" required>
                @error('name')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $employee->user->email) }}" required>
                @error('email')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="is_active">Account Status *</label>
                <select id="is_active" name="is_active" class="form-control" required>
                    <option value="1" {{ old('is_active', $employee->user->is_active) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('is_active', $employee->user->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('is_active')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-section">
            <h3>Employee Details</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="employee_id">Employee ID *</label>
                    <input type="text" id="employee_id" name="employee_id" class="form-control" value="{{ old('employee_id', $employee->employee_id) }}" required>
                    @error('employee_id')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                    @error('phone')<span class="error-message">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $employee->date_of_birth) }}">
                    @error('date_of_birth')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" class="form-control">
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $employee->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')<span class="error-message">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" rows="3">{{ old('address', $employee->address) }}</textarea>
                @error('address')<span class="error-message">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="department">Department *</label>
                    <select id="department" name="department" class="form-control" required>
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ old('department', $employee->department) == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                    @error('department')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="designation">Designation *</label>
                    <input type="text" id="designation" name="designation" class="form-control" value="{{ old('designation', $employee->designation) }}" required>
                    @error('designation')<span class="error-message">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="joining_date">Joining Date *</label>
                    <input type="date" id="joining_date" name="joining_date" class="form-control" value="{{ old('joining_date', $employee->joining_date) }}" required>
                    @error('joining_date')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="salary">Salary</label>
                    <input type="number" id="salary" name="salary" class="form-control" value="{{ old('salary', $employee->salary) }}" step="0.01">
                    @error('salary')<span class="error-message">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="emergency_contact">Emergency Contact</label>
                <input type="text" id="emergency_contact" name="emergency_contact" class="form-control" value="{{ old('emergency_contact', $employee->emergency_contact) }}">
                @error('emergency_contact')<span class="error-message">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Employee</button>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
