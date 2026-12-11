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
$values = $plant;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$submitted, $errors] = validate_plant($_POST);
    $values = array_merge($plant, $submitted);
    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE plants SET plant_name = :plant_name, variety = :variety, growing_area = :growing_area, quantity = :quantity WHERE id = :id');
        $stmt->execute(['plant_name' => $submitted['plant_name'], 'variety' => $submitted['variety'], 'growing_area' => $submitted['growing_area'], 'quantity' => (int)$submitted['quantity'], 'id' => $id]);
        set_flash('Plant record #' . $id . ' updated successfully.');
        redirect('index.php');
    }
}
render_header($pdo);
render_plant_form($values, $errors, 'edit');
render_footer();
