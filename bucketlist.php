<?php 
$title = "Startsida";
$currentPage = "bucketlist";

include("includes/header.php"); 

$bucketlist = new Bucketlist;

// Radera mål
if (isset($_POST['delete'])) {
    $id = (int)$_POST['delete'];
    if ($bucketlist->deleteGoal($id)) {
        $goalDeleted = true;
    } else {
        $goalDeleted = false;
    }
}

// Lägg till mål
if(isset($_POST['name'])){
    // Läs in formulärdata
    $name = $_POST['name'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];

    if($bucketlist->addGoal($name, $description, $priority)) 
        {
            $bucketlist->getGoals();
            $goalAdded = true;
        } else 
        {
            $goalAdded = false;
        }
};

$myGoals = $bucketlist->getGoals();
?>

<section>
    <h2>Min bucketlist</h2>

    <div class="list-group">
        <?php
        // Loopa igenom mål
        foreach($myGoals as $goal) {
        ?>

        <div class="list-group-item list-group-item-action flex-column align-items-start">
            <div class="d-flex w-100 justify-content-between">
                <h3 class="mb-1"><?= $goal['name'] ?></h3>
                <small>
                    Prioritet:
                    <?= $goal['priority'] ?>
                </small>
                <small>
                    Tillagd:  
                    <?php
                        $timestamp = $goal['created_at'];
                        $date = new DateTimeImmutable($timestamp);
                        echo $date->format('d/m Y');
                    ?>
                </small>
            </div>
            <div class="d-flex w-100 justify-content-between">
                <p class="mb-1"><?= $goal['description'] ?></p>
                <form method="post">
                    <button type="submit" name="delete" class="theme-danger btn-subtle btn-sm" value="<?= $goal['id'] ?>">
                        Radera
                    </button>
                </form>
            </div>
        </div>

        <?php 
        }
        // Skriv ut meddelande för radering
        if (isset($_POST['delete'])) {
        if($goalDeleted)
        {
            echo "<div class='alert theme-success my-6' role='alert'>
                    <p>Mål radderat</p>
                </div>";
        }
        else {
            echo "<div class='alert theme-warning my-6' role='alert'>
                    <p>Målet kunde inte tas bort</p>
                </div>";
        };
        }
        ?>

    </div>
</section>

<section class="bg-2 p-8 my-10 border rounded-4">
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
        <textarea name="description" id="description" class="form-control"></textarea>
    </div>
    <div class="col-12">
        <button type="submit" class="btn-solid theme-primary">Lägg till mål</button>
    </div>
    <div class="col-12">
        <?php
        if(isset($_POST['name']))
            {
                // Skriv ut meddelande för lägga till mål
                if($goalAdded)
                {
                    echo "<div class='alert theme-success' role='alert'>
                            <p>Nytt mål tillagt!</p>
                        </div>";
                }
                else {
                    echo "<div class='alert theme-warning' role='alert'>
                            <p>Det gick inte att lägga till mål.</p>
                        </div>";
                };
            }
        ?>
    </div>
    </form>
</section>

<?php include("includes/footer.php"); ?>