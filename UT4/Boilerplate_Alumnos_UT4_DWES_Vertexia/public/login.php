<?php
require_once __DIR__ . '/../app/bootstrap.php';

$error = null;
$email = trim((string) ($_POST['email'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password= ($_POST['password'] ?? '');
    // TODO EXAMEN: valida las credenciales, autentica, regenera la sesión
    // y redirige al dashboard. No guardes la contraseña en la sesión.
    session_regenerate_id(true);
    if($email===''|| !filter_var($email, FILTER_VALIDATE_EMAIL)||$password==='') {
        $error="Las credenciales son incorrectas";
        echo $error;
    }else{
        $user= findUserByEmail($users,$email)?? null;
        if($user===null||!password_verify($password,$user['password_hash'])) {
            $error=("Las credenciales son incorrectas");
        }else{
        $_SESSION['user']=[
            'id'=>$user['id'],
            'name'=>$user['name'],
            'email'=>$user['email'],
            'role'=>$user['role'],
            'project_ids'=>$user['project_ids']
        ];
        session_regenerate_id(true);
        header('Location:/dashboard.php');
        exit();
        }
    }
}

$user = currentUser();
$pageTitle = 'Acceso al portal';
$pageDescription = 'Inicia sesión con una cuenta de prueba del equipo.';
$sectionLabel = 'Autenticación';
$activeNav = '';
$viewMode = 'comfortable';

require __DIR__ . '/partials/header.php';
?>
<section class="auth-layout">
    <div class="auth-aside">
        <p class="eyebrow eyebrow-light">ACCESO DE EQUIPO</p>
        <h2>Bienvenido a<br><em>tu espacio.</em></h2>
        <p>Inicia sesión para consultar las asignaciones y la información disponible para tu perfil.</p>
        <div class="auth-aside-note"><span class="live-dot"></span> PORTAL INTERNO · VERTEXIA</div>
    </div>

    <div class="panel auth-card">
        <div class="auth-card-heading">
            <span class="auth-icon" aria-hidden="true">V</span>
            <div><p class="eyebrow">CUENTA CORPORATIVA</p><h2>Iniciar sesión</h2></div>
        </div>
        <?php if ($error !== null): ?>
            <div class="alert alert-error" role="alert"><?= e((string) $error) ?></div>
        <?php endif; ?>

        <form class="form-stack" method="post" action="/login.php">
            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" name="email" type="email" autocomplete="username"
                       value="<?= e($email) ?>" placeholder="nombre@vertexia.local" required>
            </div>
            <div class="field">
                <label for="password">Contraseña</label>
                <input class="input" id="password" name="password" type="password"
                       autocomplete="current-password" placeholder="Introduce tu contraseña" required>
            </div>
            <button class="button button-primary button-wide" type="submit">Entrar en Vertexia <span aria-hidden="true">→</span></button>
        </form>
        <div class="auth-card-foot">
            <span class="lock-mark" aria-hidden="true">●</span>
            Las credenciales de prueba están en el README del proyecto.
        </div>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
