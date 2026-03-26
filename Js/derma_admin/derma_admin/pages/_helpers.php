<?php
require_once __DIR__ . '/../config/db.php';

function fetchAll($pdo, $sql) {
    try {
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}
function fetchOne($pdo, $sql) {
    try {
        return $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return null;
    }
}
?>
