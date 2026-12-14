
// =========================
// CARRITO (estado global)
// =========================
let cart = [];

// =========================
// FUNCIONES DEL MODAL DEL CARRITO
// =========================
function abrirCarrito() {
    const modal = document.getElementById('cart-modal');
    if (modal) {
        modal.style.display = 'flex';
        renderCart(); // Actualizar contenido al abrir
    }
}

function cerrarCarrito() {
    const modal = document.getElementById('cart-modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// =========================
// AGREGAR PRODUCTO
// =========================
function addToCart(buttonElement) {
    const card = buttonElement.closest('.product-card');
    
    const name = card.querySelector('h3').textContent.trim();
    const priceText = card.querySelector('.price').textContent.replace(/[^0-9]/g, '');
    const price = parseInt(priceText);
    const qtySelect = card.querySelector('.qty-select');
    let qty = parseInt(qtySelect.value);

    // Buscar si ya existe el producto
    let item = cart.find(p => p.name === name);

    if (item) {
        let newQty = item.qty + qty;
        item.qty = Math.min(5, newQty);
    } else {
        const img = card.querySelector('img').src;
        cart.push({ 
            name, 
            price, 
            qty, 
            image: img 
        });
    }

    renderCart();
    actualizarContadorCarrito();
    
    // Pequeña animación de feedback
    buttonElement.textContent = '✓ Agregado';
    setTimeout(() => {
        buttonElement.textContent = '➕ Agregar';
    }, 1000);
}

// =========================
// ACTUALIZAR CONTADOR DEL BOTÓN FLOTANTE
// =========================
function actualizarContadorCarrito() {
    const contador = document.getElementById('cart-count-display');
    if (contador) {
        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        contador.textContent = totalItems;
    }
}

// =========================
// MOSTRAR CARRITO (dentro del modal)
// =========================
function renderCart() {
    const list = document.getElementById("cart-list");
    const totalEl = document.getElementById("total");

    if (!list) return;

    list.innerHTML = "";

    if (cart.length === 0) {
        list.innerHTML = "<li style='text-align:center; padding:20px;'>🛒 El carrito está vacío</li>";
        if (totalEl) totalEl.textContent = "$0";
        return;
    }

    let total = 0;

    cart.forEach((item, index) => {
        let subtotal = item.price * item.qty;
        total += subtotal;

        let li = document.createElement("li");
        li.innerHTML = `
            <div class="cart-item">
                <img class="cart-item-img" src="${item.image}" alt="${item.name}">
                <div class="cart-item-info">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">$${item.price.toLocaleString()} c/u</div>
                    <div class="cart-item-actions">
                        <button onclick="changeQty(${index}, -1)">-</button>
                        <span style="margin:0 8px;">${item.qty}</span>
                        <button onclick="changeQty(${index}, 1)">+</button>
                        <button class="delete-btn" onclick="removeItem(${index})">🗑</button>
                    </div>
                </div>
                <div class="cart-item-price" style="font-weight:bold;">
                    $${subtotal.toLocaleString()}
                </div>
            </div>
        `;
        list.appendChild(li);
    });

    if (totalEl) {
        totalEl.textContent = "$" + total.toLocaleString();
    }
}

// =========================
// CAMBIAR CANTIDAD
// =========================
function changeQty(index, change) {
    const newQty = cart[index].qty + change;
    
    if (newQty > 5) {
        alert("Máximo 5 unidades por producto");
        return;
    }
    
    if (newQty <= 0) {
        cart.splice(index, 1);
    } else {
        cart[index].qty = newQty;
    }

    renderCart();
    actualizarContadorCarrito();
}

// =========================
// ELIMINAR PRODUCTO
// =========================
function removeItem(index) {
    cart.splice(index, 1);
    renderCart();
    actualizarContadorCarrito();
}

// =========================
// MODAL DE PAGO
// =========================
function openPayment() {
    if (cart.length === 0) {
        alert("🛒 El carrito está vacío. Agrega productos para continuar.");
        return;
    }
    
    const modal = document.getElementById("payment-modal");
    if (modal) {
        modal.style.display = "flex";
    }
    
    // Limpiar campos
    document.getElementById("card-number").value = "";
    document.getElementById("card-name").value = "";
    document.getElementById("card-exp").value = "";
    document.getElementById("card-cvv").value = "";
    document.getElementById("payment-status").textContent = "";
}

function closePayment() {
    const modal = document.getElementById("payment-modal");
    if (modal) {
        modal.style.display = "none";
    }
}

// =========================
// VALIDACIÓN DE FECHA
// =========================
function isValidExpiry(exp) {
    if (!/^\d{2}\/\d{2}$/.test(exp)) return false;
    let [month, year] = exp.split("/").map(Number);
    if (month < 1 || month > 12) return false;
    year += 2000;
    const now = new Date();
    const currentYear = now.getFullYear();
    const currentMonth = now.getMonth() + 1;
    if (year < currentYear) return false;
    if (year === currentYear && month < currentMonth) return false;
    return true;
}

// =========================
// PROCESAR PAGO
// =========================
function processPayment() {
    const status = document.getElementById("payment-status");
    let number = document.getElementById("card-number").value.replace(/\s+/g, "");
    let name = document.getElementById("card-name").value.trim();
    let exp = document.getElementById("card-exp").value.trim();
    let cvv = document.getElementById("card-cvv").value.trim();

    const validCards = ["4242424242424242", "5555555555554444"];
    const blockedCards = ["1111111111111111"];

    status.style.color = "red";

    if (!number || !name || !exp || !cvv) {
        status.textContent = "❌ Completa todos los campos";
        return;
    }

    if (blockedCards.includes(number)) {
        status.textContent = "❌ Tarjeta rechazada";
        return;
    }

    if (!validCards.includes(number)) {
        status.textContent = "❌ Tarjeta inválida (usa 4242424242424242 o 5555555555554444)";
        return;
    }

 
    if (cvv.length !==  3) {
    status.textContent = "❌ CVV inválido";
    return;
}

    if (!isValidExpiry(exp)) {
        status.textContent = "❌ Tarjeta vencida o fecha inválida";
        return;
    }

    status.style.color = "black";
    status.textContent = "⏳ Procesando...";

    setTimeout(() => {
        status.style.color = "green";
        status.textContent = "✅ Pago aprobado";

        setTimeout(() => {
            generateTicket();
            closePayment();
            cerrarCarrito(); // Cierra el carrito después del pago
            cart = [];
            renderCart();
            actualizarContadorCarrito();
            alert("🎉 ¡Compra realizada con éxito! Revisa tu factura descargada.");
        }, 1500);
    }, 2000);
}

// =========================
// GENERAR TICKET PDF
// =========================
function generateTicket() {
    if (typeof window.jspdf === 'undefined') {
        alert("Error: No se pudo generar el ticket.");
        return;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    let y = 85; 
    let total = 0;

    // --- ENCABEZADO Y DATOS DEL CLIENTE ---
    doc.setFontSize(18);
    doc.text("PA MATAR LA SED", 105, 15, { align: "center" });
    
    doc.setFontSize(10);
    doc.setFont(undefined, 'bold');
    doc.text("DATOS DEL CLIENTE:", 14, 35);
    doc.setFont(undefined, 'normal');
    doc.text("Nombre: " + (window.usuarioLogueado?.nombre || "Cliente"), 14, 42);
    doc.text("Email: " + (window.usuarioLogueado?.email || "N/A"), 14, 48);
    doc.text("Dirección: " + (window.usuarioLogueado?.direccion || "N/A"), 14, 54);

    doc.text("Fecha: " + new Date().toLocaleString(), 14, 65);
    doc.text("Transacción: #" + Math.floor(Math.random() * 1000000), 14, 71);
    
    doc.line(14, 75, 196, 75); 
    
    // TABLA DE PRODUCTOS
    doc.setFont(undefined, 'bold');
    doc.text("Producto", 14, 82);
    doc.text("Cant", 120, 82);
    doc.text("Subtotal", 160, 82);
    doc.setFont(undefined, 'normal');
    
    cart.forEach(item => {
        let subtotal = item.price * item.qty;
        total += subtotal;
        
        let nombre = item.name.length > 28 ? item.name.substring(0, 25) + "..." : item.name;
        doc.text(nombre, 14, y);
        doc.text(String(item.qty), 120, y);
        doc.text("$" + subtotal.toLocaleString(), 160, y);
        y += 8;
    });

    // --- SECCIÓN FINAL: TOTAL AL FONDO ---
    y += 10; // Espacio después del último producto
    doc.line(14, y - 5, 196, y - 5); // Línea sobre el total
    
    doc.setFontSize(14);
    doc.setFont(undefined, 'bold');
    doc.text("TOTAL A PAGAR:", 120, y);
    doc.text("$" + total.toLocaleString(), 160, y);
    
    // Pie de página legal
    doc.setFontSize(9);
    doc.setFont(undefined, 'italic');
    doc.text("¡Gracias por preferir Pa' Matar la Sed!", 105, 270, { align: "center" });
    doc.text("Beber con moderación. Prohibida la venta a menores de 18 años.", 105, 276, { align: "center" });

    // Descargar el archivo
    doc.save("boleta_" + (window.usuarioLogueado?.nombre || "compra") + ".pdf");
}
// Cerrar modales al hacer click fuera
window.onclick = function(event) {
    const cartModal = document.getElementById("cart-modal");
    const paymentModal = document.getElementById("payment-modal");
    
    if (event.target === cartModal) {
        cerrarCarrito();
    }
    if (event.target === paymentModal) {
        closePayment();
    }
}