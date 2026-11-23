<?php 
$title = "Startsida";
include("includes/header.php"); 
?>

<p>Test</p>

<?php 
$bucketlist = new Bucketlist;

echo "<pre>";
var_dump($bucketlist->getGoals());
echo "</pre";
?>


<?php include("includes/footer.php"); ?>