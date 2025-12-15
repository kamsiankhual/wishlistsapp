<?php 

class Status{
    private $db;

    //connect with the DB
    public function __construct()
    {
        $this->db = new SystemDatabase();
    }

    //allstatuses
    public function allstatuses(){
        $this->db->dbquery("SELECT *,
        statuses.name AS statusname,
        statuses.id AS statusid
        FROM statuses INNER JOIN users ON statuses.user_id = users.id ORDER BY statuses.id ASC"); // here we will need inner join for user_id
        $this->db->dbexecute();
        $rows = $this->db->getalldatabyassoc();

        return $rows;
    }

    //create
    public function createstatus($data){
        $this->db->dbquery("INSERT INTO statuses (name,user_id) VALUE (:name,:user_id)");
        $this->db->dbbind(":name",$data['name']);
        $this->db->dbbind(":user_id",$data['user_id']);
        
        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

    //getbyid
    public function getstatusbyid($id){
        $this->db->dbquery("SELECT * FROM statuses WHERE id = :id");
        $this->db->dbbind(":id",$id);
        $this->db->dbexecute();

        $row = $this->db->getsingledatabyassoc();
        return $row;
    }

    //update by id
    public function updatestatus($data){
        $this->db->dbquery("UPDATE statuses SET name =:name WHERE id=:id");
        $this->db->dbbind(":name",$data['name']);
        $this->db->dbbind(":id",$data['id']);
        
        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

    //delete by id
    public function deletestatus($id){
        $this->db->dbquery("DELETE FROM statuses WHERE id=:id");
        $this->db->dbbind(":id",$id);
        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }
}


?>


<!-- 

CREATE TABLE IF NOT EXISTS statuses(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    user_id INT,
    created_at TIMESTAMP DEFAULT now(),
    updated_at TIMESTAMP DEFAULT now() ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
);

DESC statuses;
-->