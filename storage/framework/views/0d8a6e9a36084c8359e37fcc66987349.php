
<?php $__env->startSection('title', 'لوحة التحكم'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>لوحة التحكم</h1><div class="muted">ملخص النشاط والمخزون في المتجر</div></div><?php if(in_array(auth()->user()->role, ['admin', 'cashier'], true)): ?><a class="btn" href="<?php echo e(route('sales.create')); ?>">بدء عملية بيع</a><?php endif; ?></div>
<div class="grid">
<div class="card"><div class="stat-label">المنتجات</div><div class="stat-value"><?php echo e(number_format($stats['products'])); ?></div><div class="muted"><?php echo e($stats['categories']); ?> قسم</div></div>
<div class="card"><div class="stat-label">مبيعات اليوم</div><div class="stat-value"><?php echo e(number_format($stats['today_sales'], 2)); ?></div></div>
<div class="card"><div class="stat-label">مبيعات الشهر</div><div class="stat-value"><?php echo e(number_format($stats['month_sales'], 2)); ?></div></div>
<div class="card"><div class="stat-label">مشتريات اليوم</div><div class="stat-value"><?php echo e(number_format($stats['today_purchases'], 2)); ?></div></div>
<div class="card"><div class="stat-label">منتجات منخفضة المخزون</div><div class="stat-value"><?php echo e(number_format($stats['low_stock'])); ?></div></div>
<div class="card"><div class="stat-label">العملاء</div><div class="stat-value"><?php echo e(number_format($stats['customers'])); ?></div></div>
<div class="card"><div class="stat-label">الموردون</div><div class="stat-value"><?php echo e(number_format($stats['suppliers'])); ?></div></div>
</div>
<div class="grid two">
<section class="card"><div class="page-head"><h2>آخر المبيعات</h2><a href="<?php echo e(route('sales.index')); ?>">عرض الكل</a></div><div class="table-wrap"><table><thead><tr><th>رقم الفاتورة</th><th>العميل</th><th>الإجمالي</th><th>التاريخ</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><a href="<?php echo e(route('sales.show', $sale)); ?>"><?php echo e($sale->invoice_number); ?></a></td><td><?php echo e($sale->customer?->name ?? 'عميل نقدي'); ?></td><td><?php echo e(number_format($sale->total, 2)); ?></td><td><?php echo e($sale->sold_at->format('Y-m-d H:i')); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="muted">لا توجد مبيعات بعد.</td></tr><?php endif; ?>
</tbody></table></div></section>
<section class="card"><div class="page-head"><h2>تنبيهات المخزون</h2><a href="<?php echo e(route('products.index')); ?>">المنتجات</a></div><div class="table-wrap"><table><thead><tr><th>المنتج</th><th>القسم</th><th>المتوفر</th><th>حد التنبيه</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><?php echo e($product->name); ?></td><td><?php echo e($product->category?->name ?? '—'); ?></td><td><?php echo e($product->quantity); ?></td><td><?php echo e($product->min_stock); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="muted">لا توجد منتجات منخفضة المخزون.</td></tr><?php endif; ?>
</tbody></table></div></section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\dashboard.blade.php ENDPATH**/ ?>