@extends('layouts.app')

@section('title', 'Inventory')
@section('topbar-title', 'Inventory Dashboard')
@section('breadcrumb', 'Home / Inventory')

@section('content')

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Items</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-icon">📦</div>
    </div>
    <div class="stat-card success">
        <div class="stat-label">In Stock</div>
        <div class="stat-value">{{ $stats['in_stock'] }}</div>
        <div class="stat-icon">✅</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-label">Low Stock</div>
        <div class="stat-value">{{ $stats['low_stock'] }}</div>
        <div class="stat-icon">⚠️</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">Out of Stock</div>
        <div class="stat-value">{{ $stats['out_of_stock'] }}</div>
        <div class="stat-icon">🚫</div>
    </div>
    <div class="stat-card value">
        <div class="stat-label">Total Value</div>
        <div class="stat-value" style="font-size:1.4rem;">₹{{ number_format($stats['total_value'], 2) }}</div>
        <div class="stat-icon">💰</div>
    </div>
</div>

<!-- Table card -->
<div class="card">
    <div class="card-header">
        <div class="card-title">All Items</div>
        <a href="{{ route('inventory.create') }}" class="btn btn-primary" id="btn-add-item">
            <span>➕</span> Add Item
        </a>
    </div>
    <div class="card-body" style="padding-bottom:0;">

        <!-- Filters -->
        <form method="GET" action="{{ route('inventory.index') }}" id="filter-form">
            <div class="search-row">
                <div class="search-group">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="search" id="search-input" class="form-control"
                           placeholder="Search name, SKU, category…"
                           value="{{ request('search') }}">
                </div>
                <select name="status" id="filter-status" class="form-control" style="max-width:160px;" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="in_stock"     {{ request('status') === 'in_stock'     ? 'selected' : '' }}>In Stock</option>
                    <option value="low_stock"    {{ request('status') === 'low_stock'    ? 'selected' : '' }}>Low Stock</option>
                    <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>
                <select name="category" id="filter-category" class="form-control" style="max-width:180px;" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\InventoryItem::categories() as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-ghost btn-sm">Search</button>
                @if(request()->anyFilled(['search','status','category']))
                <a href="{{ route('inventory.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
                @endif
            </div>
        </form>

        @if($items->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <div class="empty-title">No items found</div>
            <div class="empty-desc">
                @if(request()->anyFilled(['search','status','category']))
                    No items match your current filters. Try adjusting your search.
                @else
                    Your inventory is empty. Start by adding your first item.
                @endif
            </div>
            <a href="{{ route('inventory.create') }}" class="btn btn-primary" id="btn-add-first">➕ Add First Item</a>
        </div>
        @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $index => $item)
                    <tr>
                        <td style="color:var(--text-muted);font-size:.78rem;">{{ $items->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('inventory.show', $item) }}" style="color:var(--text);font-weight:600;text-decoration:none;">
                                {{ $item->name }}
                            </a>
                        </td>
                        <td style="font-family:monospace;font-size:.8rem;color:var(--accent-2);">{{ $item->sku }}</td>
                        <td style="color:var(--text-muted);">{{ $item->category }}</td>
                        <td style="font-weight:600;">{{ $item->quantity }}</td>
                        <td style="font-weight:600;">₹{{ number_format($item->price, 2) }}</td>
                        <td><span class="badge {{ $item->status_badge }}">{{ $item->status_label }}</span></td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('inventory.show', $item) }}" class="btn btn-ghost btn-sm btn-icon" title="View" id="btn-view-{{ $item->id }}">👁</a>
                                <a href="{{ route('inventory.edit', $item) }}" class="btn btn-ghost btn-sm btn-icon" title="Edit" id="btn-edit-{{ $item->id }}">✏️</a>
                                <button onclick="confirmDelete({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ route('inventory.destroy', $item) }}')"
                                    class="btn btn-danger-outline btn-sm btn-icon" title="Delete" id="btn-delete-{{ $item->id }}">🗑</button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
        <div class="pagination-wrap">
            {{ $items->links() }}
        </div>
        @endif
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Submit search on enter
    document.getElementById('search-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') document.getElementById('filter-form').submit();
    });
</script>
@endsection
