

<?php $__env->startSection('title', 'Leave Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="page-header">
        <h1>Leave Management</h1>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.leaves.index')); ?>" class="form-inline">
                <div class="form-group mr-3">
                    <label for="status" class="mr-2">Status:</label>
                    <select name="status" id="status" class="form-control" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="approved" <?php echo e(request('status') === 'approved' ? 'selected' : ''); ?>>Approved</option>
                        <option value="rejected" <?php echo e(request('status') === 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Days</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($leave->id); ?></td>
                                <td><?php echo e($leave->user->employee->first_name); ?> <?php echo e($leave->user->employee->last_name); ?></td>
                                <td><span class="badge badge-info"><?php echo e(ucfirst(str_replace('_', ' ', $leave->leave_type))); ?></span></td>
                                <td><?php echo e(\Carbon\Carbon::parse($leave->start_date)->format('M d, Y')); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($leave->end_date)->format('M d, Y')); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo e($leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                        <?php echo e(ucfirst($leave->status)); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('admin.leaves.show', $leave)); ?>" class="btn btn-sm btn-info">View</a>
                                        <?php if($leave->status === 'pending'): ?>
                                            <form action="<?php echo e(route('admin.leaves.approve', $leave)); ?>" method="POST" style="display: inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this leave request?')">Approve</button>
                                            </form>
                                            <form action="<?php echo e(route('admin.leaves.reject', $leave)); ?>" method="POST" style="display: inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this leave request?')">Reject</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center">No leave requests found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                <?php echo e($leaves->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\rajan\OneDrive\Desktop\NKR\resources\views/admin/leaves/index.blade.php ENDPATH**/ ?>