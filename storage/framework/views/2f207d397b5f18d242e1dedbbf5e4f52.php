

<?php $__env->startSection('title', 'Task Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="page-header">
        <h1>Task Management</h1>
        <a href="<?php echo e(route('admin.tasks.create')); ?>" class="btn btn-primary">
            <i class="icon">+</i> Assign New Task
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Assigned To</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($task->id); ?></td>
                                <td><?php echo e($task->title); ?></td>
                                <td><?php echo e($task->user->employee->first_name); ?> <?php echo e($task->user->employee->last_name); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo e($task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'info')); ?>">
                                        <?php echo e(ucfirst($task->priority)); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo e($task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'primary' : 'secondary')); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $task->status))); ?>

                                    </span>
                                </td>
                                <td><?php echo e(\Carbon\Carbon::parse($task->due_date)->format('M d, Y')); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('admin.tasks.show', $task)); ?>" class="btn btn-sm btn-info">View</a>
                                        <a href="<?php echo e(route('admin.tasks.edit', $task)); ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="<?php echo e(route('admin.tasks.destroy', $task)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center">No tasks found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                <?php echo e($tasks->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\rajan\OneDrive\Desktop\NKR\resources\views/admin/tasks/index.blade.php ENDPATH**/ ?>