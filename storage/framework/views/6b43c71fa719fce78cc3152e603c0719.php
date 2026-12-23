<?php $__env->startSection('title', 'المشتريات'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div><h1>المشتريات</h1><div class="muted">متابعة فواتير الشراء والمدفوعات المسجلة</div></div>
    <a class="btn" href="<?php echo e(route('purchases.create')); ?>">+ فاتورة مشتريات</a>
</div>
<div class="card">
    <div class="table-wrap"><table>
        <thead><tr><th>رقم الفاتورة</th><th>التاريخ</th><th>المورد</th><th>الإجمالي</th><th>المدفوع</th><th>حالة الدفع</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $purchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><strong><?php echo e($purchase->invoice_number); ?></strong></td>
                <td><?php echo e($purchase->purchased_at->format('Y-m-d H:i')); ?></td>
                <td><?php echo e($purchase->supplier?->name ?? 'غير محدد'); ?></td>
                <td><?php echo e(number_format($purchase->total, 2)); ?></td>
                <td><?php echo e(number_format($purchase->paid_amount, 2)); ?></td>
                <td><span class="badge <?php echo e($purchase->payment_status === 'paid' ? 'good' : 'warn'); ?>"><?php echo e(['paid' => 'مدفوعة', 'partial' => 'مدفوعة جزئياً', 'unpaid' => 'غير مدفوعة'][$purchase->payment_status] ?? 'غير محدد'); ?></span></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="empty">لا توجد فواتير مشتريات مسجلة حتى الآن.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <div class="pagination"><?php echo e($purchases->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\purchases\index.blade.php ENDPATH**/ ?>