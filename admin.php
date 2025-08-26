<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Administración - Glamour</title>
  <link rel="stylesheet" href="diseño.css" />
  <link rel="icon" href="favicon.ico" />
  <style>
    .hidden { display: none; }
    .centered-container {
      max-width: 400px;
      margin: 100px auto;
      background: white;
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .centered-container h2 {
      text-align: center;
      color: #4a7c3a;
      margin-bottom: 2rem;
    }
    .form-group {
      margin-bottom: 1.5rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #4a7c3a;
      font-weight: 600;
    }
    .form-group input {
      width: 100%;
      padding: 12px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.3s ease;
      box-sizing: border-box;
    }
    .form-group input:focus {
      outline: none;
      border-color: #4a7c3a;
    }
    .cta-button {
      width: 100%;
      background: linear-gradient(135deg, #a3c585, #5d9b4a);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-sizing: border-box;
    }
    .cta-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(163, 197, 133, 0.4);
    }
    .panel-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 2rem;
      padding: 3rem 10%;
      margin-top: 2rem;
    }
    .panel-grid a {
      text-decoration: none;
      background-color: #f5f1e8;
      border-radius: 10px;
      padding: 2rem 1rem;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
      color: #4a7c3a;
      font-weight: 600;
      font-size: 18px;
    }
    .panel-grid a:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .error-message {
      background-color: #ffe6e6;
      color: #d63031;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 1rem;
      text-align: center;
      display: none;
    }
  </style>
</head>
<body>

  <header>
    <h1 style="text-align:center; color:#4a7c3a; margin-top: 30px;">Acceso Administrativo</h1>
  </header>

  <!-- LOGIN -->
  <div class="centered-container" id="loginSection">
    <h2>Iniciar Sesión</h2>
    <div id="errorMessage" class="error-message">
      Usuario o contraseña incorrectos
    </div>
    <form id="loginForm">
      <div class="form-group">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" required />
      </div>
      <div class="form-group">
        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required />
      </div>
      <button type="submit" class="cta-button">Entrar</button>
    </form>
  </div>

  <!-- PANEL -->
  <section id="panelSection" class="hidden">
    <h2 style="text-align:center; color:#4a7c3a; margin-bottom: 2rem;">Panel de Administración</h2>
    <div class="panel-grid">
      <a href="reservaciones/index.php">📝 Reservaciones</a>
      <a href="empleados/index.php">👥 Empleados</a>
      <a href="inventario/index.php">📦 Inventario</a>
      <a href="facturacion/index.php">💵 Facturación</a>
      <a href="#" onclick="logout()" style="background-color: #ffebee; color: #d63031;">🚪 Cerrar Sesión</a>
    </div>
  </section>

  <script src="script.js"></script>
</body>
</html>