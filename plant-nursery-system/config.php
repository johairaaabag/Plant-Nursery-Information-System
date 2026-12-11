<?php
declare(strict_types=1);

session_start();

$host = '127.0.0.1';
$dbname = 'plant_nursery_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config.php and make sure MySQL is running.');
}

function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function set_flash(string $message): void
{
    $_SESSION['flash_message'] = $message;
}

function get_flash(): string
{
    $message = $_SESSION['flash_message'] ?? '';
    unset($_SESSION['flash_message']);
    return (string)$message;
}

function get_metrics(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT COUNT(*) AS entries, COALESCE(SUM(quantity), 0) AS quantity, COUNT(DISTINCT LOWER(growing_area)) AS areas FROM plants');
    return $stmt->fetch() ?: ['entries' => 0, 'quantity' => 0, 'areas' => 0];
}

function render_header(PDO $pdo, string $active = ''): void
{
    $metrics = get_metrics($pdo);
    $flash = get_flash();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Plant Nursery Information System</title>
        <style>
:root {
            --bg-void: #120d0a;
            --bg-surface: #1b130f;
            --bg-elevated: #241914;
            --bg-row-alt: #1f1611;
            --bg-row-hover: #2c1e17;
            --cream-primary: #f5ede3;
            --cream-muted: #c7b8a8;
            --terracotta: #c85a32;
            --terracotta-bright: #e06d44;
            --terracotta-glow: rgba(224, 109, 68, 0.42);
            --terracotta-soft: rgba(200, 90, 50, 0.16);
            --cream-glow: rgba(245, 237, 227, 0.22);
            --border-subtle: rgba(224, 109, 68, 0.34);
            --radius: 10px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: "Inter", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            color: var(--cream-primary);
            background-color: var(--bg-void);
            background-image:
                radial-gradient(circle at 12% 0%, rgba(224, 109, 68, 0.14), transparent 36%),
                radial-gradient(circle at 88% 10%, rgba(245, 237, 227, 0.06), transparent 32%);
        }

        .dashboard-shell {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 22px 28px 36px 28px;
        }

        .top-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 24px;
            margin-bottom: 20px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius);
            box-shadow:
                0 0 24px rgba(200, 90, 50, 0.14),
                inset 0 1px 0 rgba(245, 237, 227, 0.08);
        }

        .brand-block {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-emblem {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--terracotta-soft);
            border: 1px solid var(--terracotta-bright);
            box-shadow: 0 0 14px var(--terracotta-glow);
            color: var(--cream-primary);
            flex-shrink: 0;
        }

        .brand-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: var(--cream-primary);
            text-shadow: 0 0 14px rgba(245, 237, 227, 0.25);
        }

        .nav-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .metrics-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .metric-tile {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 0 16px rgba(0, 0, 0, 0.45);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .metric-tile:hover {
            border-color: var(--terracotta-bright);
            box-shadow: 0 0 18px rgba(224, 109, 68, 0.2);
        }

        .metric-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: var(--cream-muted);
            font-weight: 600;
        }

        .metric-value {
            font-size: 22px;
            font-weight: 700;
            color: var(--cream-primary);
            text-shadow: 0 0 12px rgba(224, 109, 68, 0.4);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
            background-color: var(--bg-elevated);
            color: var(--cream-primary);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn:hover {
            border-color: var(--cream-primary);
            background-color: #2f2019;
            box-shadow: 0 0 14px var(--cream-glow);
        }

        .btn-primary {
            background-color: var(--terracotta);
            border-color: var(--terracotta-bright);
            color: var(--cream-primary);
            box-shadow: 0 0 14px rgba(200, 90, 50, 0.45);
        }

        .btn-primary:hover {
            background-color: var(--terracotta-bright);
            border-color: var(--cream-primary);
            box-shadow: 0 0 20px rgba(224, 109, 68, 0.72);
        }

        .btn-danger-glow {
            background-color: #361710;
            border-color: var(--terracotta-bright);
            color: var(--cream-primary);
            box-shadow: 0 0 12px rgba(224, 109, 68, 0.32);
        }

        .btn-danger-glow:hover {
            background-color: var(--terracotta);
            box-shadow: 0 0 18px rgba(224, 109, 68, 0.68);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 6px;
        }

        .status-banner {
            padding: 12px 18px;
            margin-bottom: 18px;
            border-radius: var(--radius);
            border: 1px solid var(--cream-primary);
            background-color: rgba(245, 237, 227, 0.08);
            color: var(--cream-primary);
            font-weight: 600;
            box-shadow: 0 0 16px rgba(245, 237, 227, 0.16);
        }

        .field-error {
            font-size: 13px;
            font-weight: 600;
            color: var(--terracotta-bright);
            margin-top: 2px;
        }

        .input-control.has-error {
            border-color: var(--terracotta-bright);
            box-shadow: 0 0 12px var(--terracotta-glow);
        }

        .panel-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius);
            padding: 22px 24px;
            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.55),
                0 0 22px rgba(200, 90, 50, 0.1);
        }

        .panel-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(245, 237, 227, 0.12);
        }

        .panel-title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: var(--cream-primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-title::before {
            content: "";
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--terracotta-bright);
            box-shadow: 0 0 10px var(--terracotta-bright);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid rgba(224, 109, 68, 0.25);
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 680px;
        }

        thead th {
            background-color: var(--bg-elevated);
            color: var(--cream-primary);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 13px 16px;
            border-bottom: 1px solid var(--terracotta-bright);
        }

        tbody td {
            padding: 13px 16px;
            border-bottom: 1px solid rgba(245, 237, 227, 0.08);
            color: var(--cream-primary);
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: var(--bg-row-alt);
        }

        tbody tr:hover {
            background-color: var(--bg-row-hover);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .id-pill {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            color: var(--cream-primary);
            background-color: rgba(200, 90, 50, 0.22);
            border: 1px solid rgba(224, 109, 68, 0.45);
        }

        .qty-badge {
            display: inline-block;
            min-width: 42px;
            text-align: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13px;
            background-color: rgba(245, 237, 227, 0.08);
            border: 1px solid rgba(245, 237, 227, 0.24);
            color: var(--cream-primary);
        }

        .qty-badge.is-zero {
            border-color: var(--terracotta-bright);
            color: var(--terracotta-bright);
            box-shadow: 0 0 10px rgba(224, 109, 68, 0.25);
        }

        .actions-cell {
            white-space: nowrap;
        }

        .actions-cell .btn {
            margin-right: 6px;
        }

        .actions-cell .btn:last-child {
            margin-right: 0;
        }

        .empty-state {
            text-align: center;
            padding: 32px 16px;
            color: var(--cream-muted);
            font-size: 15px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 24px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-field.full-span {
            grid-column: 1 / -1;
        }

        .form-field label {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: var(--cream-primary);
        }

        .input-control {
            width: 100%;
            padding: 11px 14px;
            font-size: 15px;
            font-family: inherit;
            color: var(--cream-primary);
            background-color: var(--bg-void);
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--terracotta-bright);
            box-shadow: 0 0 14px var(--terracotta-glow);
        }

        .readonly-field {
            padding: 10px 14px;
            border-radius: 8px;
            background-color: var(--bg-elevated);
            border: 1px solid rgba(245, 237, 227, 0.14);
            color: var(--cream-muted);
            font-weight: 700;
        }

        .form-footer {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid rgba(245, 237, 227, 0.1);
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .detail-item {
            padding: 14px 16px;
            border-radius: 8px;
            background-color: var(--bg-elevated);
            border: 1px solid rgba(245, 237, 227, 0.12);
        }

        .detail-item.full-span {
            grid-column: 1 / -1;
        }

        .detail-key {
            display: block;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--cream-muted);
            margin-bottom: 4px;
        }

        .detail-val {
            font-size: 16px;
            font-weight: 600;
            color: var(--cream-primary);
        }

        .confirm-panel {
            padding: 18px 20px;
            border-radius: 8px;
            background-color: rgba(200, 90, 50, 0.12);
            border: 1px solid var(--terracotta-bright);
            box-shadow: 0 0 18px rgba(224, 109, 68, 0.24);
        }

        .confirm-lead {
            margin: 0 0 14px 0;
            font-size: 15px;
            font-weight: 600;
            color: var(--cream-primary);
        }

        .confirm-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .confirm-box-item {
            padding: 12px 14px;
            border-radius: 8px;
            background-color: var(--bg-void);
            border: 1px solid rgba(245, 237, 227, 0.16);
        }

        @media (max-width: 768px) {
            .dashboard-shell {
                padding: 14px 14px 28px 14px;
            }

            .top-bar {
                padding: 14px 16px;
            }

            .metrics-strip,
            .form-grid,
            .detail-grid,
            .confirm-summary {
                grid-template-columns: 1fr;
            }

            .panel-card {
                padding: 16px;
            }
        }

        </style>
    </head>
    <body>
    <div class="dashboard-shell">
        <header class="top-bar">
            <div class="brand-block">
                <div class="brand-emblem" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 20h10"></path><path d="M10 20c5.5-2.5.8-6.4 3-10"></path>
                        <path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"></path>
                        <path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"></path>
                    </svg>
                </div>
                <div><h1 class="brand-title">Plant Nursery Information System</h1></div>
            </div>
            <nav class="nav-actions" aria-label="Primary Navigation">
                <a class="btn <?= $active === 'list' ? 'btn-primary' : '' ?>" href="index.php">Plant Records</a>
                <a class="btn btn-primary" href="create.php">+ Add New</a>
            </nav>
        </header>
        <section class="metrics-strip" aria-label="Nursery Overview">
            <div class="metric-tile"><span class="metric-label">Total Plant Entries</span><span class="metric-value"><?= h($metrics['entries']) ?></span></div>
            <div class="metric-tile"><span class="metric-label">Total Plant Quantity</span><span class="metric-value"><?= h($metrics['quantity']) ?></span></div>
            <div class="metric-tile"><span class="metric-label">Active Growing Areas</span><span class="metric-value"><?= h($metrics['areas']) ?></span></div>
        </section>
        <?php if ($flash !== ''): ?><div class="status-banner" role="status"><?= h($flash) ?></div><?php endif; ?>
        <main>
    <?php
}

