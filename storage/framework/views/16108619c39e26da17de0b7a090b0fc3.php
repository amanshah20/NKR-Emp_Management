<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - NKR Tech Solutions</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="nav-brand">
                <h2>NKR Tech Solutions</h2>
            </div>
            <div class="nav-menu">
                <?php if(auth()->guard()->check()): ?>
                    <span class="nav-user">Welcome, <?php echo e(auth()->user()->name); ?></span>
                    
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link">Dashboard</a>
                        <a href="<?php echo e(route('admin.employees.index')); ?>" class="nav-link">Employees</a>
                        <a href="<?php echo e(route('admin.tasks.index')); ?>" class="nav-link">Tasks</a>
                        <a href="<?php echo e(route('admin.leaves.index')); ?>" class="nav-link">Leaves</a>
                        <a href="<?php echo e(route('admin.attendance.index')); ?>" class="nav-link">Attendance</a>
                    <?php elseif(auth()->user()->isEmployee()): ?>
                        <a href="<?php echo e(route('employee.dashboard')); ?>" class="nav-link">Dashboard</a>
                        <a href="<?php echo e(route('employee.attendance.index')); ?>" class="nav-link">My Attendance</a>
                        <a href="<?php echo e(route('employee.tasks.index')); ?>" class="nav-link">My Tasks</a>
                        <a href="<?php echo e(route('employee.leaves.index')); ?>" class="nav-link">My Leaves</a>
                        <a href="<?php echo e(route('employee.profile')); ?>" class="nav-link">Profile</a>
                    <?php endif; ?>
                    
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-logout">Logout</button>
                    </form>
                <?php endif; ?>
            </div>
        </nav>

        <main class="main-content">
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-error">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="footer">
            <p>&copy; <?php echo e(date('Y')); ?> NKR Tech Solutions. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
<?php /**PATH C:\Users\rajan\OneDrive\Desktop\NKR\resources\views/layouts/app.blade.php ENDPATH**/ ?>