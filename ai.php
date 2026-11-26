<?php 
$title = "Startsida";
$currentPage = "ai";

include("includes/header.php"); 

$bucketlist = new Bucketlist;
$myGoals = $bucketlist->getGoals();
?>

<section>
    <h2>AI</h2>
</section>