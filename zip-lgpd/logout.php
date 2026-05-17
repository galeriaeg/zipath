<?php
session_start();
unset($_SESSION['ipUser']);

echo "<script>window.location.href='../index.php'</script>";

?>