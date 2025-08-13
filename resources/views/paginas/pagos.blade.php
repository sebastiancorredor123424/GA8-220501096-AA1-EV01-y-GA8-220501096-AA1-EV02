<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pago - Tienda de Ropa Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f4f4;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .payment-container {
      background: white;
      padding: 2rem;
      margin-top: 2rem;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .form-label {
      font-weight: bold;
    }
    .btn-pago {
      background-color: #2c3e50;
      color: white;
      width: 100%;
    }
    .btn-pago:hover {
      background-color: #e74c3c;
    }
    .error-message {
      color: red;
      font-size: 0.9rem;
      display: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-center my-4">Proceso de Pago</h2>
    <div class="payment-container mx-auto col-md-6">
      <form id="payment-form" novalidate>
        <div class="mb-3">
          <label class="form-label">Nombre completo</label>
          <input type="text" class="form-control" id="name" required>
          <div class="error-message" id="error-name">Nombre es obligatorio.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Correo electrónico</label>
          <input type="email" class="form-control" id="email" required>
          <div class="error-message" id="error-email">Correo no válido.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Dirección</label>
          <input type="text" class="form-control" id="address" required>
          <div class="error-message" id="error-address">Dirección requerida.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Número de tarjeta</label>
          <input type="text" class="form-control" id="card" maxlength="16" required>
          <div class="error-message" id="error-card">Debe tener 16 dígitos.</div>
        </div>
        <div class="mb-3 row">
          <div class="col">
            <label class="form-label">Expiración (MM/AA)</label>
            <input type="text" class="form-control" id="expiry" placeholder="MM/AA" required>
            <div class="error-message" id="error-expiry">Formato inválido.</div>
          </div>
          <div class="col">
            <label class="form-label">CVV</label>
            <input type="text" class="form-control" id="cvv" maxlength="4" required>
            <div class="error-message" id="error-cvv">Código inválido.</div>
          </div>
        </div>
        <button type="submit" class="btn btn-pago mt-3">Pagar</button>
      </form>
    </div>
  </div>

  <script>
    document.getElementById("payment-form").addEventListener("submit", function(event) {
      event.preventDefault();

      // Limpiar errores previos
      const errors = document.querySelectorAll(".error-message");
      errors.forEach(error => error.style.display = "none");

      // Obtener valores
      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const address = document.getElementById("address").value.trim();
      const card = document.getElementById("card").value.trim();
      const expiry = document.getElementById("expiry").value.trim();
      const cvv = document.getElementById("cvv").value.trim();

      let isValid = true;

      // Validaciones
      if (name === "") {
        document.getElementById("error-name").style.display = "block";
        isValid = false;
      }
      if (!email.match(/^[^@]+@[^@]+\.[a-zA-Z]{2,}$/)) {
        document.getElementById("error-email").style.display = "block";
        isValid = false;
      }
      if (address === "") {
        document.getElementById("error-address").style.display = "block";
        isValid = false;
      }
      if (!card.match(/^\d{16}$/)) {
        document.getElementById("error-card").style.display = "block";
        isValid = false;
      }
      if (!expiry.match(/^(0[1-9]|1[0-2])\/\d{2}$/)) {
        document.getElementById("error-expiry").style.display = "block";
        isValid = false;
      }
      if (!cvv.match(/^\d{3,4}$/)) {
        document.getElementById("error-cvv").style.display = "block";
        isValid = false;
      }

      if (isValid) {
        alert("Pago realizado con éxito. ¡Gracias por tu compra!");
        localStorage.removeItem("carrito"); // Limpiar carrito
        window.location.href = "catalogo.html"; // Redirigir
      }
    });
  </script>
</body>
</html>
