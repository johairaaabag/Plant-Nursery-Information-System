<?php
require __DIR__ . '/config.php';
$stmt = $pdo->query('SELECT id, plant_name, variety, growing_area, quantity FROM plants ORDER BY id DESC');
$plants = $stmt->fetchAll();
render_header($pdo, 'list');
?>
<section class="panel-card">
    <div class="panel-header"><h2 class="panel-title">Plant Records</h2></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Plant Name</th><th>Variety</th><th>Growing Area</th><th>Quantity</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (!$plants): ?><tr><td colspan="6" class="empty-state">No records found</td></tr>
            <?php else: foreach ($plants as $plant): ?>
                <tr>
                    <td><span class="id-pill">#<?= h($plant['id']) ?></span></td>
                    <td><strong><?= h($plant['plant_name']) ?></strong></td>
                    <td><?= h($plant['variety']) ?></td>
                    <td><?= h($plant['growing_area']) ?></td>
                    <td><span class="qty-badge <?= (int)$plant['quantity'] === 0 ? 'is-zero' : '' ?>"><?= h($plant['quantity']) ?></span></td>
                    <td class="actions-cell"><a class="btn btn-sm" href="view.php?id=<?= h($plant['id']) ?>">View</a><a class="btn btn-sm" href="edit.php?id=<?= h($plant['id']) ?>">Edit</a><a class="btn btn-sm btn-danger-glow" href="delete.php?id=<?= h($plant['id']) ?>">Delete</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php render_footer(); ?>
