<?php 

class SystemCore{

    protected $curcontroller = "ArticlesController";
    protected $curmethod = "index";
    protected $params = [];

    public function getroute(){
        $url = $_GET['url'];

        $url = isset($_GET['url']) ? rtrim($_GET['url'],"/") : '';

        $url = filter_var($url,FILTER_SANITIZE_URL);

        $url = explode("/",$url);

        return $url;
    }

    public function __construct()
    {
        // echo "I am system core";

        $url = $this->getroute();

        // echo "<pre>".print_r($url,true)."</pre>";

        //1 change as the class and requre like a controller file
        $classurl = ucwords($url[0]); // Articles

        if(file_exists("../app/controllers/".$classurl."Controller.php")){
            $this->curcontroller = $classurl."Controller";
            unset($url[0]);
            // echo "controller exists <br>";
        }else{
            echo "controller not exist <br>";
        }

        //require controllerfile
        require_once "../app/controllers/".$this->curcontroller.".php";
        $this->curcontroller = new $this->curcontroller();

        //2 change as the method
        if(isset($url[1])){
            if(method_exists($this->curcontroller,$url[1])){
                $this->curmethod = $url[1];
                unset($url[1]);
                // echo "method exists <br>";
            }else{
                echo "method not exist <br>";
            }
        }

        //3 changet the url into 0 index and take as a parameter
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->curcontroller,$this->curmethod],$this->params);
        
    }
}


// new SystemCore(); // we connect with the main auto redirect page public > index.php

?>