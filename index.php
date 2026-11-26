<?php 
$title = "Startsida";
$currentPage = "homepage";

include("includes/header.php"); 

$bucketlist = new Bucketlist;
$myGoals = $bucketlist->getGoals();
?>

<section>
    <h2>Uppgiftens syfte</h2>
    <p>Denna uppgift ingår i kursen Webbutveckling för WordPress på Mittuniversitet. Syftet med uppgiften är att applicera kunskaper om programmeringsspråket PHP. I denna uppgift har jag använt objektorienterad PHP för att skapa en enkel "Bucketlist". PHP används också för att ansluta och skriva i en MySQL-databas.</p>

    <p>Webbplatsen består av tre undersidor. "Startsida", "Bucketlist" och "AI". På Startsidan beskrivs laborationen. På sidan "Bucketlist" visas funktionaliteten som utvecklats i PHP och på sidan "AI" beskrivs hur generativ AI använts i labben. </p>

    <p>Funktionaliteten för "Bucketlist" styrs via klassen "Bucketlist" som bland annat innehåller metoder för lägga till och radera mål. Målen skrivs ut i ordning efter prioritet, där högst prioriterade mål läggs högst upp. I utvecklingen finns viss kontroll för att förhindra SQL-injections samt kontroll att formuläret är korrekt ifyllt.</p>
</section>