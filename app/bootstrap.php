<?php 

require_once "config/config.php";

//helper load
require_once "helpers/sessionconfig.php";
require_once "helpers/flashmessage.php";
require_once "helpers/redirect.php";
require_once "helpers/textfilter.php";


spl_autoload_register(function($classname){
    require_once "libraries/".$classname.".php";
});


?>