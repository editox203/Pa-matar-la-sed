<?php
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'] ?? '';
    $email = $_POST['email'] ?? '';
    $password_plana = $_POST['password'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $telefono = $_POST['telefono'] ?? '';

    try {
        // 1. Verificar si alguno de los datos únicos ya existe
        $check_sql = "SELECT usuario, email, direccion, telefono FROM usuarios 
                      WHERE usuario = :u OR email = :e OR direccion = :d OR telefono = :t LIMIT 1";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([
            ':u' => $usuario,
            ':e' => $email,
            ':d' => $direccion,
            ':t' => $telefono
        ]);
        
        $duplicado = $check_stmt->fetch();

        if ($duplicado) {
            $mensaje = "";
            if ($duplicado['usuario'] === $usuario) $mensaje = "El nombre de usuario ya existe.";
            if ($duplicado['email'] === $email) $mensaje = "El correo electrónico ya está registrado.";
            if ($duplicado['direccion'] === $direccion) $mensaje = "La dirección ya está registrada.";
            if ($duplicado['telefono'] == $telefono) $mensaje = "El teléfono ya está registrado.";

            // Pop-up de error y redirección
            echo "<script>
                    alert('Error: $mensaje');
                    window.location.href='register.html';
                  </script>";
            exit;
        }

        // 2. Encriptar contraseña y registrar[cite: 17]
        $password_hash = password_hash($password_plana, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (usuario, email, password, direccion, telefono) 
                VALUES (:usuario, :email, :password, :direccion, :telefono)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':usuario' => $usuario,
            ':email' => $email,
            ':password' => $password_hash,
            ':direccion' => $direccion,
            ':telefono' => $telefono,
        ]);

        // Pop-up de éxito
        echo "<script>
                alert('¡Registro exitoso! Ya puedes iniciar sesión.');
                window.location.href='login.html';
              </script>";

    } catch (PDOException $e) {
        echo "<script>alert('Error crítico: " . $e->getMessage() . "');</script>";
    }
}
?>