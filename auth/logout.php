<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();

setcookie('id', '', time()-60*60*24);
setcookie('key', '', time()-60*60*24);

header("Location: login.php");
exit;
?>