function render_footer(): void
{
    ?>
        </main>
    </div>
    </body>
    </html>
    <?php
}

function find_plant(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, plant_name, variety, growing_area, quantity FROM plants WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $plant = $stmt->fetch();
    return $plant ?: null;
}

function valid_id(mixed $raw): ?int
{
    $value = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value === false ? null : $value;
}

function validate_plant(array $input): array
{
    $values = [
        'plant_name' => trim((string)($input['plant_name'] ?? '')),
        'variety' => trim((string)($input['variety'] ?? '')),
        'growing_area' => trim((string)($input['growing_area'] ?? '')),
        'quantity' => trim((string)($input['quantity'] ?? '')),
    ];
    $errors = [];
    if ($values['plant_name'] === '') $errors['plant_name'] = 'Plant Name is required.';
    elseif (mb_strlen($values['plant_name']) > 150) $errors['plant_name'] = 'Plant Name must not exceed 150 characters.';
    if ($values['variety'] === '') $errors['variety'] = 'Variety is required.';
    elseif (mb_strlen($values['variety']) > 100) $errors['variety'] = 'Variety must not exceed 100 characters.';
    if ($values['growing_area'] === '') $errors['growing_area'] = 'Growing Area is required.';
    elseif (mb_strlen($values['growing_area']) > 50) $errors['growing_area'] = 'Growing Area must not exceed 50 characters.';
    if ($values['quantity'] === '') $errors['quantity'] = 'Quantity is required.';
    elseif (!preg_match('/^\d+$/', $values['quantity']) || filter_var($values['quantity'], FILTER_VALIDATE_INT) === false) $errors['quantity'] = 'Quantity must be a whole number greater than or equal to zero.';
    return [$values, $errors];
}

