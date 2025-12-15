<?php

//auth check with user_id
session_start();

function authcheck(){
    if(isset($_SESSION['user_id'])){
        return true;
    }else{
        return false;
    }
}

//for authcheck with dynamic user info like email,password
function authdyncheck($key="user_id"){
    // if(isset($_SESSION[$key])){
    //     return true;
    // }else{
    //     return false;
    // }

    return isset($_SESSION[$key]); //this also give true or false
}


//for logout
function logout(){
    session_unset();

    session_destroy();
}


?>