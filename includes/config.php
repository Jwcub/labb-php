<?php
$sitename = "Min bucketlist";
$divider = " | ";

$devMode = true;

if ($devMode) {
    // Aktivera felmeddelande
    error_reporting(-1);
    ini_set("display_errors", 1);
}

spl_autoload_register(function ($class_name) {
include 'classes/' . $class_name . '.class.php';
});

// Databasanslutning
if ($devMode) {
    // Lokala databasinställningar
    define("DBHOST", "localhost");
    define("DBUSER", "bucketlist");
    define("DBPASS", "kevin");
    define("DBDATABASE", "bucketlist");
} else {
    // Publicerade databasinställningar
   
}