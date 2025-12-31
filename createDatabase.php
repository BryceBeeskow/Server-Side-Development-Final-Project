<?php
/*
  File: createDatabase.php
  Purpose: Create the GamePlan database, tables, and insert sample data
  Author: Bryce Beeskow
  Date: 11/16/2025
*/
//$dbHost = 'localhost';
//$dbUser = 'u431967787_wmlcjYyNA_gpdbuser';
//$dbPass = 'GamePlan25!!';
//$dbName = 'u431967787_wmlcjYyNA_GamePlanDB';

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'mysql';
$dbName = 'GamePlan';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass);
if ($mysqli->connect_errno) {
    die("Connection failed: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}

echo "<h2>Connected to MySQL server</h2>";

// Drop and create database
if ($mysqli->query("DROP DATABASE IF EXISTS $dbName") &&
    $mysqli->query("CREATE DATABASE $dbName")) {
    echo "<p>Database $dbName created successfully.</p>";
} else {
    die("<p style='color:red;'>Database creation failed: " . $mysqli->error . "</p>");
}

// Select the database
$mysqli->select_db($dbName);

// Create Players table
$playersTable = "
CREATE TABLE IF NOT EXISTS Players (
  playerID INT AUTO_INCREMENT PRIMARY KEY,
  firstName VARCHAR(50) NOT NULL,
  lastName VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20)
)";
$mysqli->query($playersTable);

// Create Events table
$eventsTable = "
CREATE TABLE IF NOT EXISTS Events (
  eventID INT AUTO_INCREMENT PRIMARY KEY,
  eventName VARCHAR(100) NOT NULL,
  eventDate DATE NOT NULL,
  location VARCHAR(100) NOT NULL
)";
$mysqli->query($eventsTable);

// Create Registrations table
$registrationsTable = "
CREATE TABLE IF NOT EXISTS Registrations (
  registrationID INT AUTO_INCREMENT PRIMARY KEY,
  playerID INT NOT NULL,
  eventID INT NOT NULL,
  registrationDate DATE NOT NULL,
  paid TINYINT(1) DEFAULT 0,
  FOREIGN KEY (playerID) REFERENCES Players(playerID),
  FOREIGN KEY (eventID) REFERENCES Events(eventID)
)";
$mysqli->query($registrationsTable);

// Insert sample data
$mysqli->query("INSERT INTO Players (firstName, lastName, email, phone) VALUES
('Bruce', 'Wayne', 'BWayne@gmail.com', '612-456-4564'),
('Pamela', 'Lillian', 'PamLillian@gmail.com', '615-254-4564'),
('Bryce', 'Beeskow', 'bryce@mail.com', '123-456-4564'),
('Peter', 'Parker', 'Pparker@mail.com', '555-545-4564'),
('Michael', 'Johnson', 'MJ@mail.com', '555-555-5555')");

$mysqli->query("INSERT INTO Events (eventName, eventDate, location) VALUES
('Fall Football Tournament', '2025-10-12', 'Minneapolis'),
('Winter Basketball Classic', '2025-12-05', 'St. Paul'),
('Spring Volleyball Invitational', '2026-04-20', 'Duluth'),
('Summer Track Meet', '2026-06-18', 'Rochester')");

$mysqli->query("INSERT INTO Registrations (playerID, eventID, registrationDate, paid) VALUES
(1, 1, '2025-10-01', 1),
(2, 2, '2025-11-20', 0),
(3, 1, '2025-09-28', 1),
(4, 3, '2026-03-02', 1),
(5, 4, '2026-05-10', 0)");

echo "<h3>Success — GamePlan database created and sample data inserted.</h3>";
echo "<p><a href='index.html'>Back to Home</a></p>";

$mysqli->close();
?>
