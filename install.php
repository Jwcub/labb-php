<?php
include("includes/config.php");

$db = new mysqli(DBHOST, DBUSER, DBPASS, DBDATABASE);

if($db->connect_error){
    die("Fel vid anslutning: " . $db->connect_error);
}

// Skapa tabeller
$sql = "
    DROP TABLE IF EXISTS bucketlist; 
    CREATE TABLE bucketlist(
        id INT(10) PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(50) NOT NULL,
        description TEXT,
        priority TINYINT DEFAULT 0,
        created_at TIMESTAMP NOT NULL DEFAULT current_timestamp()
    );";

// Skapa initialt värde i databas
$sql .= "INSERT INTO bucketlist (name, description, priority) VALUES ('Expert på PHP', 'Behärska kodspråket PHP', 1);";

// Skicka SQL-fråga till server
if($db->multi_query($sql)) {
    echo "Tabell skapad";
} else {
    echo "Tabell kunde inte skapas";
}