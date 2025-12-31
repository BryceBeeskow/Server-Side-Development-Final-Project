<?php
header('Content-Type: application/json; charset=utf-8');

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'mysql';
$dbName = 'GamePlan';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection failed', 'detail' => $mysqli->connect_error]);
    exit;
}

$data = [];
$sql = "CALL spGetRegistrations()";

if ($res = $mysqli->query($sql)) {
    while ($row = $res->fetch_assoc()) {
        $row['needUniform'] = (int)$row['needUniform'];
        $row['allowPhoto']  = (int)$row['allowPhoto'];
        $row['paid']        = (int)$row['paid'];
        $data[] = $row;
    }
    $res->free();
} else {
    $fallback = "
        SELECT r.registrationID,
               CONCAT(p.firstName, ' ', p.lastName) AS playerName,
               e.eventName,
               r.registrationDate,
               r.paid,
               r.role,
               r.needUniform,
               r.allowPhoto,
               r.colorPref
        FROM Registrations r
        JOIN Players p ON r.playerID = p.playerID
        JOIN Events e ON r.eventID = e.eventID
        ORDER BY r.registrationDate DESC
    ";
    if ($res2 = $mysqli->query($fallback)) {
        while ($row = $res2->fetch_assoc()) {
            $row['needUniform'] = (int)$row['needUniform'];
            $row['allowPhoto']  = (int)$row['allowPhoto'];
            $row['paid']        = (int)$row['paid'];
            $data[] = $row;
        }
        $res2->free();
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Query failed', 'detail' => $mysqli->error]);
        $mysqli->close();
        exit;
    }
}

while ($mysqli->more_results() && $mysqli->next_result()) {}
$mysqli->close();

echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
