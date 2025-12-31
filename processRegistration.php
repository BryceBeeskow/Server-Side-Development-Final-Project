
<?php
/*
 File: processRegistration.php
 Purpose: Process registration form and insert into DB (Week 4)
 Author: Bryce Beeskow
 Date: 11/20/2025
*/

//$dbHost = 'localhost';
//$dbUser = 'u431967787_wmlcjYyNA_gpdbuser';
//$dbPass = 'GamePlan25!!';
//$dbName = 'u431967787_wmlcjYyNA_GamePlanDB';


$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'mysql';
$dbName = 'GamePlan';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    die("Connection failed: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}

// Helper to sanitize output
function safe($s) {
    return htmlentities($s, ENT_QUOTES, 'UTF-8');
}

// Collect POST safely
$selectedPlayer = isset($_POST['lstPlayer']) ? trim($_POST['lstPlayer']) : '';
$newFirst = trim($_POST['txtNewFirst'] ?? '');
$newLast  = trim($_POST['txtNewLast'] ?? '');
$email    = trim($_POST['txtEmail'] ?? '');
$phone    = trim($_POST['txtPhone'] ?? '');
$selectedEvent = isset($_POST['lstEvent']) ? trim($_POST['lstEvent']) : '';
$regDate  = $_POST['dtRegDate'] ?? date('Y-m-d');
$role     = $_POST['optRole'] ?? '';
$needUniform = isset($_POST['chkUniform']) && $_POST['chkUniform'] === 'yes' ? 1 : 0;
$allowPhoto  = isset($_POST['chkPhoto']) && $_POST['chkPhoto'] === 'yes' ? 1 : 0;
$colorPref = $_POST['clrShirt'] ?? '';

// Basic validation
$errors = [];
if (empty($selectedEvent)) $errors[] = "Please select an event.";
if (empty($selectedPlayer) && (empty($newFirst) || empty($newLast))) {
    $errors[] = "Select an existing player or enter new player's first and last name.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";

if (!empty($errors)) {
    echo "<h2>Errors</h2><ul>";
    foreach ($errors as $e) echo "<li>" . safe($e) . "</li>";
    echo "</ul><p><a href='register.php'>Back to form</a></p>";
    exit;
}

// Insert new player if one wasn't selected
$playerID = null;
if (empty($selectedPlayer)) {
    $insertPlayer = "INSERT INTO Players (firstName, lastName, email, phone) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($insertPlayer);
    if ($stmt === false) {
        die("Prepare failed (insert player): " . safe($mysqli->error));
    }
    $stmt->bind_param('ssss', $newFirst, $newLast, $email, $phone);
    if (!$stmt->execute()) {
        die("Error inserting player: " . safe($stmt->error));
    }
    $playerID = $stmt->insert_id;
    $stmt->close();
} else {
    $playerID = (int)$selectedPlayer;
}

//  call stored procedure spAddRegistration to add the registration
$paid = 0; // default paid flag


$stmt = $mysqli->prepare("CALL spAddRegistration(?, ?, ?, ?, ?, ?, ?, ?)");
if ($stmt === false) {
    die("Prepare failed (CALL): " . safe($mysqli->error));
}
$bindTypes = 'iisisiis'; // playerID(i), eventID(i), regDate(s), paid(i), role(s), needUniform(i), allowPhoto(i), colorPref(s)
$stmt->bind_param($bindTypes, $playerID, $selectedEvent, $regDate, $paid, $role, $needUniform, $allowPhoto, $colorPref);

if ($stmt->execute()) {
    echo "<h2>Registration saved (via stored procedure)</h2>";
    echo "<p>Player ID: " . safe($playerID) . "<br>Event ID: " . safe($selectedEvent) . "</p>";
    echo "<p><a href='index.html'>Back to Home</a> | <a href='register.php'>Register another</a> | <a href='showProcedureDemo.php'>View registrations (proc demo)</a></p>";
} else {
    echo "<p style='color:red;'>Error saving registration (sp): " . safe($stmt->error) . "</p>";
}
$stmt->close();

// Clear any multi-results left by the CALL
while ($mysqli->more_results() && $mysqli->next_result()) { }

$mysqli->close();
?>