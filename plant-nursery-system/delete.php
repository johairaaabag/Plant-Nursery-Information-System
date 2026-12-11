<?php
require __DIR__ . '/config.php';
$id = valid_id($_GET['id'] ?? $_POST['id'] ?? null);
$plant = $id ? find_plant($pdo, $id) : null;
if (!$plant) {
    render_header($pdo);
    echo '<section class="panel-card"><div class="panel-header"><h2 class="panel-title">Record not found</h2></div><p style="color:var(--cream-muted);">Record not found. The requested plant record does not exist or the ID is invalid.</p><a class="btn btn-primary" href="index.php">Back</a></section>';
    render_footer();
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $stmt = $pdo->prepare('DELETE FROM plants WHERE id = :id');
    $stmt->execute(['id' => $id]);
    set_flash('Plant record deleted successfully.');
    redirect('index.php');
}
render_header($pdo);
?>
<section class="panel-card">
    <div class="panel-header"><h2 class="panel-title">Confirm Delete Plant Record</h2><span class="id-pill">ID #<?= h($plant['id']) ?></span></div>
    <div class="confirm-panel">
        <p class="confirm-lead">Are you sure you want to delete this plant record?</p>
        <div class="confirm-summary">
            <div class="confirm-box-item"><span class="detail-key">Plant Name</span><span class="detail-val"><?= h($plant['plant_name']) ?></span></div>
            <div class="confirm-box-item"><span class="detail-key">Growing Area</span><span class="detail-val"><?= h($plant['growing_area']) ?></span></div>
        </div>
    </div>
    <form method="post"><input type="hidden" name="id" value="<?= h($plant['id']) ?>"><div class="form-footer"><button type="submit" name="confirm_delete" value="1" class="btn btn-danger-glow">Confirm Delete</button><a class="btn" href="index.php">Cancel</a></div></form>
</section>
<?php render_footer(); ?>
