<?php
require __DIR__ . '/db.php';

function countTable($table, $where = "1") {
    global $conn;
    $res = $conn->query("SELECT COUNT(*) as total FROM $table WHERE $where");
    $row = $res->fetch_assoc();
    return intval($row['total']);
}

function getRecentLogs($limit = 5) {
    global $conn;
    $res = $conn->query("SELECT * FROM logs ORDER BY created_at DESC LIMIT $limit");
    $logs = [];
    while($row = $res->fetch_assoc()) $logs[] = $row;
    return $logs;
}
?>
