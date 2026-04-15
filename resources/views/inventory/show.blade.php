@extends('layouts.app')

@section('title', $inventory->name)
@section('topbar-title', $inventory->name)
@section('breadcrumb', 'Home / Inventory / ' . $inventory->name)

@section('content')
<div style="max-width:800px;margin:0 auto;">

    <!-- Header actions -->
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <a href="{{ route('inventory.index') }}" class="btn btn-ghost btn-sm">← Back to Inventory</a>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('inventory.edit', $inventory) }}" class="btn btn-primary btn-sm" id="btn-edit-view">✏️ Edit</a>
            <button onclick="confirmDelete({{ $inventory->id }}, '{{ addslashes($inventory->name) }}', '{{ route('inventory.destroy', $inventory) }}')"
                class="btn btn-danger-outline btn-sm" id="btn-delete-view">🗑 Delete</button>
        </div>
    </div>

    <!-- Hero card -->
    <div class="card" style="margin-bottom:16px;">
        <div style="padding:28px 24px;display:flex;align-items:flex-start;gap:20px;border-bottom:1px solid var(--border);">
            <div style="width:60px;height:60px;border-radius:14px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:grid;place-items:center;font-size:1.8rem;flex-shrink:0;">
                📦
            </div>
            <div style="flex:1;">
                <h1 style="font-size:1.4rem;font-weight:700;color:var(--text);margin-bottom:4px;">{{ $inventory->name }}</h1>
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                    <span style="font-family:monospace;font-size:.82rem;color:var(--accent-2);background:rgba(108,99,255,.1);padding:3px 10px;border-radius:20px;">{{ $inventory->sku }}</span>
                    <span class="badge {{ $inventory->status_badge }}">{{ $inventory->status_label }}</span>
                    <span style="font-size:.82rem;color:var(--text-muted);">{{ $inventory->category }}</span>
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px;">Unit Price</div>
                <div style="font-size:1.6rem;font-weight:800;color:var(--text);">₹{{ number_format($inventory->price, 2) }}</div>
            </div>
        </div>

        <!-- Detail rows -->
        <div class="card-body">
            <div class="detail-row">
                <span class="detail-label">Quantity in Stock</span>
                <span class="detail-value" style="font-size:1.2rem;font-weight:800;">{{ $inventory->quantity }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Inventory Value</span>
                <span class="detail-value" style="color:var(--accent-2);font-weight:700;font-size:1.1rem;">
                    ₹{{ number_format($inventory->price * $inventory->quantity, 2) }}
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Category</span>
                <span class="detail-value">{{ $inventory->category }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="badge {{ $inventory->status_badge }}">{{ $inventory->status_label }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Created At</span>
                <span class="detail-value">{{ $inventory->created_at->format('d M Y, h:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Last Updated</span>
                <span class="detail-value">{{ $inventory->updated_at->diffForHumans() }}</span>
            </div>

            @if($inventory->description)
            <div style="margin-top:20px;">
                <div style="font-size:.8rem;color:var(--text-muted);font-weight:500;margin-bottom:8px;">Description</div>
                <div class="description-box">{{ $inventory->description }}</div>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection
