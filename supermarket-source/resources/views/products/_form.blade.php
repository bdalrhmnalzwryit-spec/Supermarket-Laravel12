<div class="form-grid">
<div class="field"><label>��� ������ *</label><input name="name" value="{{ old('name',$product->name ?? '') }}" required maxlength="180" placeholder="��� ������"></div>
<div class="field"><label>�����</label><select name="category_id"><option value="">���� ���</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$product->category_id ?? '')==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="field"><label>��� ������ SKU</label><input name="sku" value="{{ old('sku',$product->sku ?? '') }}" placeholder="����: PRD-001"></div>
<div class="field"><label>��������</label><input name="barcode" value="{{ old('barcode',$product->barcode ?? '') }}" placeholder="��� ��������"></div>
<div class="field"><label>������ *</label><input name="unit" value="{{ old('unit',$product->unit ?? '����') }}" required placeholder="���� / ���� / ���"></div>
<div class="field"><label>��� ������� *</label><input type="number" name="cost_price" min="0" step="0.01" value="{{ old('cost_price',$product->cost_price ?? '0.00') }}" required></div>
<div class="field"><label>��� ����� *</label><input type="number" name="selling_price" min="0" step="0.01" value="{{ old('selling_price',$product->selling_price ?? '0.00') }}" required></div>
<div class="field"><label>������ ������� *</label><input type="number" name="quantity" min="0" step="1" value="{{ old('quantity',$product->quantity ?? 0) }}" required></div>
<div class="field"><label>�� ������� ������� *</label><input type="number" name="min_stock" min="0" step="1" value="{{ old('min_stock',$product->min_stock ?? 5) }}" required></div>
<div class="field"><label>������</label><select name="is_active"><option value="1" @selected(old('is_active',$product->is_active ?? true))>���</option><option value="0" @selected(!old('is_active',$product->is_active ?? true))>����</option></select></div>
<div class="field" style="grid-column:1/-1"><label>�����</label><textarea name="description" rows="3">{{ old('description',$product->description ?? '') }}</textarea></div>
</div>
