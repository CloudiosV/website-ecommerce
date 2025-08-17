<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();

setcookie('admin_id', '', time()-60*60*24);
setcookie('admin_key', '', time()-60*60*24);

header("Location: login.php");
exit;
?>