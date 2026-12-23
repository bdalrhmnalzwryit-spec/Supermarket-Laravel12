<div class="form-grid">
<div class="field"><label>����� *</label><input type="text" name="name" value="<?php echo e(old('name', $customer->name ?? '')); ?>" required></div>
<div class="field"><label>��� ������</label><input type="text" name="phone" value="<?php echo e(old('phone', $customer->phone ?? '')); ?>"></div>
<div class="field"><label>������ ����������</label><input type="email" name="email" value="<?php echo e(old('email', $customer->email ?? '')); ?>"></div>
<div class="field"><label>�������</label><input type="text" name="address" value="<?php echo e(old('address', $customer->address ?? '')); ?>"></div>
</div>
<?php /**PATH C:\Laravel\Supermarket-Laravel12\resources\views\customers\_form.blade.php ENDPATH**/ ?>