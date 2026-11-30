<?php
require_once __DIR__ . '/includes/auth.php';

header('Location: ' . (usuarioAutenticado() ? 'pages/index.php' : 'pages/login.php'));
exit;