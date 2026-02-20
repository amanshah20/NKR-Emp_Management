

<?php $__env->startSection('title', 'Attendance'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>Attendance Records</h1>
</div>

<div class="form-container">
    <form method="GET" action="<?php echo e(route('admin.attendance.index')); ?>" class="form">
        <div class="form-row">
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" class="form-control" value="<?php echo e(request('date', today()->format('Y-m-d'))); ?>">
            </div>

            <div class="form-group">
                <label for="user_id">Employee</label>
                <select id="user_id" name="user_id" class="form-control">
                    <option value="">All Employees</option>
                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($emp->id); ?>" <?php echo e(request('user_id') == $emp->id ? 'selected' : ''); ?>>
                            <?php echo e($emp->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group" style="display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Date</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total Hours</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($attendance->user->name); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($attendance->date)->format('d M Y')); ?></td>
                <td>
                    <?php if($attendance->check_in): ?>
                        <?php echo e(date('h:i A', strtotime($attendance->check_in))); ?>

                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($attendance->check_out): ?>
                        <?php echo e(date('h:i A', strtotime($attendance->check_out))); ?>

                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($attendance->total_hours): ?>
                        <?php echo e($attendance->total_hours); ?>

                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge badge-<?php echo e($attendance->status == 'present' ? 'success' : ($attendance->status == 'absent' ? 'danger' : 'warning')); ?>">
                        <?php echo e(ucfirst(str_replace('_', ' ', $attendance->status))); ?>

                    </span>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="text-center">No attendance records found for the selected criteria</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="pagination-container">
    <?php echo e($attendances->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\rajan\OneDrive\Desktop\NKR\resources\views/admin/attendance/index.blade.php ENDPATH**/ ?>