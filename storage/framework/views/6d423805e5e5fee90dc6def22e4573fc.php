<?php $__env->startSection('title','����� ���'); ?>
<?php $__env->startSection('content'); ?><div class="page-head"><h1>����� �����</h1><a class="btn secondary" href="<?php echo e(route('categories.index')); ?>">����</a></div>
<div class="card"><form method="POST" action="<?php echo e(route('categories.update',$category)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('categories._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div class="form-actions"><button class="btn">��� ���������</button><a class="btn secondary" href="<?php echo e(route('categories.index')); ?>">�����</a></div></form></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\categories\edit.blade.php ENDPATH**/ ?>