<?php
session_start();
session_destroy();

header("Location: m6_index.php");
exit;
?>