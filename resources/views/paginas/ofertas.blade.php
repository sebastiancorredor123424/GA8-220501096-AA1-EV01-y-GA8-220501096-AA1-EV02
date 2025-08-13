<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ofertas - Tienda de Ropa Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
    }
    .product-card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }
    .product-card:hover {
      transform: translateY(-5px);
    }
    .product-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .product-info {
      padding: 1rem;
    }
    .product-title {
      font-weight: bold;
      margin-bottom: 0.5rem;
    }
    .product-price {
      font-weight: bold;
      color: #e74c3c;
      margin: 0.5rem 0;
    }
    .old-price {
      text-decoration: line-through;
      color: #777;
      font-size: 0.9rem;
    }
    .discount-badge {
      background-color: #dc3545;
      color: white;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
      margin-left: 5px;
    }
    .add-to-cart {
      background: #2c3e50;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
    }
    .add-to-cart:hover {
      background: #e74c3c;
    }
    .top-links {
      position: absolute;
      top: 15px;
      right: 20px;
    }
    .top-links a {
      color: white;
      margin-left: 15px;
      text-decoration: none;
    }
    .back-to-catalog {
      display: block;
      text-align: center;
      margin: 20px auto;
      padding: 10px 20px;
      background-color: #28a745;
      color: white;
      border-radius: 5px;
      text-decoration: none;
      width: fit-content;
    }
    .back-to-catalog:hover {
      background-color: #218838;
      color: white;
    }
  </style>
</head>
<body>
  <header class="bg-primary text-white text-center py-4 position-relative">
    <h1>Ofertas Especiales</h1>
    <div class="top-links">
      <a href="/catalogo"><i class="fas fa-store"></i> Catálogo</a>
      <a href="/carrito"><i class="fas fa-shopping-cart"></i> Carrito</a>
      <a href="/usuario"><i class="fas fa-user"></i> Usuario</a>
      <a href="/politicas"><i class="fas fa-file-contract"></i> Políticas</a>
    </div>
  </header>

  <main class="container my-4">
    <div class="alert alert-info">
      <h4 class="alert-heading">¡Grandes descuentos!</h4>
      <p>Aprovecha nuestras ofertas por tiempo limitado. Descuentos de hasta el 30% en productos seleccionados.</p>
    </div>

    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="product-card">
          <img src="/images/traje-negro.png" alt="Traje Negro" class="product-image">
          <div class="product-info">
            <h5 class="product-title">Traje Negro <span class="discount-badge">30% OFF</span></h5>
            <p>Traje formal de dos piezas en lana premium</p>
            <div>
              <span class="old-price">$570,000</span>
              <span class="product-price">$399,900</span>
            </div>
            <button class="add-to-cart">Añadir al carrito</button>
            <a href="/detalles-producto?id=2" class="btn btn-secondary w-100 mt-2">Ver detalles</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="product-card">
          <img src="/images/conjunto-barcelona.png" alt="Conjunto Barcelona" class="product-image">
          <div class="product-info">
            <h5 class="product-title">Conjunto Barcelona <span class="discount-badge">20% OFF</span></h5>
            <p>Conjunto deportivo oficial del FC Barcelona</p>
            <div>
              <span class="old-price">$312,000</span>
              <span class="product-price">$249,900</span>
            </div>
            <button class="add-to-cart">Añadir al carrito</button>
            <a href="/detalles-producto?id=4" class="btn btn-secondary w-100 mt-2">Ver detalles</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="product-card">
          <img src="/images/gorra-wetzcol.png" alt="Gorra Wetzcol" class="product-image">
          <div class="product-info">
            <h5 class="product-title">Gorra Wetzcol <span class="discount-badge">15% OFF</span></h5>
            <p>Gorra ajustable de diseño urbano</p>
            <div>
              <span class="old-price">$47,000</span>
              <span class="product-price">$39,900</span>
            </div>
            <button class="add-to-cart">Añadir al carrito</button>
            <a href="/detalles-producto?id=6" class="btn btn-secondary w-100 mt-2">Ver detalles</a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Tienda de Ropa Online</p>
    <a href="/catalogo" class="back-to-catalog">Volver al Catálogo</a>
  </footer>
</body>
</html>