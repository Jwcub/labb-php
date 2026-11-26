<?php 
$title = "Startsida";
$currentPage = "ai";

include("includes/header.php"); 

$bucketlist = new Bucketlist;
$myGoals = $bucketlist->getGoals();
?>

<section>
    <h2>AI</h2>
    <p>Uppgiften är skapad nästan helt utan använding av artificiell inteligens. AI har använts två gånger i uppgiften. Först för att hitta ett syntaxfel som jag inte såg själv. Vid andra tillfället användes AI som hjälp för att bygga funktionen för att ta bort ett mål, där det visade sig att jag inte skickat med målets id i raderingsknappen.</p>
</section>