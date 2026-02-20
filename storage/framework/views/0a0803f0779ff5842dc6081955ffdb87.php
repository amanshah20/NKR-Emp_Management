

<?php $__env->startSection('title', 'Employee Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>Employee Details</h1>
    <div>
        <a href="<?php echo e(route('admin.employees.index')); ?>" class="btn btn-secondary">Back to List</a>
        <a href="<?php echo e(route('admin.employees.edit', $employee)); ?>" class="btn btn-warning">Edit</a>
        <form action="<?php echo e(route('admin.employees.reset-password', $employee)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to reset this employee\'s password?');">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-primary">Reset Password</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Personal Information</h2>
    </div>
    <div class="card-body">
        <div class="detail-row">
            <strong>Employee ID:</strong>
            <span><?php echo e($employee->employee_id); ?></span>
        </div>
        <div class="detail-row">
            <strong>Full Name:</strong>
            <span><?php echo e($employee->user->name); ?></span>
        </div>
        <div class="detail-row">
            <strong>Email:</strong>
            <span><?php echo e($employee->user->email); ?></span>
        </div>
        <div class="detail-row">
            <strong>Phone:</strong>
            <span><?php echo e($employee->phone ?? 'N/A'); ?></span>
        </div>
        <div class="detail-row">
            <strong>Date of Birth:</strong>
            <span><?php echo e($employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('d M Y') : 'N/A'); ?></span>
        </div>
        <div class="detail-row">
            <strong>Gender:</strong>
            <span><?php echo e(ucfirst($employee->gender ?? 'N/A')); ?></span>
        </div>
        <div class="detail-row">
            <strong>Address:</strong>
            <span><?php echo e($employee->address ?? 'N/A'); ?></span>
        </div>
        <div class="detail-row">
            <strong>Emergency Contact:</strong>
            <span><?php echo e($employee->emergency_contact ?? 'N/A'); ?></span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Employment Information</h2>
    </div>
    <div class="card-body">
        <div class="detail-row">
            <strong>Department:</strong>
            <span><?php echo e($employee->department); ?></span>
        </div>
        <div class="detail-row">
            <strong>Designation:</strong>
            <span><?php echo e($employee->designation); ?></span>
        </div>
        <div class="detail-row">
            <strong>Joining Date:</strong>
            <span><?php echo e($employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') : 'N/A'); ?></span>
        </div>
        <div class="detail-row">
            <strong>Experience:</strong>
            <span><?php echo e($employee->experience); ?> years</span>
        </div>
        <div class="detail-row">
            <strong>Salary:</strong>
            <span>₹<?php echo e(number_format($employee->salary, 2)); ?></span>
        </div>
        <div class="detail-row">
            <strong>Status:</strong>
            <?php if($employee->user->is_active): ?>
                <span class="badge badge-success">Active</span>
            <?php else: ?>
                <span class="badge badge-danger">Inactive</span>
            <?php endif; ?>
        </div>
        <div class="detail-row">
            <strong>Last Login:</strong>
            <span><?php echo e($employee->user->last_login_at ? \Carbon\Carbon::parse($employee->user->last_login_at)->format('d M Y, h:i A') : 'Never'); ?></span>
        </div>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card">
        <h3>Total Attendance</h3>
        <p class="stat-number"><?php echo e($totalAttendance); ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Tasks</h3>
        <p class="stat-number"><?php echo e($totalTasks); ?></p>
    </div>
    <div class="stat-card">
        <h3>Completed Tasks</h3>
        <p class="stat-number"><?php echo e($completedTasks); ?></p>
    </div>
    <div class="stat-card">
        <h3>Approved Leaves</h3>
        <p class="stat-number"><?php echo e($totalLeaves); ?></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\rajan\OneDrive\Desktop\NKR\resources\views/admin/employees/show.blade.php ENDPATH**/ ?>