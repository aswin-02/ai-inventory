@extends('layouts.app')

@section('title', 'Edit Item')
@section('topbar-title', 'Edit Item')
@section('breadcrumb', 'Home / Inventory / Edit')

@section('content')
<div class="card" style="max-width:800px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">✏️ Edit — {{ $inventory->name }}</div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('inventory.show', $inventory) }}" class="btn btn-ghost btn-sm">👁 View</a>
            <a href="{{ route('inventory.index') }}" class="btn btn-ghost btn-sm">← Back</a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('inventory.update', $inventory) }}" id="edit-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">

                <!-- Name -->
                <div class="form-group">
                    <label for="name">Item Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="name" id="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           value="{{ old('name', $inventory->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- SKU -->
                <div class="form-group">
                    <label for="sku">SKU <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="sku" id="sku" class="form-control {{ $errors->has('sku') ? 'is-invalid' : '' }}"
                           value="{{ old('sku', $inventory->sku) }}" required>
                    @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category">Category <span style="color:var(--danger)">*</span></label>
                    <select name="category" id="category" class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}" required>
                        <option value="">Select category…</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $inventory->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="status">Status <span style="color:var(--danger)">*</span></label>
                    <select name="status" id="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" required>
                        <option value="in_stock"     {{ old('status', $inventory->status) === 'in_stock'     ? 'selected' : '' }}>In Stock</option>
                        <option value="low_stock"    {{ old('status', $inventory->status) === 'low_stock'    ? 'selected' : '' }}>Low Stock</option>
                        <option value="out_of_stock" {{ old('status', $inventory->status) === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Quantity -->
                <div class="form-group">
                    <label for="quantity">Quantity <span style="color:var(--danger)">*</span></label>
                    <input type="number" name="quantity" id="quantity" class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}"
                           min="0" value="{{ old('quantity', $inventory->quantity) }}" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Price -->
                <div class="form-group">
                    <label for="price">Price (₹) <span style="color:var(--danger)">*</span></label>
                    <input type="number" name="price" id="price" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                           min="0" step="0.01" value="{{ old('price', $inventory->price) }}" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Description -->
                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              placeholder="Optional description…">{{ old('description', $inventory->description) }}</textarea>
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
                           @if($inventory->image) data-default-file="{{ asset('storage/' . $inventory->image) }}" @endif
                           accept="image/*">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($inventory->image)
                    <div style="margin-top:8px;display:flex;align-items:center;gap:10px;">
                        <label style="display:flex;align-items:center;gap:6px;font-size:.8rem;color:var(--text-muted);cursor:pointer;">
                            <input type="checkbox" name="remove_image" id="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }}
                                   style="accent-color:var(--danger);width:14px;height:14px;">
                            Remove current image
                        </label>
                    </div>
                    @endif
                </div>

            </div>

            <!-- Total preview -->
            <div style="margin:20px 0;padding:14px 16px;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:.85rem;color:var(--text-muted);">Total Inventory Value for this Item</span>
                <span id="total-preview" style="font-size:1.1rem;font-weight:700;color:var(--accent-2);">₹0.00</span>
            </div>

            <div style="display:flex;gap:12px;justify-content:space-between;margin-top:4px;align-items:center;">
                <button type="button" onclick="confirmDelete({{ $inventory->id }}, '{{ addslashes($inventory->name) }}', '{{ route('inventory.destroy', $inventory) }}')"
                    class="btn btn-danger-outline btn-sm" id="btn-delete-item">🗑 Delete Item</button>
                <div style="display:flex;gap:10px;">
                    <a href="{{ route('inventory.index') }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="btn-submit-edit">💾 Save Changes</button>
                </div>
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
    function updateTotal() {
        const qty   = parseFloat(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('price').value)    || 0;
        document.getElementById('total-preview').textContent = '₹' + (qty * price).toLocaleString('en-IN', { minimumFractionDigits: 2 });
    }
    document.getElementById('quantity').addEventListener('input', updateTotal);
    document.getElementById('price').addEventListener('input', updateTotal);
    updateTotal();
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

    // When Dropify clears the image, auto-check the remove_image checkbox
    // Must be bound directly on the element (not on the plugin instance)
    $('#image').on('dropify.afterClear', function() {
        var cb = document.getElementById('remove_image');
        if (cb) cb.checked = true;
    });

    // If user selects a new image after clearing, uncheck remove_image
    $('#image').on('change', function() {
        if (this.files && this.files.length > 0) {
            var cb = document.getElementById('remove_image');
            if (cb) cb.checked = false;
        }
    });
</script>
@endsection
