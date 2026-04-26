<?php

session_start();

$title = 'Flash messages';

define('USER', 'Suzuki');
define('PAGE_RELOAD', 'flash.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['loginSuccess'] = 'Welcome back ' . USER;

    header('Location: ' . PAGE_RELOAD);
    exit();
}

$loginSuccess = $_SESSION['loginSuccess'] ?? '';
unset($_SESSION['loginSuccess']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>

<form method="POST">
    <button type="submit">Click me</button>
</form>

<?php if ($loginSuccess !== ''): ?>
    <h2><?= htmlspecialchars($loginSuccess, ENT_QUOTES, 'UTF-8') ?></h2>
<?php endif; ?>

</body>
</html>