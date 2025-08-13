<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detalles del Producto – Tienda de Ropa Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
    }
    .top-links {
      position: absolute;
      top: 1rem;
      right: 1rem;
    }
    .top-links a {
      color: white;
      margin-left: 0.75rem;
      text-decoration: none;
    }
    .top-links a:hover {
      color: #ffc107;
    }
    .product-title {
      font-size: 1.75rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: #2c3e50;
    }
    .product-price {
      font-size: 1.5rem;
      font-weight: 600;
      color: #e74c3c;
      margin-right: 1rem;
    }
    .old-price {
      font-size: 1.2rem;
      color: #7f8c8d;
      text-decoration: line-through;
      margin-right: 1rem;
    }
    .discount-badge {
      font-size: 1rem;
      color: white;
      background-color: #27ae60;
      border-radius: 0.25rem;
      padding: 0.25rem 0.5rem;
    }
    .size-selector .size-option {
      display: inline-block;
      border: 1px solid #ccc;
      padding: 0.5rem 1rem;
      margin-right: 0.5rem;
      cursor: pointer;
      border-radius: 0.25rem;
      transition: all 0.2s ease;
    }
    .size-selector .size-option.selected {
      background-color: #2c3e50;
      color: white;
      border-color: #2c3e50;
    }
    .add-to-cart {
      background-color: #2c3e50;
      color: white;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 0.5rem;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .add-to-cart:hover {
      background-color: #e74c3c;
    }
    .product-image-large {
      width: 100%;
      border-radius: 0.5rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    footer {
      margin-top: 3rem;
    }
    .back-to-catalog {
      color: #e74c3c;
      text-decoration: none;
      font-weight: 600;
    }
    .back-to-catalog:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <header class="bg-primary text-white text-center py-4 position-relative mb-5">
    <h1>Detalles del Producto</h1>
    <div class="top-links">
      <a href="{{ url('catalogo') }}"><i class="fas fa-store"></i></a>
      <a href="{{ url('ofertas') }}"><i class="fas fa-tag"></i></a>
      <a href="{{ url('carrito') }}"><i class="fas fa-shopping-cart"></i></a>
      <a href="{{ url('usuario') }}"><i class="fas fa-user"></i></a>
    </div>
  </header>

  <main class="container">
    <div class="product-detail-container bg-white p-4 rounded shadow-sm">
      <div class="row">
        <div class="col-md-6 mb-4">
          <img id="product-image" src="" alt="Producto" class="product-image-large">
        </div>
        <div class="col-md-6">
          <h2 id="product-name" class="product-title"></h2>
          <div class="mb-3">
            <span id="product-price" class="product-price"></span>
            <span id="old-price" class="old-price"></span>
            <span id="discount-badge" class="discount-badge"></span>
          </div>
          <p id="product-description" class="mb-4"></p>

          <h5>Tallas disponibles</h5>
          <div class="size-selector mb-4"></div>

          <h5>Colores disponibles</h5>
          <div id="color-options" class="mb-4"></div>

          <button id="add-to-cart-btn" class="add-to-cart"><i class="fas fa-cart-plus me-2"></i>Añadir al carrito</button>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-2">&copy; 2025 Tienda de Ropa Online</p>
    <a href="{{ url('catalogo') }}" class="back-to-catalog">← Volver al Catálogo</a>
  </footer>
<script>
  const products = {!! json_encode([
    [
      'id' => 1,
      'name' => 'Camisa Blanca',
      'price' => 99900,
      'oldPrice' => null,
      'description' => 'Camisa 100% algodón...',
      'image' => asset('/images/camisa-blanca.jpg'),
      'sizes' => ['S','M','L','XL'],
      'colors' => ['Blanco']
    ],
    [
      'id' => 2,
      'name' => 'Traje Negro',
      'price' => 399900,
      'oldPrice' => 570000,
      'description' => 'Traje formal...',
      'image' => asset('/images/traje-negro.png'),
      'sizes' => ['38','40','42','44','46'],
      'colors' => ['Negro']
    ],
    [
      'id' => 3,
      'name' => 'Vestido Rojo',
      'price' => 279900,
      'oldPrice' => null,
      'description' => 'Vestido elegante...',
      'image' => asset('/images/vestido-rojo.png'),
      'sizes' => ['XS','S','M','L','XL','XXL'],
      'colors' => ['Rojo vino']
    ],
    [
      'id' => 4,
      'name' => 'Conjunto Barcelona',
      'price' => 249900,
      'oldPrice' => 312000,
      'description' => 'Conjunto deportivo...',
      'image' => asset('/images/conjunto-barcelona.png'),
      'sizes' => ['XS','S','M','L','XL','XXL'],
      'colors' => ['Azul granate', 'Dorado']
    ],
    [
      'id' => 5,
      'name' => 'Conjunto Argentina',
      'price' => 229900,
      'oldPrice' => null,
      'description' => 'Conjunto deportivo...',
      'image' => asset('/images/conjunto-argentina.png'),
      'sizes' => ['XS','S','M','L','XL','XXL'],
      'colors' => ['Azul y blanco', 'Dorado']
    ],
    [
      'id' => 6,
      'name' => 'Gorra Wetzcol',
      'price' => 39900,
      'oldPrice' => 47000,
      'description' => 'Gorra ajustable...',
      'image' => asset('/images/gorra-wetzcol.png'),
      'sizes' => ['Única'],
      'colors' => ['Negro','Azul marino','Gris','Beige']
    ],
    [
      'id' => 7,
      'name' => 'Camiseta Doraemon',
      'price' => 89900,
      'oldPrice' => null,
      'description' => 'Camiseta con estampado...',
      'image' => asset('/images/doraemon.jpg'),
      'sizes' => ['S','M','L','XL'],
      'colors' => ['Azul','Blanco']
    ],
    [
      'id' => 8,
      'name' => 'Camiseta Dragon Ball',
      'price' => 129900,
      'oldPrice' => 149900,
      'description' => 'Camiseta edición especial...',
      'image' => asset('/images/dragon-ball.jpg'),
      'sizes' => ['S','M','L','XL','XXL'],
      'colors' => ['Negro','Blanco']
    ],
    [
      'id' => 9,
      'name' => 'Conjunto Manchester United',
      'price' => 189900,
      'oldPrice' => 220000,
      'description' => 'Conjunto Oficial...',
      'image' => asset('/images/manchester-zaul.jpg'),
      'sizes' => ['XS','S','M','L','XL','XXL'],
      'colors' => ['Verde','Blanco']
    ]
  ]) !!};


    const params = new URLSearchParams(window.location.search);
    const productId = parseInt(params.get('id'));
    const product = products.find(p => p.id === productId);

    if (!product) {
      window.location.href = "{{ url('catalogo') }}";
      return;
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('product-image').src = product.image;
      document.getElementById('product-name').textContent = product.name;
      document.getElementById('product-price').textContent = `$${product.price.toLocaleString()}`;
      document.getElementById('product-description').textContent = product.description;

      if (product.oldPrice) {
        document.getElementById('old-price').textContent = `$${product.oldPrice.toLocaleString()}`;
        const discount = Math.round((1 - product.price / product.oldPrice) * 100);
        document.getElementById('discount-badge').textContent = `${discount}% OFF`;
      } else {
        document.getElementById('old-price').style.display = 'none';
        document.getElementById('discount-badge').style.display = 'none';
      }

      const sizeContainer = document.querySelector('.size-selector');
      product.sizes.forEach(size => {
        const el = document.createElement('div');
        el.className = 'size-option';
        el.textContent = size;
        el.addEventListener('click', () => {
          sizeContainer.querySelectorAll('.size-option').forEach(s => s.classList.remove('selected'));
          el.classList.add('selected');
        });
        sizeContainer.appendChild(el);
      });

      const colorsContainer = document.getElementById('color-options');
      product.colors.forEach(color => {
        const el = document.createElement('div');
        el.style = `width:30px;height:30px;border-radius:50%;margin-right:10px;cursor:pointer;background-color:${color.toLowerCase()}`;
        colorsContainer.appendChild(el);
      });

      document.getElementById('add-to-cart-btn').addEventListener('click', () => {
        let cart = JSON.parse(localStorage.getItem('carrito')) || [];
        const existing = cart.find(item => item.id === product.id);
        if (existing) existing.cantidad++;
        else cart.push({ id: product.id, nombre: product.name, precio: product.price, cantidad: 1 });
        localStorage.setItem('carrito', JSON.stringify(cart));
        alert(`${product.name} añadido al carrito`);
      });
    });
  </script>
</body>
</html>
