<?php

// =====================
// LOGIN PAGE
// =====================
$router->get('login', function(){
    require 'app/views/login.php';
});


// =====================
// LOGIN PROCESS
// =====================
$router->post('login', function(){

    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    $user = db()->table('users')
                ->where('email', $_POST['email'])
                ->get();

    if($user && password_verify($_POST['password'], $user['password'])){
        
        $_SESSION['user'] = $user;

        // ✅ success message
        $_SESSION['success'] = "Welcome back, ".$user['name']."!";

        if($user['role'] === 'admin'){
            header('Location: /admin/dashboard');
        } else {
            header('Location: /home');
        }

    } else {
        // ❌ ERROR MESSAGE (toast)
        $_SESSION['error'] = "Invalid email or password";
        header('Location: /login');
    }
});


// =====================
// LOGOUT
// =====================
$router->get('logout', function(){

    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    session_destroy();
    header('Location: /login');
});


// =====================
// USER HOMEPAGE
// =====================
$router->get('home', function(){
    require 'app/views/homepage.php';
})->middleware('auth');


// =====================
// ADMIN ROUTES
// =====================
$router->group([
    'prefix' => 'admin',
    'middleware' => ['auth']
], function($router){

    // DASHBOARD
    $router->get('dashboard', function(){
        require 'app/views/dashboard.php';
    });


    // =====================
    // CREATE USER
    // =====================
    $router->post('users/create', function(){

        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

        if(empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password'])){
            $_SESSION['error'] = "All fields are required!";
            header('Location: /admin/dashboard');
            return;
        }

        db()->table('users')->insert([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => $_POST['role']
        ]);

        $_SESSION['success'] = "User created successfully!";
        header('Location: /admin/dashboard');

    })->middleware('authorize');


    // =====================
    // UPDATE USER
    // =====================
    $router->post('users/update/{id}', function($id){

        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

        $data = $_POST;

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role']
        ];

        if(!empty($data['password'])){
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        db()->table('users')
            ->where('id', $id)
            ->update($updateData);

        $_SESSION['success'] = "User updated successfully!";
        header('Location: /admin/dashboard');

    })->middleware('authorize');


    // =====================
    // DELETE USER
    // =====================
    $router->get('users/delete/{id}', function($id){

        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

        db()->table('users')
            ->where('id', $id)
            ->delete();

        $_SESSION['success'] = "User deleted successfully!";
        header('Location: /admin/dashboard');

    })->middleware('authorize');

});