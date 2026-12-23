<?php $__env->startSection('title','����� ��� �����'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>����� ��� �����</h1><div class="muted">���� �������� �������ʡ ����� ����� �� ������� ��� �����.</div></div><a class="btn secondary" href="<?php echo e(route('sales.index')); ?>">���� ��������</a></div>
<?php if($products->isEmpty()): ?><div class="alert error">�� ���� ������ ���� ��� ����� �����. ��� �������� �� ���� ������� �����.</div><?php else: ?>
<form method="POST" action="<?php echo e(route('sales.store')); ?>" id="transaction-form"><?php echo csrf_field(); ?>
<div class="card"><div class="form-grid"><div class="field"><label>������</label><select name="customer_id"><option value="">���� ����</option><?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($customer->id); ?>"><?php echo e($customer->name); ?> � <?php echo e($customer->phone); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div><div class="field"><label>����� ����� *</label><select name="payment_method" required><option value="cash">�����</option><option value="card">�����</option><option value="transfer">�����</option></select></div></div></div>
<div class="card"><div class="page-head"><h2 style="font-size:16px;margin:0">����� ��������</h2><button type="button" class="btn secondary" id="add-row">+ ����� ���</button></div><div id="items-container"></div>
<div class="totals"><div class="total-line"><span>�������� ������</span><strong id="subtotal-view">0.00</strong></div><div class="field" style="margin:8px 0"><label>�����</label><input type="number" name="discount" id="discount" min="0" step="0.01" value="0"></div><div class="total-line grand"><span>�������� �������</span><strong id="total-view">0.00</strong></div><div class="field" style="margin-top:10px"><label>������ ������� *</label><input type="number" name="paid_amount" min="0" step="0.01" value="0" required></div></div>
<div class="field" style="margin-top:12px"><label>�������</label><textarea name="notes" rows="2"></textarea></div><div class="form-actions"><button class="btn" type="submit">��� ������ ��������</button><a class="btn secondary" href="<?php echo e(route('sales.index')); ?>">�����</a></div></div>
</form>
<template id="item-template"><div class="item-row"><div class="field product-field"><label>������</label><select name="items[__INDEX__][product_id]" class="product-select" required><option value="">���� ������</option><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($product->id); ?>" data-price="<?php echo e($product->selling_price); ?>" data-stock="<?php echo e($product->quantity); ?>"><?php echo e($product->name); ?> � <?php echo e(number_format($product->selling_price,2)); ?> (�����: <?php echo e($product->quantity); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div><div class="field"><label>������</label><input type="number" name="items[__INDEX__][quantity]" class="quantity-input" value="1" min="1" required></div><div class="field"><label>��� ������</label><input class="unit-price" value="0.00" readonly></div><button type="button" class="btn danger remove-row">���</button></div></template>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
(() => {
 const container=document.getElementById('items-container'); if(!container)return;
 const template=document.getElementById('item-template').innerHTML; let rowIndex=0;
 const money=n=>Number(n||0).toFixed(2);
 function recalc(){let subtotal=0;container.querySelectorAll('.item-row').forEach(row=>{const select=row.querySelector('.product-select');const opt=select.options[select.selectedIndex];const price=Number(opt?.dataset.price||0);const qty=Number(row.querySelector('.quantity-input').value||0);row.querySelector('.unit-price').value=money(price);subtotal+=price*qty;});const discount=Number(document.getElementById('discount').value||0);document.getElementById('subtotal-view').textContent=money(subtotal);document.getElementById('total-view').textContent=money(Math.max(0,subtotal-discount));}
 function addRow(){container.insertAdjacentHTML('beforeend',template.replaceAll('__INDEX__',rowIndex++));const row=container.lastElementChild;row.addEventListener('input',recalc);row.addEventListener('change',recalc);row.querySelector('.remove-row').addEventListener('click',()=>{row.remove();recalc();});recalc();}
 document.getElementById('add-row').addEventListener('click',addRow);document.getElementById('discount').addEventListener('input',recalc);addRow();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\sales\create.blade.php ENDPATH**/ ?>