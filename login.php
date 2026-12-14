<?php
session_start(); //
require 'conexion.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_ingresado = trim($_POST['usuario']);
    $password_ingresada = $_POST['password'];

    try {
        $sql = "SELECT id, usuario, password, email, direccion FROM usuarios WHERE usuario = :usuario";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':usuario' => $usuario_ingresado]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificar credenciales[cite: 16]
        if ($user && password_verify($password_ingresada, $user['password'])) {
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['id_usuario'] = $user['id'];
            $_SESSION['email'] = $user['email']; 
            $_SESSION['direccion'] = $user['direccion']; 
            
            header("Location: pagina_privada.php");
            exit;
        } else {
            // Pop-up para datos incorrectos[cite: 16]
            echo "<script>
                    alert('Error: Usuario o contraseña incorrectos.');
                    window.location.href='login.html';
                  </script>";
            exit;
        }

    } catch (PDOException $e) {
        echo "<script>alert('Error en la consulta: " . $e->getMessage() . "');</script>";
    }
} else {
    header("Location: login.html");
    exit;
}
?>