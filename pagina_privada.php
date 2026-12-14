<?php
session_start();

// 3. Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    // Si no está la variable de sesión, lo mandamos al login
    header("Location: login.html");
    exit;
}
?>
  <div class="encabezado">
<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>
<a href="logout.php">Cerrar sesión</a>
</div>
<!DOCTYPE html>
<html lang="es">
<head>
    <script>
    // Pasamos los datos de la sesión PHP a un objeto global de JavaScript
    window.usuarioLogueado = {
        nombre: "<?php echo htmlspecialchars($_SESSION['usuario']); ?>",
        email: "<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'No disponible'; ?>",
        direccion: "<?php echo isset($_SESSION['direccion']) ? htmlspecialchars($_SESSION['direccion']) : 'No registrada'; ?>"
    };
</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style2104.css">
    <title>Tienda Online Botilleria - Pa' matar la sed</title>
</head>
<body>
    <div class="encabezado">
        <h1>🍾 Productos destacados</h1>
        <h2>"Pa' matar la sed" - Tu botilleria de confianza</h2>
    </div>

    <!-- Botón flotante para abrir el carrito -->
    <button class="ver-carrito-btn" onclick="abrirCarrito()">
        🛒 Ver Carrito <span id="cart-count-display" class="cart-count">0</span>
    </button>

    <!-- Modal del carrito (ventana separada) -->
    <div id="cart-modal" class="cart-modal">
        <div class="cart-modal-content">
            <span class="close-cart" onclick="cerrarCarrito()">&times;</span>
            <h2>🛒 Mi Carrito</h2>
            <div id="cart-container">
                <ul id="cart-list"></ul>
                <div id="cart-total" class="cart-total">
                    <strong>Total: <span id="total">$0</span></strong>
                </div>
                <button class="pagar-btn" onclick="openPayment()">💳 Proceder al Pago</button>
            </div>
        </div>
    </div>

    <!-- Grid de productos -->
    <div class="product-grid">
        <div class="product-card">
            <h3>Pisco Alto del Carmen 35°</h3>
            <img src="https://d1ks0wbvjr3pux.cloudfront.net/6c6c01b9-4587-4718-a394-13af5b5d4d3b-md.jpg" alt="Pisco Alto del Carmen">
            <p class="description">Pisco Alto del Carmen verde de 750ml, 35°</p>
            <p class="price">$9.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Whisky Jack Daniels 35°</h3>
            <img src="https://tse2.mm.bing.net/th/id/OIP.4AYXxLMR0zL6J8R5Nde7gwHaLH?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Whisky Jack Daniels">
            <p class="description">Whisky Jack Daniels negro de 750ml, 35°</p>
            <p class="price">$14.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Whisky Johnnie Walker Red Label</h3>
            <img src="https://tse2.mm.bing.net/th/id/OIP.T5iIFFlmb6v5zEM1_F8XbwHaJf?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Johnnie Walker">
            <p class="description">Whisky Johnnie Walker Red Label de 750ml, 35°</p>
            <p class="price">$14.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Tequila Don Julio White</h3>
            <img src="https://tse3.mm.bing.net/th/id/OIP.za18FiR1_F4QdWJtguO89wHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Tequila Don Julio">
            <p class="description">Tequila Don Julio White de 750ml, 38°</p>
            <p class="price">$50.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Absolut Vodka Blue</h3>
            <img src="https://tse1.mm.bing.net/th/id/OIP.sCwp4gkEZIkHbNJXOTGYJgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Absolut Vodka">
            <p class="description">Absolut Vodka Blue de 750ml, 40°</p>
            <p class="price">$12.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Jagermeister</h3>
            <img src="https://tse2.mm.bing.net/th/id/OIP.HVwROIIwYxQ-B5W6YoiynQHaHa?pid=ImgDet&w=181&h=180&c=7&o=7&rm=3" alt="Jagermeister">
            <p class="description">Licor Jagermeister de 750ml, 35°</p>
            <p class="price">$12.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Gin Tanqueray</h3>
            <img src="https://tse2.mm.bing.net/th/id/OIP.e5-GssvA71RUKiaOm9yKrgHaHa?pid=ImgDet&w=180&h=180&c=7&o=7&rm=3" alt="Gin Tanqueray">
            <p class="description">Gin Tanqueray de 750ml</p>
            <p class="price">$15.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Pisco La Serena</h3>
            <img src="https://th.bing.com/th/id/R.1fdff6a306c99312b146be609d2d6f04?rik=5iv18yRPTogB%2fw&riu=http%3a%2f%2fwww.museodelpisco.cl%2f581-thickbox_default%2fla-serena-pisco-especial-35.jpg&ehk=X%2fMLFm31tBIVMHo7N13WCTxamNYxdfYwGBzZN6yegJA%3d&risl=&pid=ImgRaw&r=0" alt="Pisco La Serena">
            <p class="description">Pisco La Serena de 750ml, 35°</p>
            <p class="price">$6.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>

        <div class="product-card">
            <h3>Whisky Fireball</h3>
            <img src="https://tse2.mm.bing.net/th/id/OIP.hHS9ecthPv54_Vt2zV3cHQHaHa?pid=ImgDet&w=180&h=180&c=7&o=7&rm=3" alt="Whisky Fireball">
            <p class="description">Whisky Fireball de 700ml, 35°</p>
            <p class="price">$11.000 CLP</p>
            <select class="qty-select">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            <span class="nota">*Máximo 5 unidades*</span>
            <button class="boton" onclick="addToCart(this)">➕ Agregar</button>
        </div>
    </div>

    <!-- Modal de pago -->
    <div id="payment-modal" class="payment-modal">
        <div class="payment-modal-content">
            <h3>💳 Pago Simulado</h3>
            <input type="text" id="card-number" placeholder="Número de tarjeta">
            <input type="text" id="card-name" placeholder="Nombre del titular">
            <input type="text" id="card-exp" placeholder="Fecha expiración (MM/AA)">
            <input type="text" id="card-cvv" minlength="3" maxlength="3" placeholder="CVV">
            <div class="payment-buttons">
                <button class="confirm-btn" onclick="processPayment()">Confirmar pago</button>
                <button class="cancel-btn" onclick="closePayment()">Cancelar</button>
            </div>
            <p id="payment-status"></p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="script.js"></script>
</body>
</html>