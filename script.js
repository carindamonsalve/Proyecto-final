// ===========================================
// CARRUSEL PARA INDEX.HTML
// ===========================================
function initCarousel() {
  const slides = document.querySelectorAll('.carousel-slide');
  let current = 0;

  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    if (slides[index]) {
      slides[index].classList.add('active');
    }
  }

  // Inicializar carrusel solo si existen slides
  if (slides.length > 0) {
    console.log("✅ Carrusel inicializado con", slides.length, "slides");
    showSlide(current);
    
    // Mover automático cada 3 segundos
    setInterval(() => {
      current = (current + 1) % slides.length;
      showSlide(current);
    }, 3000);
  }
}

// ===========================================
// LOGIN PARA ADMIN.HTML
// ===========================================
function initLogin() {
  console.log("✅ Inicializando sistema de login...");

  // Elementos del login
  const loginForm = document.getElementById("loginForm");
  const loginSection = document.getElementById("loginSection");
  const panelSection = document.getElementById("panelSection");
  const errorMessage = document.getElementById("errorMessage");

  // Verificar que todos los elementos existan
  if (!loginForm || !loginSection || !panelSection) {
    console.log("❌ Elementos de login no encontrados en esta página");
    return;
  }

  console.log("✅ Elementos de login encontrados correctamente");

  // Verificar si ya hay una sesión activa
  if (localStorage.getItem("adminLoggedIn") === "true") {
    showPanel();
  }

  // Manejar el submit del formulario
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();
    console.log("🔄 Procesando login...");

    const usuario = document.getElementById("usuario").value.trim();
    const clave = document.getElementById("clave").value.trim();

    console.log("Usuario ingresado:", usuario);

    // Credenciales de prueba
    if (usuario === "admin" && clave === "1234") {
      console.log("✅ Login exitoso");
      localStorage.setItem("adminLoggedIn", "true");
      hideError();
      showPanel();
    } else {
      console.log("❌ Login fallido");
      showError();
    }
  });

  function showPanel() {
    loginSection.style.display = "none";
    panelSection.classList.remove("hidden");
    panelSection.style.display = "block";
    console.log("✅ Panel de administración mostrado");
  }

  function showError() {
    if (errorMessage) {
      errorMessage.style.display = "block";
    }
    // Limpiar el formulario
    document.getElementById("usuario").value = "";
    document.getElementById("clave").value = "";
  }

  function hideError() {
    if (errorMessage) {
      errorMessage.style.display = "none";
    }
  }

  // Función global para logout
  window.logout = function() {
    localStorage.removeItem("adminLoggedIn");
    panelSection.classList.add("hidden");
    panelSection.style.display = "none";
    loginSection.style.display = "block";
    // Limpiar formulario
    document.getElementById("usuario").value = "";
    document.getElementById("clave").value = "";
    hideError();
    console.log("✅ Sesión cerrada");
  }
}

// ===========================================
// INICIALIZACIÓN PRINCIPAL
// ===========================================
document.addEventListener("DOMContentLoaded", function () {
  console.log("✅ Script.js cargado correctamente");
  
  // Inicializar carrusel (para index.html)
  initCarousel();
  
  // Inicializar login (para admin.html)
  initLogin();
  
  // Inicializar funciones generales
  initGeneralFunctions();
});

// ===========================================
// FUNCIONES GENERALES PARA EL SITIO
// ===========================================
function initGeneralFunctions() {
  // Smooth scroll para los enlaces del menú
  const navLinks = document.querySelectorAll('nav a[href^="#"]');
  
  navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetId = this.getAttribute('href');
      const targetSection = document.querySelector(targetId);
      
      if (targetSection) {
        targetSection.scrollIntoView({
          behavior: 'smooth'
        });
      }
    });
  });

  // Efecto de header al hacer scroll
  window.addEventListener('scroll', function() {
    const header = document.querySelector('header');
    if (header) {
      if (window.scrollY > 100) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    }
  });
}