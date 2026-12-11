<?php
require __DIR__ . '/includes/bootstrap.php';
$u = current_user();
if ($u) redirect_home($u);
redirect('login.php');
