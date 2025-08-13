<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catálogo - Tienda de Ropa Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <style>
    :root {
      --color-primario: #2c3e50; /* Mismo azul que detalles de producto */
      --color-secundario: #ecf0f1;
      --color-acento: #e74c3c;
      --color-exito: #27ae60;
      --color-texto: #333;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
    }
    
    .header {
      background-color: var(--color-primario);
      color: white;
      padding: 1.5rem 0;
      position: relative;
    }
    
    .top-links {
      position: absolute;
      top: 20px;
      right: 20px;
      display: flex;
      align-items: center;
    }
    
    .top-links a {
      color: white;
      margin-left: 15px;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .top-links a:hover {
      color: var(--color-acento);
    }
    
    .profile-icon {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid white;
      transition: all 0.3s ease;
    }
    
    .profile-icon:hover {
      transform: scale(1.1);
      border-color: var(--color-acento);
    }
    
    .product-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: all 0.3s ease;
      position: relative;
    }
    
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .product-image {
      width: 100%;
      height: 250px;
      object-fit: cover;
      transition: all 0.3s ease;
    }
    
    .product-card:hover .product-image {
      transform: scale(1.05);
    }
    
    .product-info {
      padding: 1.5rem;
    }
    
    .product-title {
      font-weight: bold;
      margin-bottom: 0.5rem;
      color: var(--color-primario);
      font-size: 1.1rem;
    }
    
    .product-price {
      font-weight: bold;
      color: var(--color-acento);
      margin: 0.5rem 0;
      font-size: 1.2rem;
    }
    
    .add-to-cart {
      background: var(--color-primario);
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      font-weight: 600;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    
    .add-to-cart:hover {
      background: var(--color-acento);
      transform: translateY(-2px);
    }
    
    .btn-details {
      background: var(--color-secundario);
      color: var(--color-texto);
      border: none;
      padding: 0.75rem;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      font-weight: 600;
      transition: all 0.3s ease;
      margin-top: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    
    .btn-details:hover {
      background: #d5dbdb;
      transform: translateY(-2px);
    }
    
    .no-results {
      text-align: center;
      padding: 3rem;
      margin: 2rem auto;
      max-width: 500px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .no-results img {
      width: 150px;
      height: auto;
      margin-bottom: 1.5rem;
      opacity: 0.7;
    }
    
    .no-results h3 {
      color: var(--color-primario);
      margin-bottom: 1rem;
      font-weight: 600;
    }
    
    .no-results p {
      color: var(--color-texto);
      margin-bottom: 1.5rem;
    }
    
    .cart-animation {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: var(--color-exito);
      color: white;
      padding: 1rem 2rem;
      border-radius: 50px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      z-index: 1000;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 600;
      animation: cartBounce 1.5s ease forwards;
    }
    
    @keyframes cartBounce {
      0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
      20% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; }
      40% { transform: translate(-50%, -50%) scale(0.9); }
      60% { transform: translate(-50%, -50%) scale(1.05); }
      80% { transform: translate(-50%, -50%) scale(0.95); }
      100% { transform: translate(-50%, -150%) scale(1); opacity: 0; }
    }
    
    .search-box {
      width: 100%;
      max-width: 600px;
      margin: 0 auto;
      position: relative;
    }
    
    .search-box input {
      padding-left: 3rem;
      border-radius: 50px;
      border: none;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .search-icon {
      position: absolute;
      left: 1.25rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--color-texto);
      opacity: 0.5;
    }
    
    .badge-new {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: var(--color-acento);
      color: white;
      padding: 0.25rem 0.75rem;
      border-radius: 50px;
      font-size: 0.8rem;
      font-weight: bold;
      z-index: 1;
    }
  </style>
</head>
<body>
  <header class="header text-center py-4">
    <h1 class="mb-4">Tienda de Ropa Online</h1>
    <div class="search-box">
      <i class="fas fa-search search-icon"></i>
      <input type="text" id="search" class="form-control py-2" placeholder="Buscar productos..." oninput="filterProducts()">
    </div>
<div class="top-links">
  <a href="/ofertas"><i class="fas fa-tag"></i> Ofertas</a>
  <a href="/carrito"><i class="fas fa-shopping-cart"></i> Carrito</a>
  <a href="/usuario" id="profile-link"><i class="fas fa-user"></i> Usuario</a>
  <a href="/politicas"><i class="fas fa-file-contract"></i> Políticas</a>
  <a href="/gestion"><i class="fas fa-laptop-house"></i> Salas TIC</a>
</div>


  <main class="container my-5">
    <div class="row g-4" id="product-list">
      <!-- Productos se cargarán aquí dinámicamente -->
    </div>
    <div id="no-results" class="no-results" style="display: none;">
      <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="No encontrado">
      <h3>¡Ups! No encontramos lo que buscas</h3>
      <p>Parece que no tenemos productos que coincidan con tu búsqueda. Revisa el nombre o prueba con otras palabras clave.</p>
      <button class="btn btn-primary" onclick="document.getElementById('search').value=''; filterProducts()">
        <i class="fas fa-tshirt me-2"></i>Ver todos los productos
      </button>
    </div>
  </main>

  <footer class="bg-dark text-white text-center py-4">
    <div class="container">
      <p class="mb-0">&copy; 2025 Tienda de Ropa Online. Todos los derechos reservados.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Datos de productos con detalles completos
    const products = [
      { 
        id: 1, 
        name: 'Camisa Blanca', 
        price: 99900, 
        description: 'Camisa 100% algodón para ocasiones formales', 
        image: '/images/camisa-blanca.jpg',
        details: 'Camisa blanca clásica de manga larga. Material: 100% algodón orgánico. Cuello clásico con botones. Disponible en tallas S, M, L, XL. Ideal para eventos formales y de negocios. Costuras reforzadas para mayor durabilidad.',
        sizes: ['S', 'M', 'L', 'XL'],
        colors: ['Blanco']
      },
      { 
        id: 2, 
        name: 'Traje Negro', 
        price: 399900, 
        description: 'Traje formal de dos piezas en lana premium', 
        image: '/images/traje-negro.png',
        details: 'Traje negro elegante de dos piezas. Chaqueta de corte slim fit con solapas delgadas. Pantalón a medida con pliegues discretos. Material: Lana premium 90%, poliéster 10% para mayor elasticidad. Incluye botones metálicos y forro de seda. Perfecto para bodas y eventos de gala.',
        sizes: ['38', '40', '42', '44', '46'],
        colors: ['Negro']
      },
      { 
        id: 3, 
        name: 'Vestido Rojo', 
        price: 279900, 
        description: 'Vestido elegante en satén para eventos', 
        image: '/images/vestido-rojo.png',
        details: 'Vestido rojo de satén con corte princesa que realza la figura. Escote en V moderado y espalda descubierta con detalle de nudo. Largo hasta el suelo con abertura discreta. Forro interno suave para mayor comodidad. Disponible en tallas XS a XXL. Ideal para fiestas y eventos especiales.',
        sizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
        colors: ['Rojo vino']
      },
      { 
        id: 4, 
        name: 'Conjunto Barcelona', 
        price: 249900, 
        description: 'Conjunto deportivo oficial del FC Barcelona', 
        image: '/images/conjunto-barcelona.png',
        details: 'Conjunto oficial de la temporada actual del FC Barcelona. Incluye camiseta de juego y pantalón corto. Material transpirable Dry-Fit con tecnología de absorción de humedad. Escudo y patrocinadores bordados (no serigrafiados). Disponible en todas las tallas para adultos y niños.',
        sizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
        colors: ['Azul granate', 'Dorado']
      },
      { 
        id: 5, 
        name: 'Conjunto Argentina', 
        price: 229900, 
        description: 'Conjunto deportivo oficial de Argentina', 
        image: '/images/conjunto-argentina.png',
        details: 'Conjunto titular de la selección argentina. Camiseta con detalles en dorado y pantalón azul marino. Tecnología de absorción de humedad AEROREADY. Escudo y estrellas bordadas en 3D. Diseño conmemorativo. Disponible en tallas para adultos y niños.',
        sizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
        colors: ['Azul y blanco', 'Dorado']
      },
      { 
        id: 6, 
        name: 'Gorra Wetzcol', 
        price: 39900, 
        description: 'Gorra ajustable de diseño urbano', 
        image: '/images/gorra-wetzcol.png',
        details: 'Gorra plana con ajuste trasero de hebilla. Visera curva con costuras reforzadas. Material: 100% algodón twill para mayor durabilidad. Diseño urbano con logo bordado en el frente. Disponible en varios colores: negro, azul marino, gris y beige. Ajuste universal para adultos.',
        sizes: ['Única'],
        colors: ['Negro', 'Azul marino', 'Gris', 'Beige']
      },
      
      { 
        id: 7, 
        name: 'Camiseta Doraemon', 
        price: 89900, 
        description: 'Camiseta con estampado de Doraemon en algodón 100%', 
        image: '/images/doraemon.jpg',
        details: 'Camiseta casual con estampado frontal a todo color de Doraemon, el gato cósmico. Diseño exclusivo licenciado. Material: 100% algodón orgánico peinado para mayor suavidad. Corte regular fit. Tallas disponibles: S, M, L, XL. Lavable a máquina sin perder color. Ideal para fans del anime y manga.',
        sizes: ['S', 'M', 'L', 'XL'],
        colors: ['Azul', 'Blanco'],
        isNew: true
      },
      { 
        id: 8, 
        name: 'Camiseta Dragon Ball', 
        price: 129900, 
        description: 'Camiseta Dragon Ball edición especial', 
        image: '/images/dragon-ball.jpg',
        details: 'Camiseta coleccionable con diseño exclusivo de Goku en su transformación Ultra Instinto. Estampado de alta calidad que no se decolora. Material: Algodón premium de 200 gr/m² para mayor durabilidad. Corte slim fit. Edición limitada con certificado de autenticidad. Disponible en tallas S a XXL. No usar lejía.',
        sizes: ['S', 'M', 'L', 'XL', 'XXL'],
        colors: ['Negro', 'Blanco'],
        isNew: true
      },
      { 
        id: 9, 
        name: 'Conjunto Manchester United', 
        price: 189900, 
        description: 'Conjunto Oficial del Manchester United equipación alternativa', 
        image: '/images/manchester-zaul.jpg',
        details: 'Conjunto alternativo oficial del Manchester United para la temporada actual. Incluye camiseta de juego y pantalón corto. Tecnología de enfriamiento AEROREADY que mantiene la piel seca. Patrocinadores bordados (no serigrafiados). Tejido 100% poliéster reciclado. Disponible en tallas para adultos y niños. Lavar a máquina a 30°C.',
        sizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
        colors: ['Verde', 'Blanco'],
        isNew: true
      }
    ];

    const productList = document.getElementById('product-list');
    const noResults = document.getElementById('no-results');
    const profileLink = document.getElementById('profile-link');

    // Cargar imagen de perfil si existe
    function loadProfileImage() {
      const profilePic = localStorage.getItem('profileImage') || 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
      profileLink.innerHTML = `<img src="${profilePic}" class="profile-icon me-2"><span>Usuario</span>`;
    }

    // Renderizar productos
    function renderProducts(filteredProducts) {
      productList.innerHTML = '';
      
      if (filteredProducts.length === 0) {
        noResults.style.display = 'block';
      } else {
        noResults.style.display = 'none';
        filteredProducts.forEach(product => {
          const productCard = document.createElement('div');
          productCard.classList.add('col-md-4', 'mb-4');
          
          let newBadge = '';
          if (product.isNew) {
            newBadge = '<span class="badge-new animate__animated animate__pulse animate__infinite">NUEVO</span>';
          }
          
          productCard.innerHTML = `
            <div class="product-card h-100">
              ${newBadge}
              <img src="${product.image}" alt="${product.name}" class="product-image">
              <div class="product-info">
                <h5 class="product-title">${product.name}</h5>
                <p>${product.description}</p>
                <div class="product-price">$${product.price.toLocaleString()}</div>
                <button class="add-to-cart" onclick="addToCart(${product.id})">
                  <i class="fas fa-cart-plus"></i> Añadir al carrito
                </button>
                <a href="/detalles-producto?id=${product.id}" class="btn-details">
                  <i class="fas fa-info-circle"></i> Ver detalles
                </a>
              </div>
            </div>
          `;
          productList.appendChild(productCard);
        });
      }
    }

    // Filtrar productos
    function filterProducts() {
      const query = document.getElementById('search').value.toLowerCase();
      const filteredProducts = products.filter(product => 
        product.name.toLowerCase().includes(query) || 
        product.description.toLowerCase().includes(query)
      );
      renderProducts(filteredProducts);
    }

    // Añadir al carrito con animación
    function addToCart(productId) {
      const product = products.find(p => p.id === productId);
      if (product) {
        let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
        const itemExistente = carrito.find(item => item.id === product.id);
        
        if (itemExistente) {
          itemExistente.cantidad += 1;
        } else {
          carrito.push({
            id: product.id,
            nombre: product.name,
            precio: product.price,
            cantidad: 1,
            imagen: product.image,
            tallas: product.sizes,
            colores: product.colors
          });
        }
        
        localStorage.setItem('carrito', JSON.stringify(carrito));
        
        // Mostrar animación
        showCartAnimation(product.name);
        
        // Actualizar contador del carrito
        updateCartCount();
      }
    }

    // Mostrar animación del carrito
    function showCartAnimation(productName) {
      const animation = document.createElement('div');
      animation.className = 'cart-animation animate__animated animate__bounceIn';
      animation.innerHTML = `<i class="fas fa-check-circle"></i> ${productName} añadido al carrito`;
      document.body.appendChild(animation);
      
      setTimeout(() => {
        animation.remove();
      }, 1500);
    }

    // Actualizar contador del carrito
    function updateCartCount() {
      const carrito = JSON.parse(localStorage.getItem('carrito')) || [];
      const cartCount = carrito.reduce((total, item) => total + item.cantidad, 0);
      
      const cartLink = document.querySelector('a[href="carrito.html"]');
      if (cartCount > 0) {
        cartLink.innerHTML = `<i class="fas fa-shopping-cart"></i> Carrito (${cartCount})`;
      } else {
        cartLink.innerHTML = `<i class="fas fa-shopping-cart"></i> Carrito`;
      }
    }

    // Inicializar la página
    document.addEventListener('DOMContentLoaded', function() {
      loadProfileImage();
      renderProducts(products);
      updateCartCount();
      
      // Configurar el enlace de perfil para redirigir correctamente
      profileLink.addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = 'usuario.html';
      });
    });
  </script>
</body>
</html>