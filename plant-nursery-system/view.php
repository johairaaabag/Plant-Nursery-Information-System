<?php
require __DIR__ . '/config.php';
$id = valid_id($_GET['id'] ?? null);
$plant = $id ? find_plant($pdo, $id) : null;
render_header($pdo);
if (!$plant): ?>
<section class="panel-card"><div class="panel-header"><h2 class="panel-title">Record not found</h2></div><p style="margin:0 0 18px;color:var(--cream-muted);">Record not found. The requested plant record does not exist or the ID is invalid.</p><a class="btn btn-primary" href="index.php">Back</a></section>
<?php else: ?>
<section class="panel-card">
    <div class="panel-header"><h2 class="panel-title">Plant Record Details</h2><span class="id-pill">ID #<?= h($plant['id']) ?></span></div>
    <div class="detail-grid">
        <div class="detail-item"><span class="detail-key">Record ID</span><span class="detail-val">#<?= h($plant['id']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Quantity</span><span class="detail-val"><?= h($plant['quantity']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Plant Name</span><span class="detail-val"><?= h($plant['plant_name']) ?></span></div>
        <div class="detail-item"><span class="detail-key">Variety</span><span class="detail-val"><?= h($plant['variety']) ?></span></div>
        <div class="detail-item full-span"><span class="detail-key">Growing Area</span><span class="detail-val"><?= h($plant['growing_area']) ?></span></div>
    </div>
    <div class="form-footer"><a class="btn btn-primary" href="edit.php?id=<?= h($plant['id']) ?>">Edit</a><a class="btn btn-danger-glow" href="delete.php?id=<?= h($plant['id']) ?>">Delete</a><a class="btn" href="index.php">Back</a></div>
</section>
<?php endif; render_footer(); ?>
