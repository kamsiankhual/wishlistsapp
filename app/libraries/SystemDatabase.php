<?php


// require_once "../app/config/config.php";

class SystemDatabase{
    private $dbhost = DB_HOST;
    private $dbname = DB_NAME;
    private $dbuser = DB_USER;
    private $dbpass = DB_PASS;

    private $conn;
    private $isconnected = false;
    private $error;
    private $stmt;



    public function __construct()
    {
        try{

            $this->conn = new PDO("mysql:host=$this->dbhost;dbname=$this->dbname",$this->dbuser,$this->dbpass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            $this->isconnected = true;

        }catch(PDOException $e){
            $this->error = $e->getMessage();
        }
    }

    //dbconnected?
    public function dbconnected(){
        return $this->isconnected;
    }

    //dbconnecterror
    public function connecterror(){
        return $this->error;
    }

    //dbquery
    public function dbquery($query){
        return $this->stmt = $this->conn->prepare($query);
    }

    // dbbind
    public function dbbind($param,$value,$type=null){
        if(is_null($type)){
            switch(true){
                case is_string($value):
                    $type = PDO::PARAM_STR;
                    break;
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
            }
        }

        $this->stmt->bindParam($param,$value,$type);
    }

    //dbexecute
    public function dbexecute(){
        return $this->stmt->execute();
    }

    //getalldataby assoc
    public function getalldatabyassoc(){
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //getalldataby obj
    public function getalldatabyobj(){
        return $this->stmt->fetchAll(PDO::FETCH_OBJ);
    }

    //getsingledata by assoc
    public function getsingledatabyassoc(){
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    //getsingledata by obj
    public function getsingledatabyobj(){
        return $this->stmt->fetch(PDO::FETCH_OBJ);
    }

    //get dbrow
    public function dbrowCount(){
        return $this->stmt->rowCount();
    }
}

// new SystemDatabase();

?>