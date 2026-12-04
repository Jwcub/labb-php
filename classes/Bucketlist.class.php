<?php
class Bucketlist {

    // Properties
    private $db;
    private $name;
    private $description;
    private $priority;

    // Constructor
    function __construct() 
    {
        $this->db = new mysqli(DBHOST, DBUSER, DBPASS, DBDATABASE);

        if($this->db->connect_errno > 0){
            die("Fel vid anslutning till databas: " . $this->db->connect_error);
        }
    }

    // Return goals
    public function getGoals(): array 
    {
        $sql = "SELECT * FROM bucketlist ORDER BY priority DESC; ";
        $result = mysqli_query($this->db, $sql);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Add goal
    public function addGoal(string $name, string $description, float $priority): bool 
    {
        // Kontrollera input
        if(!$this->setName($name)) return false;
        if(!$this->setDescription($description)) return false;
        if(!$this->setPriority($priority)) return false;

        $sql = "INSERT INTO bucketlist (name, description, priority) VALUES('$this->name', '$this->description', '$this->priority'); ";

        return mysqli_query($this->db, $sql);
    }

    public function deleteGoal(int $id): bool 
    {
        $sql = "DELETE FROM bucketlist WHERE id = '$id'; ";

        return mysqli_query($this->db, $sql);
    }

    // Set & Get methods
    public function getName(): string 
    {
        return $this->name;
    }

    public function setName(string $name): bool 
    {
        $name = trim($name);

        if($name != "")
            {
                $this->name = $this->db->real_escape_string($name);
                return true;
            }

        return false;
    }

     public function getDescription(): string {
        return $this->description;
    }

    public function setDescription(string $description): bool 
    {
        $description = trim($description);

        if($description != "")
            {
                $this->description = $this->db->real_escape_string($description);
                return true;
            }

        return false;
    }

    public function getPriority(): float
    {
        return $this->priority;
    }

    public function setPriority(float $priority): bool 
    {
        if($priority > -1 && $priority < 3)
            {
                $this->priority = $priority;
                return true;
            }

        return false;
    }

}