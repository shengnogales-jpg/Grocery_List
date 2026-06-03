<?php $__env->startSection('title', 'My Grocery List'); ?>
<?php $__env->startSection('page-title', 'My Grocery List'); ?>

<?php $__env->startSection('content'); ?>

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
                    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="<?php echo e($item->is_purchased ? 'table-success' : ''); ?>">
                        <td class="ps-4"><?php echo e($loop->iteration); ?></td>
                        <td class="fw-semibold">
                            <?php if($item->is_purchased): ?>
                                <s><?php echo e($item->item_name); ?></s>
                            <?php else: ?>
                                <?php echo e($item->item_name); ?>

                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-secondary"><?php echo e($item->category); ?></span>
                        </td>
                        <td><?php echo e($item->quantity); ?> <?php echo e($item->unit); ?></td>
                        <td>
                            <?php if($item->estimated_price): ?>
                                ₱<?php echo e(number_format($item->estimated_price, 2)); ?>

                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($item->is_purchased): ?>
                                <span class="badge bg-success">Purchased</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?php echo e($item->notes ?? '—'); ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editItemModal<?php echo e($item->id); ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteItemModal<?php echo e($item->id); ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Edit Item Modal -->
                    <div class="modal fade" id="editItemModal<?php echo e($item->id); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="<?php echo e(route('grocery.update', $item)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Item</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Item Name</label>
                                                <input type="text" name="item_name" class="form-control" value="<?php echo e($item->item_name); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Category</label>
                                                <select name="category" class="form-select" required>
                                                    <?php $__currentLoopData = ['Vegetables','Fruits','Meat & Seafood','Dairy','Beverages','Snacks','Condiments','Grains & Pasta','Household','Others']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($cat); ?>" <?php echo e($item->category == $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Quantity</label>
                                                <input type="number" name="quantity" class="form-control" value="<?php echo e($item->quantity); ?>" min="1" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Unit</label>
                                                <select name="unit" class="form-select" required>
                                                    <?php $__currentLoopData = ['pcs','kg','g','L','mL','pack','box','can','bottle','dozen']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($unit); ?>" <?php echo e($item->unit == $unit ? 'selected' : ''); ?>><?php echo e($unit); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Estimated Price (₱)</label>
                                                <input type="number" name="estimated_price" class="form-control" value="<?php echo e($item->estimated_price); ?>" step="0.01" min="0">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Status</label>
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" name="is_purchased" id="purchased<?php echo e($item->id); ?>" <?php echo e($item->is_purchased ? 'checked' : ''); ?>>
                                                    <label class="form-check-label" for="purchased<?php echo e($item->id); ?>">Mark as Purchased</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Notes</label>
                                                <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes..."><?php echo e($item->notes); ?></textarea>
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
                    <div class="modal fade" id="deleteItemModal<?php echo e($item->id); ?>" tabindex="-1">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Delete Item</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-0">Remove <strong><?php echo e($item->item_name); ?></strong> from your list?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                    <form method="POST" action="<?php echo e(route('grocery.destroy', $item)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-cart fs-2 d-block mb-2"></i>
                            Your grocery list is empty. Add some items!
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?php echo e(route('grocery.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Grocery Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                            <input type="text" name="item_name" class="form-control <?php $__errorArgs = ['item_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('item_name')); ?>" placeholder="e.g. Rice, Eggs, Milk" required>
                            <?php $__errorArgs = ['item_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">Select category</option>
                                <?php $__currentLoopData = ['Vegetables','Fruits','Meat & Seafood','Dairy','Beverages','Snacks','Condiments','Grains & Pasta','Household','Others']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat); ?>" <?php echo e(old('category') == $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control" value="<?php echo e(old('quantity', 1)); ?>" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select" required>
                                <?php $__currentLoopData = ['pcs','kg','g','L','mL','pack','box','can','bottle','dozen']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($unit); ?>" <?php echo e(old('unit') == $unit ? 'selected' : ''); ?>><?php echo e($unit); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Estimated Price (₱) <small class="text-muted">optional</small></label>
                            <input type="number" name="estimated_price" class="form-control"
                                   value="<?php echo e(old('estimated_price')); ?>" step="0.01" min="0" placeholder="0.00">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes <small class="text-muted">optional</small></label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Brand, size, or other details..."><?php echo e(old('notes')); ?></textarea>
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

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    <?php if($errors->any()): ?>
        var addModal = new bootstrap.Modal(document.getElementById('addItemModal'));
        addModal.show();
    <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\grocery-list\resources\views/grocery/index.blade.php ENDPATH**/ ?>