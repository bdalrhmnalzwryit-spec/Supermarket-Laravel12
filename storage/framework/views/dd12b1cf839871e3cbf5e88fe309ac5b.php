<?php $__env->startSection('title', 'إنشاء فاتورة مشتريات'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div><h1>إنشاء فاتورة مشتريات</h1><div class="muted">أضف المنتجات والكميات والتكلفة الفعلية للفاتورة.</div></div>
    <a class="btn secondary" href="<?php echo e(route('purchases.index')); ?>">العودة للمشتريات</a>
</div>
<?php if($products->isEmpty()): ?>
    <div class="alert error">لا توجد منتجات بعد. أضف منتجاً قبل تسجيل فاتورة شراء.</div>
<?php else: ?>
<form method="POST" action="<?php echo e(route('purchases.store')); ?>">
    <?php echo csrf_field(); ?>
    <div class="card"><div class="field"><label for="supplier_id">المورد</label><select id="supplier_id" name="supplier_id"><option value="">بدون مورد محدد</option><?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($supplier->id); ?>" <?php if(old('supplier_id') == $supplier->id): echo 'selected'; endif; ?>><?php echo e($supplier->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div></div>
    <div class="card">
        <div class="page-head"><h2 style="font-size:16px;margin:0">بنود الفاتورة</h2><button type="button" class="btn secondary" id="add-row">إضافة منتج</button></div>
        <div id="items-container"></div>
        <div class="totals">
            <div class="total-line"><span>المجموع قبل الخصم</span><strong id="subtotal-view">0.00</strong></div>
            <div class="field"><label for="discount">الخصم</label><input type="number" name="discount" id="discount" min="0" step="0.01" value="<?php echo e(old('discount', 0)); ?>"></div>
            <div class="total-line grand"><span>الإجمالي</span><strong id="total-view">0.00</strong></div>
            <div class="field"><label for="paid_amount">المبلغ المدفوع</label><input type="number" id="paid_amount" name="paid_amount" min="0" step="0.01" value="<?php echo e(old('paid_amount', 0)); ?>" required></div>
        </div>
        <div class="field"><label for="notes">ملاحظات</label><textarea id="notes" name="notes" rows="2"><?php echo e(old('notes')); ?></textarea></div>
        <div class="form-actions"><button class="btn" type="submit">حفظ الفاتورة وتحديث المخزون</button><a class="btn secondary" href="<?php echo e(route('purchases.index')); ?>">إلغاء</a></div>
    </div>
</form>
<template id="item-template"><div class="item-row">
    <div class="field product-field"><label>المنتج</label><select name="items[__INDEX__][product_id]" class="product-select" required><option value="">اختر المنتج</option><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($product->id); ?>" data-cost="<?php echo e($product->cost_price); ?>"><?php echo e($product->name); ?> (المتوفر: <?php echo e($product->quantity); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label>الكمية</label><input type="number" name="items[__INDEX__][quantity]" class="quantity" value="1" min="1" required></div>
    <div class="field"><label>تكلفة الوحدة</label><input type="number" name="items[__INDEX__][unit_cost]" class="unit-cost" value="0" min="0" step="0.01" required></div>
    <button type="button" class="btn danger remove-row">إزالة</button>
</div></template>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
(() => {
    const container = document.getElementById('items-container');
    if (!container) return;
    let index = 0;
    const recalc = () => {
        let subtotal = 0;
        container.querySelectorAll('.item-row').forEach(row => {
            const quantity = Number(row.querySelector('.quantity').value || 0);
            const cost = Number(row.querySelector('.unit-cost').value || 0);
            subtotal += quantity * cost;
        });
        const discount = Number(document.getElementById('discount').value || 0);
        document.getElementById('subtotal-view').textContent = subtotal.toFixed(2);
        document.getElementById('total-view').textContent = Math.max(0, subtotal - discount).toFixed(2);
    };
    const addRow = () => {
        const html = document.getElementById('item-template').innerHTML.replaceAll('__INDEX__', index++);
        container.insertAdjacentHTML('beforeend', html);
        const row = container.lastElementChild;
        const select = row.querySelector('.product-select');
        select.addEventListener('change', () => {
            row.querySelector('.unit-cost').value = select.options[select.selectedIndex]?.dataset.cost || 0;
            recalc();
        });
        row.addEventListener('input', recalc);
        row.querySelector('.remove-row').addEventListener('click', () => { row.remove(); recalc(); });
        recalc();
    };
    document.getElementById('add-row').addEventListener('click', addRow);
    document.getElementById('discount').addEventListener('input', recalc);
    addRow();
})();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\purchases\create.blade.php ENDPATH**/ ?>