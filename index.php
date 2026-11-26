<?php 
$title = "Startsida";
$currentPage = "homepage";

include("includes/header.php"); 

$bucketlist = new Bucketlist;
$myGoals = $bucketlist->getGoals();
?>

<section>
    <h2>Startsida</h2>
</section>