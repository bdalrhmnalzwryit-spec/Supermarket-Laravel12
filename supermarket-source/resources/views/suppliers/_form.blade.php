<div class="form-grid">
<div class="field"><label>��� ������ *</label><input type="text" name="name" value="{{ old('name', $supplier->name ?? '') }}" required></div>
<div class="field"><label>��� ������</label><input type="text" name="phone" value="{{ old('phone', $supplier->phone ?? '') }}"></div>
<div class="field"><label>������ ����������</label><input type="email" name="email" value="{{ old('email', $supplier->email ?? '') }}"></div>
<div class="field"><label>�������</label><input type="text" name="address" value="{{ old('address', $supplier->address ?? '') }}"></div>
<div class="field" style="grid-column:1/-1"><label>�������</label><textarea name="notes" rows="3">{{ old('notes', $supplier->notes ?? '') }}</textarea></div>
</div>
