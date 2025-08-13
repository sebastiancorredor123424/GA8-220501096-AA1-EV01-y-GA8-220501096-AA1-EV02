<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Políticas - Tienda de Ropa Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
    }
    .policy-container {
      background: white;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      padding: 2rem;
      margin: 2rem auto;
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
    .policy-section {
      margin-bottom: 2rem;
    }
    .policy-section h3 {
      color: #2c3e50;
      border-bottom: 1px solid #eee;
      padding-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <header class="bg-primary text-white text-center py-4 position-relative">
    <h1>Políticas de la Tienda</h1>
    <div class="top-links">
      <a href="/catalogo"><i class="fas fa-store"></i> Catálogo</a>
      <a href="/ofertas"><i class="fas fa-tag"></i> Ofertas</a>
      <a href="/carrito"><i class="fas fa-shopping-cart"></i> Carrito</a>
      <a href="/usuario"><i class="fas fa-user"></i> Usuario</a>
    </div>
  </header>

  <main class="container">
    <div class="policy-container">
      <div class="policy-section">
        <h3><i class="fas fa-truck"></i> Política de Envíos</h3>
        <p>Realizamos envíos a todo el país. El tiempo de entrega varía según la ubicación:</p>
        <ul>
          <li>Ciudades principales: 2-3 días hábiles</li>
          <li>Otras ciudades: 3-5 días hábiles</li>
          <li>Zonas rurales: 5-7 días hábiles</li>
        </ul>
        <p>Los envíos son gratuitos para compras superiores a $200,000. Para compras menores, el costo de envío es de $15,000.</p>
      </div>

      <div class="policy-section">
        <h3><i class="fas fa-exchange-alt"></i> Política de Devoluciones</h3>
        <p>Aceptamos devoluciones dentro de los 15 días posteriores a la recepción del producto. Para ser elegible para devolución:</p>
        <ul>
          <li>El producto debe estar en su estado original</li>
          <li>Debe incluir todas las etiquetas y empaques</li>
          <li>Debe presentar el comprobante de compra</li>
        </ul>
        <p>El reembolso se realizará mediante el mismo método de pago utilizado en la compra.</p>
      </div>

      <div class="policy-section">
        <h3><i class="fas fa-lock"></i> Política de Privacidad</h3>
        <p>Respetamos tu privacidad y protegemos tus datos personales. La información que nos proporcionas se utiliza únicamente para:</p>
        <ul>
          <li>Procesar tus pedidos</li>
          <li>Mejorar tu experiencia de compra</li>
          <li>Enviar información relevante sobre nuestros productos (solo si aceptaste recibirla)</li>
        </ul>
        <p>Nunca compartiremos tu información con terceros sin tu consentimiento explícito.</p>
      </div>
    </div>
  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Tienda de Ropa Online</p>
    <a href="/catalogo" class="back-to-catalog">Volver al Catálogo</a>
  </footer>
</body>
</html>