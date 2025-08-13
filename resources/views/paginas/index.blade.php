<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Ropa Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-primario: #2c3e50;
            --color-secundario: #ecf0f1;
            --color-acento: #e74c3c;
            --color-exito: #27ae60;
            --color-texto: #333;
            --sombra: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transicion: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--color-texto);
            background-color: var(--color-secundario);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), 
                            url('https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }

        .welcome-container {
            max-width: 800px;
            margin: auto;
            padding: 2rem;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: var(--sombra);
            text-align: center;
            margin-top: 5rem;
        }

        .welcome-title {
            color: var(--color-primario);
            margin-bottom: 1.5rem;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .welcome-text {
            margin-bottom: 2rem;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .start-button {
            background-color: var(--color-primario);
            color: white;
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transicion);
            box-shadow: var(--sombra);
            margin: 1rem 0;
            text-decoration: none;
            display: inline-block;
        }

        .start-button:hover {
            background-color: var(--color-acento);
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .features {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin-top: 3rem;
        }

        .feature {
            flex: 1;
            min-width: 200px;
            margin: 1rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--sombra);
        }

        .feature i {
            font-size: 2rem;
            color: var(--color-primario);
            margin-bottom: 1rem;
        }

        footer {
            background-color: var(--color-primario);
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h1 class="welcome-title">Bienvenido a Tienda de Ropa Online</h1>
        
        <div class="welcome-text">
            <p>Descubre nuestra exclusiva colección de moda para todas las ocasiones. En nuestra tienda encontrarás las últimas tendencias en ropa y accesorios para hombre y mujer, seleccionados para ofrecerte calidad, estilo y comodidad.</p>
            
            <p>Ofrecemos una experiencia de compra única con envíos rápidos, devoluciones fáciles y atención al cliente personalizada. Regístrate ahora y obtén un 10% de descuento en tu primera compra.</p>
        </div>
        
        <a href="{{ url('inicio-sesion') }}" class="start-button">
            <i class="fas fa-sign-in-alt me-2"></i> Comenzar a Comprar
        </a>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-truck"></i>
                <h3>Envío Express</h3>
                <p>Recibe tus compras en 24-72 horas</p>
            </div>
            <div class="feature">
                <i class="fas fa-undo"></i>
                <h3>Devoluciones</h3>
                <p>30 días para devoluciones</p>
            </div>
            <div class="feature">
                <i class="fas fa-shield-alt"></i>
                <h3>Seguridad</h3>
                <p>Pagos 100% seguros</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>&copy; 2023 Tienda de Ropa Online. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
