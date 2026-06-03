<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e8f5ee;">
                    <i class="bi bi-people-fill" style="color:#2d9e5f;"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 small">Total Users</p>
                    <h3 class="mb-0 fw-bold"><?php echo e($totalUsers); ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e8f0ff;">
                    <i class="bi bi-list-check" style="color:#0d6efd;"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 small">My Total Items</p>
                    <h3 class="mb-0 fw-bold"><?php echo e($totalItems); ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fff8e1;">
                    <i class="bi bi-clock" style="color:#f59e0b;"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 small">Pending Items</p>
                    <h3 class="mb-0 fw-bold"><?php echo e($pendingItems); ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e0f7fa;">
                    <i class="bi bi-check2-circle" style="color:#0891b2;"></i>
                </div>
                <div>
                    <p class="text-muted mb-0 small">Purchased</p>
                    <h3 class="mb-0 fw-bold"><?php echo e($purchasedItems); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">Items by Category</h6>
                <small class="text-muted">Your grocery items grouped by category</small>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">Items Added (Last 6 Months)</h6>
                <small class="text-muted">Monthly trend of your grocery items</small>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
<script>
    const categoryData = <?php echo json_encode($categoryData, 15, 512) ?>;
    const catLabels = categoryData.map(d => d.category);
    const catValues = categoryData.map(d => d.total);
    const catColors = ['#2d9e5f','#0d6efd','#f59e0b','#ef4444','#0891b2','#7c3aed','#f97316','#10b981'];

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: catLabels.length ? catLabels : ['No Data'],
            datasets: [{ data: catValues.length ? catValues : [1], backgroundColor: catColors, borderWidth: 2 }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    const monthlyData = <?php echo json_encode($monthlyData, 15, 512) ?>;
    const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const mLabels = monthlyData.map(d => monthNames[d.month - 1] + ' ' + d.year);
    const mValues = monthlyData.map(d => d.total);

    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: mLabels.length ? mLabels : ['No data yet'],
            datasets: [{
                label: 'Items Added',
                data: mValues.length ? mValues : [0],
                backgroundColor: '#2d9e5f',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: { legend: { display: false } }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\grocery-list\resources\views/dashboard/index.blade.php ENDPATH**/ ?>