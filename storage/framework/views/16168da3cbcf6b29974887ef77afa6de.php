<div class="form-grid">
<div class="field"><label>��� ������ *</label><input type="text" name="name" value="<?php echo e(old('name', $supplier->name ?? '')); ?>" required></div>
<div class="field"><label>��� ������</label><input type="text" name="phone" value="<?php echo e(old('phone', $supplier->phone ?? '')); ?>"></div>
<div class="field"><label>������ ����������</label><input type="email" name="email" value="<?php echo e(old('email', $supplier->email ?? '')); ?>"></div>
<div class="field"><label>�������</label><input type="text" name="address" value="<?php echo e(old('address', $supplier->address ?? '')); ?>"></div>
<div class="field" style="grid-column:1/-1"><label>�������</label><textarea name="notes" rows="3"><?php echo e(old('notes', $supplier->notes ?? '')); ?></textarea></div>
</div>
<?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\suppliers\_form.blade.php ENDPATH**/ ?>