function render_plant_form(array $values, array $errors, string $mode): void
{
    $isEdit = $mode === 'edit';
    ?>
    <section class="panel-card">
        <div class="panel-header"><h2 class="panel-title"><?= $isEdit ? 'Edit Plant Record' : 'Add New Plant Record' ?></h2>
            <?php if ($isEdit): ?><span class="id-pill">ID #<?= h($values['id']) ?></span><?php endif; ?>
        </div>
        <form method="post" novalidate>
            <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= h($values['id']) ?>"><?php endif; ?>
            <div class="form-grid">
                <?php if ($isEdit): ?><div class="form-field full-span"><label>Record ID</label><div class="readonly-field">#<?= h($values['id']) ?></div></div><?php endif; ?>
                <div class="form-field"><label for="plant_name">Plant Name</label><input class="input-control <?= isset($errors['plant_name']) ? 'has-error' : '' ?>" type="text" id="plant_name" name="plant_name" maxlength="150" value="<?= h($values['plant_name']) ?>"><?php if (isset($errors['plant_name'])): ?><span class="field-error"><?= h($errors['plant_name']) ?></span><?php endif; ?></div>
                <div class="form-field"><label for="variety">Variety</label><input class="input-control <?= isset($errors['variety']) ? 'has-error' : '' ?>" type="text" id="variety" name="variety" maxlength="100" value="<?= h($values['variety']) ?>"><?php if (isset($errors['variety'])): ?><span class="field-error"><?= h($errors['variety']) ?></span><?php endif; ?></div>
                <div class="form-field"><label for="growing_area">Growing Area</label><input class="input-control <?= isset($errors['growing_area']) ? 'has-error' : '' ?>" type="text" id="growing_area" name="growing_area" maxlength="50" value="<?= h($values['growing_area']) ?>"><?php if (isset($errors['growing_area'])): ?><span class="field-error"><?= h($errors['growing_area']) ?></span><?php endif; ?></div>
                <div class="form-field"><label for="quantity">Quantity</label><input class="input-control <?= isset($errors['quantity']) ? 'has-error' : '' ?>" type="text" inputmode="numeric" id="quantity" name="quantity" value="<?= h($values['quantity']) ?>"><?php if (isset($errors['quantity'])): ?><span class="field-error"><?= h($errors['quantity']) ?></span><?php endif; ?></div>
            </div>
            <div class="form-footer"><button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Plant Record' : 'Save Plant' ?></button><a class="btn" href="index.php"><?= $isEdit ? 'Cancel' : 'Back' ?></a></div>
        </form>
    </section>
    <?php
}
