<?php
return function($method, $params){

    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    if(!isset($_SESSION['user'])){
        header('Location: /login');
        return false;
    }

    return true;
};