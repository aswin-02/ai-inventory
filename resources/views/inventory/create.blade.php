@extends('layouts.app')

@section('title', 'Add Item')
@section('topbar-title', 'Add New Item')
@section('breadcrumb', 'Home / Inventory / Add Item')

@section('content')
<div class="card" style="max-width:800px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">➕ New Inventory Item</div>
        <a href="{{ route('inventory.index') }}" class="btn btn-ghost btn-sm">← Back</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('inventory.store') }}" id="create-form" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">

                <!-- Name -->
                <div class="form-group">
                    <label for="name">Item Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="name" id="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           placeholder="e.g. Wireless Keyboard" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- SKU -->
                <div class="form-group">
                    <label for="sku">SKU <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="sku" id="sku" class="form-control {{ $errors->has('sku') ? 'is-invalid' : '' }}"
                           placeholder="e.g. ELEC-WKB-001" value="{{ old('sku') }}" required>
                    @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="sku-hint" id="sku-hint"></div>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category">Category <span style="color:var(--danger)">*</span></label>
                    <select name="category" id="category" class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}" required>
                        <option value="">Select category…</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="status">Status <span style="color:var(--danger)">*</span></label>
                    <select name="status" id="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" required>
                        <option value="in_stock"     {{ old('status','in_stock') === 'in_stock'     ? 'selected' : '' }}>In Stock</option>
                        <option value="low_stock"    {{ old('status') === 'low_stock'    ? 'selected' : '' }}>Low Stock</option>
                        <option value="out_of_stock" {{ old('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Quantity -->
                <div class="form-group">
                    <label for="quantity">Quantity <span style="color:var(--danger)">*</span></label>
                    <input type="number" name="quantity" id="quantity" class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}"
                           placeholder="0" min="0" value="{{ old('quantity', 0) }}" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Price -->
                <div class="form-group">
                    <label for="price">Price (₹) <span style="color:var(--danger)">*</span></label>
                    <input type="number" name="price" id="price" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                           placeholder="0.00" min="0" step="0.01" value="{{ old('price') }}" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Description -->
                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              placeholder="Optional description of the item…">{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Item Image -->
                <div class="form-group full">
                    <label for="image">Item Image <span style="color:var(--text-muted);font-weight:400;">(optional · JPG/PNG/WEBP/GIF · max 2 MB)</span></label>
                    <input type="file" name="image" id="image"
                           class="dropify {{ $errors->has('image') ? 'is-invalid' : '' }}"
                           data-allowed-file-extensions="jpg jpeg png webp gif"
                           data-max-file-size="2M"
                           data-height="180"
                           data-show-remove="true"
                           accept="image/*">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

            </div>

            <!-- Total preview -->
            <div style="margin:20px 0;padding:14px 16px;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:.85rem;color:var(--text-muted);">Total Inventory Value</span>
                <span id="total-preview" style="font-size:1.1rem;font-weight:700;color:var(--accent-2);">₹0.00</span>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:4px;">
                <a href="{{ route('inventory.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary" id="btn-submit-create">➕ Add Item</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<!-- Dropify CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
<style>
    .dropify-wrapper {
        background: var(--bg);
        border: 2px dashed var(--border);
        border-radius: var(--radius-sm);
        color: var(--text-muted);
        transition: border-color .2s, background .2s;
    }
    .dropify-wrapper:hover {
        background: var(--surface-2);
        border-color: var(--accent);
    }
    .dropify-wrapper.has-preview .dropify-preview {
        background: var(--bg);
    }
    .dropify-wrapper .dropify-message span.file-icon::before,
    .dropify-wrapper .dropify-message p {
        color: var(--text-muted);
    }
    .dropify-wrapper .dropify-message .dropify-font-upload::before {
        color: var(--accent-2);
        font-size: 2rem;
        opacity: .7;
    }
    .dropify-wrapper .dropify-preview .dropify-render img {
        object-fit: contain;
        border-radius: var(--radius-sm);
    }
    .dropify-wrapper .dropify-clear { background: var(--danger); border: none; color: #fff; border-radius: var(--radius-sm); }
    .dropify-wrapper.drag-hover { border-color: var(--accent); background: rgba(108,99,255,.08); }
    .dropify-wrapper .dropify-infos { background: rgba(13,15,20,.72); }
    .dropify-wrapper .dropify-infos-inner .dropify-infos-message { color: var(--text); }
    .dropify-errors-container ul li { color: var(--danger); font-size: .78rem; }
</style>
@endsection

@section('scripts')
<script>
    // Live total preview
    function updateTotal() {
        const qty   = parseFloat(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('price').value)    || 0;
        document.getElementById('total-preview').textContent = '₹' + (qty * price).toLocaleString('en-IN', { minimumFractionDigits: 2 });
    }
    document.getElementById('quantity').addEventListener('input', updateTotal);
    document.getElementById('price').addEventListener('input', updateTotal);

    // SKU hint — auto-generate suggestion
    function generateSku() {
        const name = document.getElementById('name').value;
        const cat  = document.getElementById('category').value;
        if (!name || !cat) return;
        const catCode  = cat.replace(/[^A-Za-z]/g,'').substring(0,4).toUpperCase();
        const nameCode = name.replace(/[^A-Za-z0-9]/g,'').substring(0,4).toUpperCase();
        const num      = String(Math.floor(Math.random() * 900) + 100);
        document.getElementById('sku-hint').textContent = 'Suggested: ' + catCode + '-' + nameCode + '-' + num;
    }
    document.getElementById('name').addEventListener('blur', generateSku);
    document.getElementById('category').addEventListener('change', generateSku);
</script>
<!-- Dropify JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
<script>
    $('.dropify').dropify({
        messages: {
            default:  'Drag & drop an image or <strong>click to browse</strong>',
            replace:  'Drag & drop or click to replace',
            remove:   'Remove',
            error:    'Oops, something went wrong.'
        },
        error: {
            fileSize: 'File too large (max 2 MB).',
            minWidth: false, maxWidth: false,
            minHeight: false, maxHeight: false,
            imageFormat: 'Unsupported format. Use JPG, PNG, WEBP, or GIF.'
        }
    });
</script>
@endsection
