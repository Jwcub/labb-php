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
        $sql = "SELECT * FROM bucketlist;";
        $result = mysqli_query($this->db, $sql);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

}