<?php
function e(string $valor):string{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
function csrfToken():string{
    if(!isset($_SESSION['csrf'])){
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function verifyToken(string $token):bool{
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token) ;
}