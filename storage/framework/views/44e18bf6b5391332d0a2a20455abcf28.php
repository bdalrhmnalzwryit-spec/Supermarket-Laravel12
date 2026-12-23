<?php $__env->startSection('title', 'المنتجات'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>المنتجات</h1><div class="muted">إدارة بيانات المنتجات وأسعارها ومستويات المخزون.</div></div><a class="btn" href="<?php echo e(route('products.create')); ?>">+ إضافة منتج</a></div>
<div class="card">
<form method="get" action="<?php echo e(route('products.index')); ?>" class="toolbar">
<input name="q" value="<?php echo e(request('q')); ?>" placeholder="ابحث بالاسم أو SKU أو الباركود" aria-label="بحث عن منتج">
<select name="category_id" aria-label="تصفية حسب القسم"><option value="">كل الأقسام</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->id); ?>" <?php if(request('category_id') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
<button class="btn" type="submit">بحث</button><a class="btn secondary" href="<?php echo e(route('products.index')); ?>">مسح</a>
</form>
<div class="table-wrap"><table><thead><tr><th>المنتج</th><th>القسم</th><th>SKU</th><th>سعر الشراء</th><th>سعر البيع</th><th>المخزون</th><th>الحالة</th><th>الإجراءات</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr>
<td><strong><?php echo e($product->name); ?></strong><div class="muted"><?php echo e($product->barcode ?? 'بدون باركود'); ?></div></td><td><?php echo e($product->category?->name ?? 'بدون قسم'); ?></td><td><?php echo e($product->sku ?? '—'); ?></td><td><?php echo e(number_format($product->cost_price,2)); ?></td><td><?php echo e(number_format($product->selling_price,2)); ?></td><td><?php echo e($product->quantity); ?> <?php echo e($product->unit); ?></td>
<td><span class="badge <?php echo e(!$product->is_active ? 'danger' : ($product->isLowStock() ? 'warn' : 'good')); ?>"><?php echo e(!$product->is_active ? 'غير نشط' : ($product->isLowStock() ? 'مخزون منخفض' : 'نشط')); ?></span></td>
<td><div class="toolbar"><a class="btn secondary" href="<?php echo e(route('products.edit',$product)); ?>">تعديل</a><form method="post" action="<?php echo e(route('products.destroy',$product)); ?>" onsubmit="return confirm('هل تريد حذف هذا المنتج؟')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn danger" type="submit">حذف</button></form></div></td>
</tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="8" class="empty">لا توجد منتجات مطابقة.</td></tr><?php endif; ?>
</tbody></table></div><div class="pagination"><?php echo e($products->links()); ?></div></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\products\index.blade.php ENDPATH**/ ?>