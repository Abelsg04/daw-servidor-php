<?php
require_once __DIR__ .'/../app/bootstrap.php';
    $error="";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email']?? "";
    $password = $_POST['password']?? "";

    $users = require __DIR__ .'/../data/users.php';
    $usuario_encontrado = null;

    foreach ($users as $user) {
        if($user['email'] === $email){
            $usuario_encontrado = $user;
            break;
        }
    }
    if($usuario_encontrado !== null &&password_verify($password, $usuario_encontrado['password_hash'])){
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            "id" => $usuario_encontrado['id'],
            "name" => $usuario_encontrado['name'],
            "email" => $usuario_encontrado['email'],
            "role" => $usuario_encontrado['role']
        ];
        header("Location: index.php");
        exit;
    }
    $error = "Credenciales incorrectas.";
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>
<body>
<?php if ($error !== ""): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>
<form method="post">
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" required>
    <br>
    <label for="password">Contraseña</label>
    <input type="password" name="password" id="password" required>
    <br>
    <button type="submit">Enviar</button>
    <p><a href="index.php">Volver al inicio</a></p>
</form>
</body>
</html>
