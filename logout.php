<?php
session_start();
session_destroy(); // Elimina todos los datos de la sesión
header("Location: login.html"); // Regresa al login
exit;
?>