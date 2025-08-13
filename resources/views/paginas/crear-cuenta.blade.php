<!DOCTYPE html>
<html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - Tienda de Ropa Online</title>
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
            color: var(--color-texto);
            background-color: var(--color-secundario);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)), 
                            url('https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            padding: 20px;
        }

        .auth-container {
            background-color: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: var(--sombra);
            width: 100%;
            max-width: 450px;
            text-align: center;
            transition: var(--transicion);
        }

        .auth-container:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .auth-logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--color-primario);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .auth-logo i {
            color: var(--color-acento);
        }

        .auth-title {
            color: var(--color-primario);
            margin-bottom: 1.8rem;
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 10px;
        }

        .auth-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--color-acento);
            border-radius: 3px;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--color-primario);
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: var(--transicion);
            background-color: #f5f5f5;
        }

        .form-control:focus {
            border-color: var(--color-primario);
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.15);
            background-color: white;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 38px;
            color: var(--color-primario);
            opacity: 0.6;
        }

        .auth-button {
            width: 100%;
            padding: 0.75rem;
            background-color: var(--color-primario);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transicion);
            margin-top: 0.5rem;
        }

        .auth-button:hover {
            background-color: var(--color-acento);
        }

        .auth-links {
            margin-top: 1.8rem;
        }

        .auth-links a {
            color: var(--color-primario);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transicion);
            display: inline-block;
            margin: 0 5px;
        }

        .auth-links a:hover {
            color: var(--color-acento);
            text-decoration: underline;
        }

        .error-message {
            color: var(--color-acento);
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: none;
            text-align: left;
        }

        .success-message {
            color: var(--color-exito);
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: none;
            text-align: center;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            margin-top: 1.5rem;
            color: var(--color-primario);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transicion);
        }

        .nav-link:hover {
            color: var(--color-acento);
        }

        .nav-link i {
            margin-right: 0.5rem;
        }

        .terms-check {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .terms-check input {
            margin-right: 10px;
            margin-top: 3px;
        }

        .terms-label {
            font-size: 0.9rem;
            text-align: left;
        }

        .terms-label a {
            color: var(--color-primario);
            font-weight: 600;
            text-decoration: none;
        }

        .terms-label a:hover {
            color: var(--color-acento);
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .auth-container {
                padding: 1.5rem;
            }
            
            .auth-logo {
                font-size: 1.3rem;
            }
            
            .auth-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-logo">
            <i class="fas fa-tshirt"></i>
            <span>Tienda de Ropa Online</span>
        </div>

        <h2 class="auth-title">Crear Cuenta</h2>

        <form id="registerForm">
            <div class="form-group">
                <label for="name" class="form-label">Nombre completo</label>
                <input type="text" class="form-control" id="name" placeholder="Juan Pérez" required>
                <i class="fas fa-user input-icon"></i>
                <div class="error-message" id="nameError">Por favor ingresa tu nombre completo</div>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="email" placeholder="usuario@example.com" required>
                <i class="fas fa-envelope input-icon"></i>
                <div class="error-message" id="emailError">Por favor ingresa un correo válido</div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" placeholder="••••••••" required>
                <i class="fas fa-lock input-icon"></i>
                <div class="error-message" id="passwordError">La contraseña debe tener al menos 8 caracteres</div>
            </div>

            <div class="form-group">
                <label for="confirmPassword" class="form-label">Confirmar contraseña</label>
                <input type="password" class="form-control" id="confirmPassword" placeholder="••••••••" required>
                <i class="fas fa-lock input-icon"></i>
                <div class="error-message" id="confirmError">Las contraseñas no coinciden</div>
            </div>

            <div class="terms-check">
                <input type="checkbox" id="terms" required>
                <label for="terms" class="terms-label">
                    Acepto los <a href="#">términos y condiciones</a> y la <a href="#">política de privacidad</a>
                </label>
            </div>

            <button type="submit" class="auth-button">
                <i class="fas fa-user-plus"></i> Crear cuenta
            </button>

            <div class="success-message" id="registerSuccess">¡Cuenta creada con éxito! Redirigiendo al catálogo...</div>
            <div class="error-message" id="registerError">Error al crear la cuenta. Inténtalo nuevamente.</div>
        </form>

        <div class="auth-links">
            <span>¿Ya tienes una cuenta?</span>
            <a href="/inicio-sesion" id="loginLink">Iniciar sesión</a>
        </div>

        <a href="/index" class="nav-link">
            <i class="fas fa-arrow-left"></i> Volver al inicio
        </a>
    </div>

    <script>
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        // Resetear mensajes y estilos
        document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));
        document.getElementById('registerSuccess').style.display = 'none';
        document.getElementById('registerError').style.display = 'none';

        // Validaciones front-end
        let isValid = true;
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const termsAccepted = document.getElementById('terms').checked;

        if(name === '') {
            document.getElementById('nameError').style.display = 'block';
            document.getElementById('name').classList.add('is-invalid');
            isValid = false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)) {
            document.getElementById('emailError').style.display = 'block';
            document.getElementById('email').classList.add('is-invalid');
            isValid = false;
        }

        if(password.length < 8) {
            document.getElementById('passwordError').style.display = 'block';
            document.getElementById('password').classList.add('is-invalid');
            isValid = false;
        }

        if(password !== confirmPassword) {
            document.getElementById('confirmError').style.display = 'block';
            document.getElementById('confirmPassword').classList.add('is-invalid');
            isValid = false;
        }

        if(!termsAccepted) {
            alert('Debes aceptar los términos y condiciones');
            isValid = false;
        }

        if(!isValid) return;

        // Envío al backend
        try {
           const response = await fetch('/api/register', { 
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        name,
        email,
        password,
        password_confirmation: confirmPassword
    })
});


            const data = await response.json();

            if(response.ok) {
                // Registro exitoso
                document.getElementById('registerSuccess').style.display = 'block';
                setTimeout(() => {
                    window.location.href = "/catalogo";
                }, 2000);
            } else {
                if(data.errors) {
                    for (const key in data.errors) {
                        const errorElement = document.getElementById(`${key}Error`);
                        if(errorElement) {
                            errorElement.textContent = data.errors[key][0];
                            errorElement.style.display = 'block';
                            const inputField = document.getElementById(key);
                            if (inputField) {
                                inputField.classList.add('is-invalid');
                            }
                        }
                    }
                } else {
                    document.getElementById('registerError').style.display = 'block';
                }
            }
        } catch(error) {
            console.error('Error al enviar el formulario:', error);
            document.getElementById('registerError').style.display = 'block';
        }
    });
    </script>
</body>
</html>