<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("SELECT 1 AS ok");
$row = $stmt->fetch();

echo "DB OK: " . $row['ok'];
