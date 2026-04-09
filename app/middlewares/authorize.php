<?php
return function($method, $params){

    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    if($_SESSION['user']['role'] !== 'admin'){
        http_response_code(403);
        echo "Forbidden";
        return false;
    }

    return true;
};