<?php

// require_once "../app/libraries/SystemDatabase.php";

class Article{
    private $db;

    public function __construct()
    {
        $this->db = new SystemDatabase();
    }

    //get all 
    public function getallarticles(){
        $this->db->dbquery("SELECT * FROM articles");
        $this->db->dbexecute();
        return $this->db->getalldatabyassoc();
    }

    //get single
    public function getsinglearticle($id){
        $this->db->dbquery("SELECT * FROM articles WHERE id=:id");
        $this->db->dbbind(":id",$id);
        $this->db->dbexecute();
        return $this->db->getsingledatabyassoc();
    }
}


?>