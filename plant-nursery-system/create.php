<?php
require __DIR__ . '/config.php';
$values = ['plant_name' => '', 'variety' => '', 'growing_area' => '', 'quantity' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validate_plant($_POST);
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO plants (plant_name, variety, growing_area, quantity) VALUES (:plant_name, :variety, :growing_area, :quantity)');
        $stmt->execute(['plant_name' => $values['plant_name'], 'variety' => $values['variety'], 'growing_area' => $values['growing_area'], 'quantity' => (int)$values['quantity']]);
        set_flash('Plant record added successfully.');
        redirect('index.php');
    }
}
render_header($pdo);
render_plant_form($values, $errors, 'create');
render_footer();
