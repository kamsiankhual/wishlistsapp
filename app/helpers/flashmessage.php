<?php

// session_start(); // we don't need this cuz in the bootstrap.php , the sessionconfig is set at the upper of flashmessage.php


function flash($sessionname="",$message="",$classname="bg-green-600 text-white"){
    //check the sessionname is come from the controller
    if(!empty($sessionname)){
        //check if the sessionanme is not exist on server and the messsage is carried from controller, so we will store on server
        if(empty($_SESSION[$sessionname]) && !empty($message)){

            $_SESSION[$sessionname] = $message;
            $_SESSION[$sessionname.'_class'] = $classname;

            //check if the ssionname is exist on server but the message is not carried from controller, so we will get from server 
        }elseif(!empty($_SESSION[$sessionname]) && empty($message)){

            echo '<div class="'.$_SESSION[$sessionname.'_class'].' px-4 py-3 absolute right-5 top-5 settimeout">'.$_SESSION[$sessionname].'</div>';

            //we need to delete after getting from it.
            unset($_SESSION[$sessionname]);
            unset($_SESSION[$sessionname.'_class']);
        }
    }
}


//we will send from the controller like this
// flash("register_success","you registered successfully","alert alert-danger");

// for display
// flash("register_success");

?>