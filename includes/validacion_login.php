<?php 
session_start();
    $errores_login = [];
    $login_usuario = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {    
    $login_usuario = trim($_POST['login_usuario']);
    $login_password = $_POST['login_password'];
    $consulta = '';

    if (empty($login_usuario)) {
        $errores_login['login_usuario'] = 'Credenciales incorrectas';
        
    }
    if (empty($login_password)) {
        $errores_login['login_password'] = 'Credenciales incorrectas';
    }
    if (!empty($errores_login)) {
        $_SESSION['error_login'] = $errores_login['login_usuario'];
        $_SESSION['login_password'] = $errores_login['login_password'];
        header('Location: ../views/login.php');
    }


}


?>