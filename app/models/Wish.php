<?php 

class Wish{
    private $db;

    public function __construct()
    {
        $this->db = new SystemDatabase();
    }

    //allwishes
    public function allwishes(){
        $this->db->dbquery("SELECT 
        wishes.*,
        users.name AS username,
        statuses.name AS statusname
        FROM wishes 
        INNER JOIN users
        ON wishes.user_id = users.id
        INNER JOIN statuses
        ON wishes.status_id = statuses.id
        ORDER BY wishes.created_at ASC");
        $this->db->dbexecute();

        $rows = $this->db->getalldatabyassoc();
        return $rows;
    }

    // localhost/wishlistapp/wishes(controller)/filter(method)/1or 2(status_id)
    //getwishbyStatusid for completed and pending
    public function getwishbystatusid($id){
        $this->db->dbquery("SELECT 
        wishes.*,
        users.name AS username,
        statuses.name AS statusname
        FROM wishes 
        INNER JOIN users
        ON wishes.user_id = users.id
        INNER JOIN statuses 
        ON wishes.status_id = statuses.id
        WHERE wishes.status_id = :id
        ORDER BY wishes.created_at ASC
        ");

        $this->db->dbbind(":id",$id);
        $this->db->dbexecute();
        $rows = $this->db->getalldatabyassoc();
        return $rows;
    }

    //togglestatus for checkbox
    public function updatestatus($id,$status_id){
        $this->db->dbquery("UPDATE wishes SET status_id=:status_id WHERE id=:id");
        $this->db->dbbind(":status_id",$status_id);
        $this->db->dbbind(":id",$id);
        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

    //create 
    public function createwish($data){
        $this->db->dbquery("INSERT INTO wishes (title,status_id,user_id,details) VALUE (:title,:status_id,:user_id,:details)");
        $this->db->dbbind(":title",$data['title']);
        $this->db->dbbind(":status_id",$data['status_id']);
        $this->db->dbbind(":user_id",$data['user_id']);
        $this->db->dbbind(":details",$data['details']);

        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

    //getwishbyid
    public function getwishbyid($id){
        $this->db->dbquery("SELECT * FROM wishes WHERE id=:id");
        $this->db->dbbind(":id",$id);
        $this->db->dbexecute();
        $row = $this->db->getsingledatabyassoc();
        return $row;
    }

    //updatewish
    public function updatewish($data){
        $this->db->dbquery("UPDATE wishes SET title=:title,status_id=:status_id,details=:details WHERE id=:id");
        $this->db->dbbind(":title",$data['title']);
        $this->db->dbbind(":status_id",$data['status_id']);
        $this->db->dbbind(":details",$data['details']);
        $this->db->dbbind(":id",$data['id']);

        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

    //deletewish
    public function deletewish($id){
        $this->db->dbquery("DELETE FROM wishes WHERE id=:id");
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

CREATE TABLE IF NOT EXISTS wishes(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    details TEXT,
    status_id INT DEFAULT 0,
    user_id INT,
    created_at TIMESTAMP DEFAULT now(),
    updated_at TIMESTAMP DEFAULT now() ON UPDATE now(),
    FOREIGN KEY(status_id) REFERENCES statuses(id) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY(user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
);

DESC wishes;
-->