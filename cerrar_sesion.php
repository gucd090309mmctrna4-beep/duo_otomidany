<?php
session_start();

// Cerrar la sesión
session_unset();
session_destroy();

// Regresar al inicio de sesión
header("Location: login.php");
exit();
?>