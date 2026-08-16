<?php
require __DIR__ . '/includes/auth.php';
admin_logout(false);
header('Location: login.php');
exit;
