<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Perfil - Tienda de Ropa Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --color-primario: #2c3e50;
      --color-secundario: #ecf0f1;
      --color-acento: #e74c3c;
      --color-exito: #28a745;
      --color-advertencia: #ffc107;
      --color-texto: #333;
      --sombra: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    body {
      background-color: var(--color-secundario);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: var(--color-texto);
    }
    
    .profile-container {
      background: white;
      border-radius: 15px;
      box-shadow: var(--sombra);
      overflow: hidden;
      margin-top: 2rem;
      transition: all 0.3s ease;
    }
    
    .profile-container:hover {
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .profile-header {
      background: var(--color-primario);
      color: white;
      padding: 2rem;
      text-align: center;
      position: relative;
    }
    
    .profile-img-container {
      position: relative;
      display: inline-block;
      margin-bottom: 1rem;
    }
    
    .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid white;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      cursor: pointer;
    }
    
    .profile-img:hover {
      transform: scale(1.05);
    }
    
    .change-photo-btn {
      position: absolute;
      bottom: 10px;
      right: 10px;
      background: var(--color-acento);
      color: white;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border: 2px solid white;
      transition: all 0.3s ease;
    }
    
    .change-photo-btn:hover {
      background: #c0392b;
      transform: rotate(15deg);
    }
    
    .user-name {
      font-weight: 600;
      margin-bottom: 0.5rem;
    }
    
    .user-email {
      opacity: 0.8;
      font-size: 0.9rem;
    }
    
    .last-login {
      font-size: 0.8rem;
      opacity: 0.7;
      margin-top: 0.5rem;
    }
    
    .profile-body {
      padding: 2rem;
    }
    
    .form-label {
      font-weight: 600;
      color: var(--color-primario);
    }
    
    .form-control {
      border-radius: 8px;
      padding: 0.75rem;
      border: 1px solid #ddd;
      transition: all 0.3s ease;
    }
    
    .form-control:focus {
      border-color: var(--color-primario);
      box-shadow: 0 0 0 0.25rem rgba(44, 62, 80, 0.25);
    }
    
    .btn-save {
      background: var(--color-primario);
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
      width: 100%;
    }
    
    .btn-save:hover {
      background: #1a252f;
      transform: translateY(-2px);
    }
    
    .btn-logout {
      background: var(--color-acento);
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
      width: 100%;
      margin-top: 1rem;
    }
    
    .btn-logout:hover {
      background: #c0392b;
      transform: translateY(-2px);
    }
    
    .btn-catalog {
      background: var(--color-exito);
      color: white;
      border: none;
      padding: 0.75rem;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
      width: 100%;
      margin-top: 1rem;
    }
    
    .btn-catalog:hover {
      background: #218838;
      transform: translateY(-2px);
    }
    
    .section-title {
      color: var(--color-primario);
      font-weight: 600;
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 0.5rem;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 3px;
      background: var(--color-acento);
    }
    
    /* Modal para cambiar foto */
    .modal-content {
      border-radius: 15px;
      overflow: hidden;
    }
    
    .modal-header {
      background: var(--color-primario);
      color: white;
      border-bottom: none;
    }
    
    .modal-footer {
      border-top: none;
    }
    
    .btn-close-white {
      filter: invert(1);
    }
    
    .profile-preview {
      width: 200px;
      height: 200px;
      object-fit: cover;
      border-radius: 50%;
      margin: 0 auto 1rem;
      display: block;
      border: 3px solid var(--color-primario);
    }
    
    .upload-btn {
      position: relative;
      overflow: hidden;
      display: inline-block;
    }
    
    .upload-btn input[type="file"] {
      position: absolute;
      left: 0;
      top: 0;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
    }
    
    /* Animaciones */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade {
      animation: fadeIn 0.5s ease-out forwards;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="profile-container animate-fade">
          <!-- Encabezado del perfil -->
          <div class="profile-header">
            <div class="profile-img-container">
              <img id="profile-image" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Foto de perfil" class="profile-img">
              <div class="change-photo-btn" data-bs-toggle="modal" data-bs-target="#photoModal">
                <i class="fas fa-camera"></i>
              </div>
            </div>
            <h4 class="user-name" id="user-name">Juan Pérez</h4>
            <div class="user-email" id="user-email">usuario@ejemplo.com</div>
            <div class="last-login">Último acceso: <span id="last-login">23 de mayo de 2025</span></div>
          </div>
          
          <!-- Cuerpo del perfil -->
          <div class="profile-body">
            <h5 class="section-title">Información Personal</h5>
            
            <form id="profile-form">
              <div class="mb-4">
                <label for="name" class="form-label">Nombre completo</label>
                <input type="text" class="form-control" id="name" value="Juan Pérez">
              </div>
              
              <div class="mb-4">
                <label for="phone" class="form-label">Teléfono</label>
                <input type="tel" class="form-control" id="phone" value="+57 321 456 7890">
              </div>
              
              <div class="mb-4">
                <label for="address" class="form-label">Dirección</label>
                <textarea class="form-control" id="address" rows="2">Calle 123 #45-67, Bogotá</textarea>
              </div>
              
              <h5 class="section-title mt-5">Seguridad</h5>
              
              <div class="mb-4">
                <label for="current-password" class="form-label">Contraseña actual</label>
                <input type="password" class="form-control" id="current-password">
              </div>
              
              <div class="mb-4">
                <label for="new-password" class="form-label">Nueva contraseña</label>
                <input type="password" class="form-control" id="new-password">
              </div>
              
              <div class="mb-4">
                <label for="confirm-password" class="form-label">Confirmar nueva contraseña</label>
                <input type="password" class="form-control" id="confirm-password">
              </div>
              
              <button type="submit" class="btn btn-save mt-4">
                <i class="fas fa-save me-2"></i>Guardar Cambios
              </button>
            </form>
            
            <button class="btn btn-logout" onclick="cerrarSesion()">
              <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
            </button>
            
            <button class="btn btn-catalog" onclick="irAlCatalogo()">
              <i class="fas fa-tshirt me-2"></i>Volver al Catálogo
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para cambiar foto de perfil -->
  <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Cambiar foto de perfil</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center">
          <img id="profile-preview" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="profile-preview mb-4">
          
          <div class="d-flex justify-content-center gap-3">
            <div class="upload-btn">
              <button class="btn btn-primary">
                <i class="fas fa-upload me-2"></i>Subir imagen
                <input type="file" id="file-input" accept="image/*">
              </button>
            </div>
            
            <button class="btn btn-secondary" onclick="usarFotoPredeterminada()">
              <i class="fas fa-user me-2"></i>Predeterminada
            </button>
          </div>
          
          <div class="mt-4">
            <label for="image-url" class="form-label">O pega la URL de una imagen</label>
            <input type="text" class="form-control" id="image-url" placeholder="https://ejemplo.com/foto.jpg">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" onclick="guardarFotoPerfil()">Guardar cambios</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Cargar datos del usuario al iniciar
    document.addEventListener('DOMContentLoaded', function() {
      // Cargar datos del localStorage o usar valores por defecto
      const userData = JSON.parse(localStorage.getItem('userData')) || {
        name: 'Juan Pérez',
        email: 'usuario@ejemplo.com',
        phone: '+57 321 456 7890',
        address: 'Calle 123 #45-67, Bogotá',
        profileImage: localStorage.getItem('profileImage') || 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png',
        lastLogin: '23 de mayo de 2025'
      };
      
      // Mostrar datos en el formulario
      document.getElementById('user-name').textContent = userData.name;
      document.getElementById('user-email').textContent = userData.email;
      document.getElementById('last-login').textContent = userData.lastLogin;
      document.getElementById('name').value = userData.name;
      document.getElementById('phone').value = userData.phone;
      document.getElementById('address').value = userData.address;
      document.getElementById('profile-image').src = userData.profileImage;
      
      // Configurar el input de archivo para previsualización
      document.getElementById('file-input').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
          const reader = new FileReader();
          reader.onload = function(event) {
            document.getElementById('profile-preview').src = event.target.result;
          };
          reader.readAsDataURL(e.target.files[0]);
        }
      });
      
      // Configurar el input de URL para previsualización
      document.getElementById('image-url').addEventListener('input', function() {
        const url = this.value.trim();
        if (url) {
          document.getElementById('profile-preview').src = url;
        }
      });
    });
    
    // Guardar foto de perfil
    function guardarFotoPerfil() {
      const newImage = document.getElementById('profile-preview').src;
      localStorage.setItem('profileImage', newImage);
      document.getElementById('profile-image').src = newImage;
      
      // Cerrar modal
      const modal = bootstrap.Modal.getInstance(document.getElementById('photoModal'));
      modal.hide();
      
      // Mostrar notificación
      alert('Foto de perfil actualizada correctamente');
    }
    
    // Usar foto predeterminada
    function usarFotoPredeterminada() {
      document.getElementById('profile-preview').src = 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
      document.getElementById('image-url').value = '';
      document.getElementById('file-input').value = '';
    }
    
    // Guardar datos del formulario
    document.getElementById('profile-form').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const userData = {
        name: document.getElementById('name').value,
        email: document.getElementById('user-email').textContent,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value,
        profileImage: localStorage.getItem('profileImage') || 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png',
        lastLogin: document.getElementById('last-login').textContent
      };
      
      localStorage.setItem('userData', JSON.stringify(userData));
      
      // Actualizar nombre en el encabezado
      document.getElementById('user-name').textContent = userData.name;
      
      // Mostrar notificación
      alert('Datos guardados correctamente');
    });
    
    // Cerrar sesión
    function cerrarSesion() {
      localStorage.removeItem('authToken');
      alert('Has cerrado sesión correctamente');
      window.location.href = '/index';
    }
    
    // Ir al catálogo
    function irAlCatalogo() {
      window.location.href = '/catalogo';
    }
  </script>
</body>
</html>