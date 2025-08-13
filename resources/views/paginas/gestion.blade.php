<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Salas TIC - Tienda de Ropa Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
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
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--color-secundario);
      min-height: 100vh;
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
    }
    
    .top-links a {
      color: white;
      margin-left: 15px;
      text-decoration: none;
      transition: var(--transicion);
    }
    
    .top-links a:hover {
      color: var(--color-acento);
    }
    
    .sala-container {
      background: white;
      border-radius: 10px;
      box-shadow: var(--sombra);
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      transition: var(--transicion);
    }
    
    .sala-container:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
    
    .sala-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px solid #eee;
    }
    
    .sala-title {
      font-size: 1.5rem;
      font-weight: bold;
      color: var(--color-primario);
    }
    
    .sala-estado {
      padding: 0.3rem 0.8rem;
      border-radius: 20px;
      font-weight: bold;
      font-size: 0.9rem;
    }
    
    .disponible {
      background-color: rgba(39, 174, 96, 0.2);
      color: var(--color-exito);
    }
    
    .ocupada {
      background-color: rgba(231, 76, 60, 0.2);
      color: var(--color-acento);
    }
    
    .mantenimiento {
      background-color: rgba(243, 156, 18, 0.2);
      color: var(--color-advertencia);
    }
    
    .sala-info {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1rem;
    }
    
    .sala-capacidad {
      font-size: 0.9rem;
      color: var(--color-texto-claro);
    }
    
    .btn-cambiar-estado {
      background-color: var(--color-primario);
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 5px;
      cursor: pointer;
      transition: var(--transicion);
    }
    
    .btn-cambiar-estado:hover {
      background-color: var(--color-acento);
    }
    
    .resumen-global {
      background: white;
      border-radius: 10px;
      box-shadow: var(--sombra);
      padding: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .resumen-title {
      font-size: 1.2rem;
      font-weight: bold;
      margin-bottom: 1rem;
      color: var(--color-primario);
    }
    
    .resumen-stats {
      display: flex;
      justify-content: space-around;
      text-align: center;
    }
    
    .stat-item {
      padding: 0.5rem;
    }
    
    .stat-number {
      font-size: 1.8rem;
      font-weight: bold;
      color: var(--color-primario);
    }
    
    .stat-label {
      font-size: 0.9rem;
      color: var(--color-texto-claro);
    }
    
    .alertas-container {
      background: white;
      border-radius: 10px;
      box-shadow: var(--sombra);
      padding: 1.5rem;
      margin-top: 2rem;
    }
    
    .alertas-title {
      font-size: 1.2rem;
      font-weight: bold;
      margin-bottom: 1rem;
      color: var(--color-primario);
    }
    
    .alerta-item {
      display: flex;
      align-items: center;
      padding: 0.5rem 0;
      border-bottom: 1px solid #eee;
    }
    
    .alerta-icon {
      margin-right: 0.8rem;
      font-size: 1.2rem;
    }
    
    .alerta-success {
      color: var(--color-exito);
    }
    
    .alerta-warning {
      color: var(--color-advertencia);
    }
    
    .alerta-text {
      font-size: 0.9rem;
    }
    
    .divider {
      height: 1px;
      background-color: #eee;
      margin: 1.5rem 0;
    }
    
    /* Control de Acceso */
    .control-acceso {
      background: white;
      border-radius: 10px;
      box-shadow: var(--sombra);
      padding: 1.5rem;
      margin-top: 2rem;
    }
    
    .control-acceso h2 {
      color: var(--color-primario);
      font-size: 1.3rem;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .control-acceso p {
      color: var(--color-texto-claro);
      margin-bottom: 1.5rem;
    }
    
    .componentes-acceso {
      border-left: 3px solid var(--color-primario);
      padding-left: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .componente-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 0.5rem;
    }
    
    .componente-item i {
      color: var(--color-exito);
    }
    
    .acceso-actions {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
    }
    
    .btn-acceso {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      border-radius: 5px;
      cursor: pointer;
      transition: var(--transicion);
      border: none;
      font-weight: 500;
    }
    
    .btn-ver-usuarios {
      background-color: var(--color-primario);
      color: white;
    }
    
    .btn-ver-usuarios:hover {
      background-color: #1a252f;
    }
    
    .btn-historial {
      background-color: var(--color-secundario);
      color: var(--color-texto);
    }
    
    .btn-historial:hover {
      background-color: #d5dbdb;
    }
    
    /* Calendario de Reservas */
    .calendario-reservas {
      background: white;
      border-radius: 10px;
      box-shadow: var(--sombra);
      padding: 1.5rem;
      margin-top: 2rem;
    }
    
    .calendario-reservas h2 {
      color: var(--color-primario);
      font-size: 1.3rem;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .calendario-reservas p {
      color: var(--color-texto-claro);
      margin-bottom: 1.5rem;
    }
    
    .componentes-calendario {
      border-left: 3px solid var(--color-primario);
      padding-left: 1rem;
      margin-bottom: 1.5rem;
    }
    
    #calendar {
      width: 100%;
      min-height: 400px;
      background: #f9f9f9;
      border-radius: 8px;
      padding: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .btn-nueva-reserva {
      background-color: var(--color-exito);
      color: white;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 5px;
      cursor: pointer;
      transition: var(--transicion);
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .btn-nueva-reserva:hover {
      background-color: #219653;
    }
    
    /* Modal */
    .modal-content {
      border-radius: 10px;
    }
    
    .modal-header {
      background-color: var(--color-primario);
      color: white;
      border-bottom: none;
    }
    
    .modal-footer {
      border-top: none;
    }
    
    @media (max-width: 576px) {
      .acceso-actions {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <header class="header text-center position-relative">
    <h1>Gestión de Salas TIC</h1>
    <div class="top-links">
      <a href="/catalogo"><i class="fas fa-tshirt"></i> Catálogo</a>
      <a href="/ofertas"><i class="fas fa-tag"></i> Ofertas</a>
      <a href="/carrito"><i class="fas fa-shopping-cart"></i> Carrito</a>
      <a href="/usuario"><i class="fas fa-user"></i> Usuario</a>
    </div>
  </header>

  <main class="container my-4">
    <div class="resumen-global">
      <h2 class="resumen-title">Resumen Global</h2>
      <div class="resumen-stats">
        <div class="stat-item">
          <div class="stat-number" id="total-salas">3</div>
          <div class="stat-label">Total de Salas</div>
        </div>
        <div class="stat-item">
          <div class="stat-number" id="salas-disponibles">1</div>
          <div class="stat-label">Disponibles</div>
        </div>
        <div class="stat-item">
          <div class="stat-number" id="salas-ocupadas">1</div>
          <div class="stat-label">Ocupadas</div>
        </div>
        <div class="stat-item">
          <div class="stat-number" id="salas-mantenimiento">1</div>
          <div class="stat-label">En Mantenimiento</div>
        </div>
      </div>
    </div>

    <div class="divider"></div>

    <!-- Sala 1 -->
    <div class="sala-container" data-sala-id="1">
      <div class="sala-header">
        <h3 class="sala-title">Sala 1</h3>
        <span class="sala-estado disponible">Disponible</span>
      </div>
      <div class="sala-info">
        <span class="sala-capacidad">Capacidad: 25 equipos</span>
        <button class="btn-cambiar-estado">Cambiar Estado</button>
      </div>
    </div>

    <!-- Sala 2 -->
    <div class="sala-container" data-sala-id="2">
      <div class="sala-header">
        <h3 class="sala-title">Sala 2</h3>
        <span class="sala-estado ocupada">Ocupada</span>
      </div>
      <div class="sala-info">
        <span class="sala-capacidad">Capacidad: 20 equipos</span>
        <button class="btn-cambiar-estado">Cambiar Estado</button>
      </div>
    </div>

    <!-- Sala 3 -->
    <div class="sala-container" data-sala-id="3">
      <div class="sala-header">
        <h3 class="sala-title">Sala 3</h3>
        <span class="sala-estado mantenimiento">Mantenimiento</span>
      </div>
      <div class="sala-info">
        <span class="sala-capacidad">Capacidad: 15 equipos</span>
        <button class="btn-cambiar-estado">Cambiar Estado</button>
      </div>
    </div>

    <div class="alertas-container">
      <h2 class="alertas-title">Alertas</h2>
      <div id="alertas-list">
        <div class="alerta-item">
          <i class="alerta-icon alerta-success fas fa-check-circle"></i>
          <span class="alerta-text">Sala 3 está en mantenimiento.</span>
        </div>
        <div class="alerta-item">
          <i class="alerta-icon alerta-warning fas fa-exclamation-circle"></i>
          <span class="alerta-text">Sala 3 sin conexión a internet.</span>
        </div>
      </div>
    </div>

    <!-- Sección de Control de Acceso -->
    <div class="control-acceso">
      <h2><i class="fas fa-door-open"></i> Control de Acceso</h2>
      <p>Herramientas para gestionar y controlar el acceso a las salas de informática.</p>
      
      <div class="componentes-acceso">
        <div class="componente-item">
          <i class="fas fa-check-circle"></i>
          <span>Autenticación de usuarios</span>
        </div>
        <div class="componente-item">
          <i class="fas fa-check-circle"></i>
          <span>Registro de ingresos y salidas de usuarios de las salas</span>
        </div>
      </div>

      <div class="acceso-actions">
        <button class="btn-acceso btn-ver-usuarios" id="btn-ver-usuarios">
          <i class="fas fa-user-check"></i> Ver Usuarios Autenticados
        </button>
        <button class="btn-acceso btn-historial" id="btn-historial">
          <i class="fas fa-history"></i> Ver Historial de Accesos
        </button>
      </div>
    </div>

    <!-- Sección de Calendario de Reservas -->
    <div class="calendario-reservas">
      <h2><i class="fas fa-calendar-alt"></i> Calendario de Reservas</h2>
      <p>Permite a los usuarios programar y gestionar reservas de salas.</p>
      
      <div class="componentes-calendario">
        <div class="componente-item">
          <i class="fas fa-check-circle"></i>
          <span>Calendario interactivo</span>
        </div>
        <div class="componente-item">
          <i class="fas fa-check-circle"></i>
          <span>Formulario para crear nuevas reservas</span>
        </div>
      </div>

      <div id="calendar"></div>

      <button class="btn-nueva-reserva" id="btn-nueva-reserva">
        <i class="fas fa-plus"></i> Nueva Reserva
      </button>
    </div>
  </main>

  <!-- Modal Usuarios Autenticados -->
  <div class="modal fade" id="modalUsuarios" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-users"></i> Usuarios Autenticados</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <table class="table">
            <thead>
              <tr>
                <th>Usuario</th>
                <th>Sala</th>
                <th>Hora Ingreso</th>
              </tr>
            </thead>
            <tbody id="usuarios-autenticados-list">
              <!-- Datos se cargarán dinámicamente -->
            </tbody>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Historial Accesos -->
  <div class="modal fade" id="modalHistorial" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-history"></i> Historial de Accesos</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <table class="table">
            <thead>
              <tr>
                <th>Usuario</th>
                <th>Sala</th>
                <th>Acción</th>
                <th>Fecha/Hora</th>
              </tr>
            </thead>
            <tbody id="historial-accesos-list">
              <!-- Datos se cargarán dinámicamente -->
            </tbody>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Nueva Reserva -->
  <div class="modal fade" id="modalReserva" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-calendar-plus"></i> Nueva Reserva</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="form-reserva">
            <div class="mb-3">
              <label for="sala-reserva" class="form-label">Sala</label>
              <select class="form-select" id="sala-reserva" required>
                <option value="" selected disabled>Seleccione una sala</option>
                <option value="1">Sala 1 (25 equipos)</option>
                <option value="2">Sala 2 (20 equipos)</option>
                <option value="3">Sala 3 (15 equipos)</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="usuario-reserva" class="form-label">Usuario</label>
              <input type="text" class="form-control" id="usuario-reserva" required>
            </div>
            <div class="mb-3">
              <label for="fecha-reserva" class="form-label">Fecha</label>
              <input type="date" class="form-control" id="fecha-reserva" required>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="hora-inicio" class="form-label">Hora Inicio</label>
                <input type="time" class="form-control" id="hora-inicio" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="hora-fin" class="form-label">Hora Fin</label>
                <input type="time" class="form-control" id="hora-fin" required>
              </div>
            </div>
            <div class="mb-3">
              <label for="descripcion-reserva" class="form-label">Descripción</label>
              <textarea class="form-control" id="descripcion-reserva" rows="3"></textarea>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btn-guardar-reserva">Guardar Reserva</button>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Tienda de Ropa Online</p>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.min.js"></script>
  <script>
    // Datos iniciales
    const salas = [
      { id: 1, nombre: "Sala 1", capacidad: 25, estado: "disponible" },
      { id: 2, nombre: "Sala 2", capacidad: 20, estado: "ocupada" },
      { id: 3, nombre: "Sala 3", capacidad: 15, estado: "mantenimiento" }
    ];

    const usuariosAutenticados = [
      { id: 1, nombre: "Juan Pérez", sala: "Sala 1", hora: "10:30 AM" },
      { id: 2, nombre: "María Gómez", sala: "Sala 2", hora: "09:15 AM" }
    ];

    const historialAccesos = [
      { usuario: "Juan Pérez", sala: "Sala 1", accion: "Ingreso", fecha: "2023-05-20 10:30 AM" },
      { usuario: "María Gómez", sala: "Sala 2", accion: "Ingreso", fecha: "2023-05-20 09:15 AM" },
      { usuario: "Carlos Ruiz", sala: "Sala 1", accion: "Salida", fecha: "2023-05-19 05:45 PM" }
    ];

    const reservas = [
      {
        id: 1,
        title: 'Reserva Sala 1 - Juan Pérez',
        start: new Date(new Date().setHours(9, 0, 0, 0)),
        end: new Date(new Date().setHours(11, 0, 0, 0)),
        sala: 1,
        usuario: 'Juan Pérez',
        descripcion: 'Clase de programación'
      },
      {
        id: 2,
        title: 'Reserva Sala 2 - María Gómez',
        start: new Date(new Date().setDate(new Date().getDate() + 1)),
        end: new Date(new Date().setDate(new Date().getDate() + 1)),
        sala: 2,
        usuario: 'María Gómez',
        descripcion: 'Taller de diseño'
      }
    ];

    // Inicializar calendario
    document.addEventListener('DOMContentLoaded', function() {
      const calendarEl = document.getElementById('calendar');
      const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: reservas,
        eventClick: function(info) {
          alert(`Reserva: ${info.event.title}\nSala: ${info.event.extendedProps.sala}\nDescripción: ${info.event.extendedProps.descripcion}`);
        }
      });
      calendar.render();

      // Actualizar estadísticas
      actualizarEstadisticas();
    });

    // Función para actualizar estadísticas
    function actualizarEstadisticas() {
      const totalSalas = salas.length;
      const disponibles = salas.filter(s => s.estado === 'disponible').length;
      const ocupadas = salas.filter(s => s.estado === 'ocupada').length;
      const mantenimiento = salas.filter(s => s.estado === 'mantenimiento').length;

      document.getElementById('total-salas').textContent = totalSalas;
      document.getElementById('salas-disponibles').textContent = disponibles;
      document.getElementById('salas-ocupadas').textContent = ocupadas;
      document.getElementById('salas-mantenimiento').textContent = mantenimiento;
    }

    // Función para cambiar el estado de las salas
    document.querySelectorAll('.btn-cambiar-estado').forEach(button => {
      button.addEventListener('click', function() {
        const salaContainer = this.closest('.sala-container');
        const salaId = parseInt(salaContainer.getAttribute('data-sala-id'));
        const estadoSpan = salaContainer.querySelector('.sala-estado');
        const sala = salas.find(s => s.id === salaId);
        
        // Rotar entre los estados posibles
        if (sala.estado === 'disponible') {
          sala.estado = 'ocupada';
          estadoSpan.textContent = 'Ocupada';
          estadoSpan.className = 'sala-estado ocupada';
        } else if (sala.estado === 'ocupada') {
          sala.estado = 'mantenimiento';
          estadoSpan.textContent = 'Mantenimiento';
          estadoSpan.className = 'sala-estado mantenimiento';
        } else {
          sala.estado = 'disponible';
          estadoSpan.textContent = 'Disponible';
          estadoSpan.className = 'sala-estado disponible';
        }
        
        // Actualizar el resumen global
        actualizarEstadisticas();
        actualizarAlertas();
      });
    });

    // Función para actualizar alertas
    function actualizarAlertas() {
      const alertasList = document.getElementById('alertas-list');
      alertasList.innerHTML = '';
      
      // Verificar salas en mantenimiento
      salas.forEach(sala => {
        if (sala.estado === 'mantenimiento') {
          const alerta = document.createElement('div');
          alerta.className = 'alerta-item';
          alerta.innerHTML = `
            <i class="alerta-icon alerta-success fas fa-check-circle"></i>
            <span class="alerta-text">${sala.nombre} está en mantenimiento.</span>
          `;
          alertasList.appendChild(alerta);
        }
        
        // Podrías añadir más condiciones para otras alertas
      });
    }

    // Modal Usuarios Autenticados
    document.getElementById('btn-ver-usuarios').addEventListener('click', function() {
      const modal = new bootstrap.Modal(document.getElementById('modalUsuarios'));
      const tbody = document.getElementById('usuarios-autenticados-list');
      tbody.innerHTML = '';
      
      usuariosAutenticados.forEach(usuario => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${usuario.nombre}</td>
          <td>${usuario.sala}</td>
          <td>${usuario.hora}</td>
        `;
        tbody.appendChild(tr);
      });
      
      modal.show();
    });

    // Modal Historial Accesos
    document.getElementById('btn-historial').addEventListener('click', function() {
      const modal = new bootstrap.Modal(document.getElementById('modalHistorial'));
      const tbody = document.getElementById('historial-accesos-list');
      tbody.innerHTML = '';
      
      historialAccesos.forEach(acceso => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${acceso.usuario}</td>
          <td>${acceso.sala}</td>
          <td>${acceso.accion}</td>
          <td>${acceso.fecha}</td>
        `;
        tbody.appendChild(tr);
      });
      
      modal.show();
    });

    // Modal Nueva Reserva
    document.getElementById('btn-nueva-reserva').addEventListener('click', function() {
      const modal = new bootstrap.Modal(document.getElementById('modalReserva'));
      
      // Establecer fecha mínima como hoy
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('fecha-reserva').min = today;
      
      // Limpiar formulario
      document.getElementById('form-reserva').reset();
      
      modal.show();
    });

    // Guardar Reserva
    document.getElementById('btn-guardar-reserva').addEventListener('click', function() {
      const form = document.getElementById('form-reserva');
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
      }
      
      const salaId = document.getElementById('sala-reserva').value;
      const usuario = document.getElementById('usuario-reserva').value;
      const fecha = document.getElementById('fecha-reserva').value;
      const horaInicio = document.getElementById('hora-inicio').value;
      const horaFin = document.getElementById('hora-fin').value;
      const descripcion = document.getElementById('descripcion-reserva').value;
      
      const sala = salas.find(s => s.id === parseInt(salaId));
      
      // Crear nueva reserva
      const nuevaReserva = {
        id: reservas.length + 1,
        title: `Reserva ${sala.nombre} - ${usuario}`,
        start: new Date(`${fecha}T${horaInicio}`),
        end: new Date(`${fecha}T${horaFin}`),
        sala: salaId,
        usuario: usuario,
        descripcion: descripcion
      };
      
      reservas.push(nuevaReserva);
      
      // Actualizar calendario
      const calendar = FullCalendar.getCalendarById('calendar');
      calendar.addEvent(nuevaReserva);
      
      // Cerrar modal
      bootstrap.Modal.getInstance(document.getElementById('modalReserva')).hide();
      
      // Mostrar mensaje de éxito
      alert('Reserva creada exitosamente');
    });

    // Inicializar alertas
    actualizarAlertas();
  </script>
</body>
</html>