<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $account = $stmt->fetch();

    // $account, not $user: config.php already uses $user
    if ($account && password_verify($_POST['password'] ?? '', $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $account['id'];
        $_SESSION['username'] = $account['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}

require __DIR__ . '/blade.php';
echo $blade->run('auth', [
    'heading' => 'Login',
    'errors' => $error ? [$error] : [],
    'username' => trim($_POST['username'] ?? ''),
]);
