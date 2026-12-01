<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

if (isAuthenticated()) {
    redirect(hasRole('coordinator') ? '/coordination.php' : '/agenda.php');
}

$email = '';
$error = null;
$expired = ($_GET['expired'] ?? '') === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO: recoge email y password de forma segura.
    // Valida el formato, busca la cuenta con findUserByEmail(users(), $email)
    // y comprueba la contraseña con password_verify().
    // Usa el mismo error para email desconocido o password incorrecta.
    // Si acierta: loginUser($user) y redirige según el rol.
    $hash='';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user= findUserByEmail(users(),$email);

    if($user !==null&& $password !== ''){
        $hash = $user['password_hash'];
    }
    if(filter_var($email, FILTER_VALIDATE_EMAIL)===false&&$password==='') {
        $error = 'Credenciales incorrectas';
    }elseif(!password_verify($password, $hash)){
        $error= "Credenciales incorrectas";
    }else{
        loginUser($user);
        redirect(hasRole('coordinator') ? '/coordination.php' : '/agenda.php');
    }


}

render('login', [
    'title' => 'Acceso',
    'email' => $email,
    'error' => $error,
    'expired' => $expired,
]);
