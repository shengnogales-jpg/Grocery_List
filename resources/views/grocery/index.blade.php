@extends('layouts.app')

@section('title', 'My Grocery List')
@section('page-title', 'My Grocery List')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">My Grocery List</h5>
        <small class="text-muted">Manage your grocery items</small>
    </div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="bi bi-plus-lg me-1"></i> Add Item
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Qty / Unit</th>
                        <th>Est. Price</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr class="{{ $item->is_purchased ? 'table-success' : '' }}">
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">
                            @if($item->is_purchased)
                                <s>{{ $item->item_name }}</s>
                            @else
                                {{ $item->item_name }}
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-secondary">{{ $item->category }}</span>
                        </td>
                        <td>{{ $item->quantity }} {{ $item->unit }}</td>
                        <td>
                            @if($item->estimated_price)
                                ₱{{ number_format($item->estimated_price, 2) }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($item->is_purchased)
                                <span class="badge bg-success">Purchased</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $item->notes ?? '—' }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editItemModal{{ $item->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteItemModal{{ $item->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Edit Item Modal -->
                    <div class="modal fade" id="editItemModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('grocery.update', $item) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Item</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Item Name</label>
                                                <input type="text" name="item_name" class="form-control" value="{{ $item->item_name }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Category</label>
                                                <select name="category" class="form-select" required>
                                                    @foreach(['Vegetables','Fruits','Meat & Seafood','Dairy','Beverages','Snacks','Condiments','Grains & Pasta','Household','Others'] as $cat)
                                                        <option value="{{ $cat }}" {{ $item->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Quantity</label>
                                                <input type="number" name="quantity" class="form-control" value="{{ $item->quantity }}" min="1" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Unit</label>
                                                <select name="unit" class="form-select" required>
                                                    @foreach(['pcs','kg','g','L','mL','pack','box','can','bottle','dozen'] as $unit)
                                                        <option value="{{ $unit }}" {{ $item->unit == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Estimated Price (₱)</label>
                                                <input type="number" name="estimated_price" class="form-control" value="{{ $item->estimated_price }}" step="0.01" min="0">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Status</label>
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" name="is_purchased" id="purchased{{ $item->id }}" {{ $item->is_purchased ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="purchased{{ $item->id }}">Mark as Purchased</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Notes</label>
                                                <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes...">{{ $item->notes }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Item Modal -->
                    <div class="modal fade" id="deleteItemModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Delete Item</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-0">Remove <strong>{{ $item->item_name }}</strong> from your list?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                    <form method="POST" action="{{ route('grocery.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-cart fs-2 d-block mb-2"></i>
                            Your grocery list is empty. Add some items!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('grocery.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Grocery Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                            <input type="text" name="item_name" class="form-control @error('item_name') is-invalid @enderror"
                                   value="{{ old('item_name') }}" placeholder="e.g. Rice, Eggs, Milk" required>
                            @error('item_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Select category</option>
                                @foreach(['Vegetables','Fruits','Meat & Seafood','Dairy','Beverages','Snacks','Condiments','Grains & Pasta','Household','Others'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 1) }}" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select" required>
                                @foreach(['pcs','kg','g','L','mL','pack','box','can','bottle','dozen'] as $unit)
                                    <option value="{{ $unit }}" {{ old('unit') == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Estimated Price (₱) <small class="text-muted">optional</small></label>
                            <input type="number" name="estimated_price" class="form-control"
                                   value="{{ old('estimated_price') }}" step="0.01" min="0" placeholder="0.00">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes <small class="text-muted">optional</small></label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Brand, size, or other details...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Add Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    @if($errors->any())
        var addModal = new bootstrap.Modal(document.getElementById('addItemModal'));
        addModal.show();
    @endif
</script>
@endsection
