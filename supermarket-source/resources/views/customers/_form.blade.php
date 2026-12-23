<div class="form-grid">
<div class="field"><label>����� *</label><input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required></div>
<div class="field"><label>��� ������</label><input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}"></div>
<div class="field"><label>������ ����������</label><input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}"></div>
<div class="field"><label>�������</label><input type="text" name="address" value="{{ old('address', $customer->address ?? '') }}"></div>
</div>
