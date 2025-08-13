<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Carrito de Compras</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --color-primario: #2c3e50;
      --color-secundario: #ecf0f1;
      --color-acento: #e74c3c;
      --color-exito: #27ae60;
      --color-advertencia: #f39c12;
      --color-texto: #333;
      --color-texto-claro: #7f8c8d;
      --sombra: 0 4px 6px rgba(0, 0, 0, 0.1);
      --transicion: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      background-color: var(--color-secundario);
      color: var(--color-texto);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background-color: var(--color-primario);
      color: white;
      padding: 1.5rem 0;
      text-align: center;
      box-shadow: var(--sombra);
      position: relative;
    }

    .top-links {
      position: absolute;
      top: 20px;
      right: 20px;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .top-links a {
      color: white;
      text-decoration: none;
      transition: var(--transicion);
    }

    .top-links a:hover {
      color: var(--color-acento);
    }

    .cart-count {
      background-color: var(--color-acento);
      color: white;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.8rem;
      position: absolute;
      top: -8px;
      right: -8px;
    }

    main {
      flex: 1;
      width: 100%;
      max-width: 900px;
      margin: 2rem auto;
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: var(--sombra);
    }

    .cart-empty {
      text-align: center;
      padding: 2rem;
    }

    .cart-empty img {
      width: 150px;
      margin-bottom: 1rem;
      opacity: 0.7;
    }

    .cart-item {
      display: flex;
      align-items: center;
      padding: 1.5rem 0;
      border-bottom: 1px solid var(--color-secundario);
      gap: 1.5rem;
    }

    .cart-item:last-child {
      border-bottom: none;
    }

    .cart-item-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
    }

    .cart-item-details {
      flex: 1;
    }

    .cart-item-title {
      font-weight: bold;
      margin-bottom: 0.5rem;
      color: var(--color-primario);
    }

    .cart-item-price {
      color: var(--color-acento);
      font-weight: bold;
    }

    .cart-item-actions {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .quantity-control {
      display: flex;
      align-items: center;
      border: 1px solid #ddd;
      border-radius: 4px;
      overflow: hidden;
    }

    .quantity-btn {
      background: var(--color-secundario);
      border: none;
      width: 30px;
      height: 30px;
      cursor: pointer;
      transition: var(--transicion);
    }

    .quantity-btn:hover {
      background: #d5dbdb;
    }

    .quantity-input {
      width: 50px;
      height: 30px;
      text-align: center;
      border: none;
      border-left: 1px solid #ddd;
      border-right: 1px solid #ddd;
    }

    .remove-btn {
      background: none;
      border: none;
      color: var(--color-acento);
      cursor: pointer;
      transition: var(--transicion);
      font-size: 1.2rem;
    }

    .remove-btn:hover {
      color: #c0392b;
    }

    .cart-summary {
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 2px solid var(--color-secundario);
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 0.5rem;
    }

    .summary-total {
      font-size: 1.2rem;
      font-weight: bold;
      color: var(--color-primario);
    }

    .btn-checkout {
      background-color: var(--color-exito);
      color: white;
      border: none;
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      border-radius: 4px;
      margin-top: 1.5rem;
      cursor: pointer;
      transition: var(--transicion);
      display: block;
      width: 100%;
      font-weight: bold;
    }

    .btn-checkout:hover {
      background-color: #219653;
    }

    .back-link {
      text-align: center;
      margin-top: 2rem;
    }

    .back-link a {
      color: var(--color-primario);
      text-decoration: none;
      font-weight: bold;
      padding: 0.5rem 1rem;
      border: 2px solid var(--color-primario);
      border-radius: 4px;
      transition: var(--transicion);
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .back-link a:hover {
      background-color: var(--color-primario);
      color: white;
    }

    .notification {
      position: fixed;
      top: 20px;
      right: 20px;
      background: var(--color-exito);
      color: white;
      padding: 1rem;
      border-radius: 4px;
      box-shadow: var(--sombra);
      z-index: 1000;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    @keyframes slideOut {
      from { transform: translateX(0); opacity: 1; }
      to { transform: translateX(100%); opacity: 0; }
    }
  </style>
</head>
<body>
  <header>
    <h1>Carrito de Compras</h1>
    <div class="top-links">
      <a href="/catalogo"><i class="fas fa-store"></i> Catálogo</a>
      <a href="/carrito" class="position-relative">
        <i class="fas fa-shopping-cart"></i>
        <span id="cart-count" class="cart-count">0</span>
      </a>
      <a href="/usuario"><i class="fas fa-user"></i> Usuario</a>
    </div>
  </header>

  <main id="carrito-contenido">
    <!-- Aquí se cargarán los productos -->
  </main>

  <script>
    const contenedor = document.getElementById('carrito-contenido');
    const cartCountElement = document.getElementById('cart-count');
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

    // Función para mostrar notificación
    function showNotification(message) {
      const notification = document.createElement('div');
      notification.className = 'notification';
      notification.innerHTML = `
        <i class="fas fa-check-circle"></i>
        <span>${message}</span>
      `;
      document.body.appendChild(notification);
      
      setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
      }, 3000);
    }

    // Función para actualizar el contador del carrito
    function updateCartCount() {
      const count = carrito.reduce((total, item) => total + item.cantidad, 0);
      cartCountElement.textContent = count;
      cartCountElement.style.display = count > 0 ? 'flex' : 'none';
    }

    // Función para renderizar el carrito
    function renderizarCarrito() {
      if (carrito.length === 0) {
        contenedor.innerHTML = `
          <div class="cart-empty">
            <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="Carrito vacío">
            <h3>Tu carrito está vacío</h3>
            <p>No hay productos en tu carrito de compras</p>
            <div class="back-link">
              <a href="/catalogo"><i class="fas fa-arrow-left"></i> Ir al catálogo</a>
            </div>
          </div>`;
        return;
      }

      let html = '';
      let subtotal = 0;

      carrito.forEach((producto, index) => {
        const totalProducto = producto.precio * producto.cantidad;
        subtotal += totalProducto;
        
        html += `
          <div class="cart-item">
            <img src="${producto.imagen || 'https://via.placeholder.com/100'}" alt="${producto.nombre}" class="cart-item-img">
            <div class="cart-item-details">
              <h3 class="cart-item-title">${producto.nombre}</h3>
              <div class="cart-item-price">$${producto.precio.toLocaleString()}</div>
            </div>
            <div class="cart-item-actions">
              <div class="quantity-control">
                <button class="quantity-btn" onclick="updateQuantity(${index}, ${producto.cantidad - 1})">-</button>
                <input type="number" class="quantity-input" value="${producto.cantidad}" min="1" 
                  onchange="updateQuantity(${index}, this.value)">
                <button class="quantity-btn" onclick="updateQuantity(${index}, ${producto.cantidad + 1})">+</button>
              </div>
              <button class="remove-btn" onclick="removeItem(${index})">
                <i class="fas fa-trash-alt"></i>
              </button>
            </div>
          </div>`;
      });

      html += `
        <div class="cart-summary">
          <div class="summary-row">
            <span>Subtotal:</span>
            <span>$${subtotal.toLocaleString()}</span>
          </div>
          <div class="summary-row summary-total">
            <span>Total:</span>
            <span>$${subtotal.toLocaleString()}</span>
          </div>
          <button class="btn-checkout" onclick="window.location.href='/pagos'">
            <i class="fas fa-credit-card"></i> Finalizar compra
          </button>
          <div class="back-link">
            <a href="/catalogo"><i class="fas fa-arrow-left"></i> Volver al catálogo</a>
          </div>
        </div>`;

      contenedor.innerHTML = html;
      updateCartCount();
    }

    // Función para actualizar la cantidad de un producto
    function updateQuantity(index, newQuantity) {
      newQuantity = parseInt(newQuantity);
      if (isNaN(newQuantity)) return;
      
      if (newQuantity < 1) {
        removeItem(index);
        return;
      }
      
      carrito[index].cantidad = newQuantity;
      localStorage.setItem('carrito', JSON.stringify(carrito));
      renderizarCarrito();
      showNotification('Cantidad actualizada');
    }

    // Función para eliminar un producto del carrito
    function removeItem(index) {
      const productoEliminado = carrito[index].nombre;
      carrito.splice(index, 1);
      localStorage.setItem('carrito', JSON.stringify(carrito));
      renderizarCarrito();
      showNotification(`${productoEliminado} eliminado del carrito`);
    }

    // Inicializar la página
    document.addEventListener('DOMContentLoaded', function() {
      renderizarCarrito();
    });
  </script>
</body>
</html>