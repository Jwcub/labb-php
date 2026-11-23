<?php 
$title = "Startsida";
include("includes/header.php"); 

$bucketlist = new Bucketlist;
$myGoals = $bucketlist->getGoals();
?>

<h2>Min bucketlist</h2>

<div class="list-group">
    <?php
    // Loopa igenom mål
    foreach($myGoals as $goal) {
    ?>

    <a class="list-group-item list-group-item-action flex-column align-items-start">
        <div class="d-flex w-100 justify-content-between">
            <h3 class="mb-1"><?= $goal['name'] ?></h3>
            <small>Tillagd:  
                <?php
                    $timestamp = $goal['created_at'];
                    $date = new DateTimeImmutable($timestamp);
                    echo $date->format('d/m Y');
                ?>
            </small>
        </div>
        <p class="mb-1"><?= $goal['description'] ?></p>
     </a>

    <?php
    }
    ?>
</div>

<?php 
if(isset($_POST['name'])){
    // Läs in formulärdata
    $name = $_POST['name'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];

    $bucketlist->addGoal($name, $description, $priority);
}

?>

<h2>Lägg till i bucketlist</h2>
<form method="post" class="row g-3">
  <div class="md:col-6">
    <label for="name" class="form-label">Namn</label>
    <input type="text" id="name" name="name" class="form-control">
  </div>
  <div class="md:col-6">
    <label for="priority" class="form-label">Prioritet</label>
    <select name="priority" id="priority" class="form-control">
        <option value="0">Normal</option>
        <option value="1">Viktig</option>
        <option value="2">Mycket viktig</option>
    </select>
  </div>
  <div class="col-12">
    <label for="description" class="form-label">Beskrivning</label>
    <textarea name="description" class="form-control"></textarea>
  </div>
  <div class="col-12">
    <button type="submit" class="btn-solid theme-primary">Lägg till</button>
  </div>
</form>


<?php include("includes/footer.php"); ?>