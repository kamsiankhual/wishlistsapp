<?php 

class User{
    //connect with Database
    private $db;

    public function __construct()
    {
        $this->db = new SystemDatabase();
    }

    //register
    public function register($data){

        $this->db->dbquery("INSERT INTO users (name,email,password) VALUES (:name,:email,:password)");
        $this->db->dbbind(":name",$data['name']);
        $this->db->dbbind(":email",$data['email']);
        $this->db->dbbind(":password",$data['password']);

        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

    //check email exist or not
    public function checkemail($email){
        $this->db->dbquery("SELECT * FROM users WHERE email = :email");
        $this->db->dbbind(":email",$email);
        $this->db->dbexecute();
        $row = $this->db->getsingledatabyassoc();

        if($this->db->dbrowCount() > 0){
            return true;
        }else{
            return false;
        }
    }


    //login  & verify password
    public function login($email,$password){
        $this->db->dbquery("SELECT * FROM users WHERE email = :email");
        $this->db->dbbind(":email",$email);

        $this->db->dbexecute();
        $row = $this->db->getsingledatabyassoc(); // will get id,name,email,password

        $hashedpassword =$row['password'];

        if(password_verify($password,$hashedpassword)){
            return $row;
        }else{
            return false;
        }
    }
}


?>