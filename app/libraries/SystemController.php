<?php

class SystemController{

    public function view($blade,$datas=[]){
        if(file_exists("../app/views/".$blade.".php")){
            // echo "i am from systemcontroller > view <br>";
            require_once "../app/views/".$blade.".php";
        }else{
            die("view file doesn't exist <br>");
        }
    }


    public function model($model){
        if(file_exists("../app/models/".$model.".php")){
            // echo "I am from systemcontroller > model <br>";

            require_once "../app/models/".$model.".php";

            return new $model();

        }else{
            die("Model doesn't exist <br>");
        }
    }
}


?>