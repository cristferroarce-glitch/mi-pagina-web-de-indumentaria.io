// ==========================================
// CONFIGURACIÓN Y MÓDULOS DE LA APLICACIÓN
// ==========================================

document.addEventListener("DOMContentLoaded", () => {
    initMenu();
    initScrollAnimation();
    initCartButtons();
    initLoginValidation();
    initImagePreview();
});

// ==========================================
// 1. MENÚ RESPONSIVE
// ==========================================
const initMenu = () => {
    const menuBtn = document.querySelector(".menu-btn");
    const nav = document.querySelector("nav");

    if (!menuBtn || !nav) return;

    menuBtn.addEventListener("click", () => {
        nav.classList.toggle("active");
        // Accesibilidad (Opcional pero recomendado)
        const isExpanded = menuBtn.getAttribute("aria-expanded") === "true";
        menuBtn.setAttribute("aria-expanded", !isExpanded);
    });
};

// ==========================================
// 2. ANIMACIÓN AL HACER SCROLL (Optimizado con IntersectionObserver)
// ==========================================
const initScrollAnimation = () => {
    const elementos = document.querySelectorAll(".producto, .categoria, .card");
    
    if (elementos.length === 0) return;

    // Usar IntersectionObserver en lugar de 'window.addEventListener("scroll")' 
    // evita problemas graves de rendimiento y lag en la página.
    const observerOptions = {
        root: null, // usa el viewport del navegador
        rootMargin: "0px 0px -100px 0px", // se activa 100px antes de entrar por completo
        threshold: 0.1 // se activa cuando el 10% del elemento es visible
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("mostrar");
                observer.unobserve(entry.target); // Deja de observar una vez animado
            }
        });
    }, observerOptions);

    elementos.forEach(elemento => observer.observe(elemento));
};

// ==========================================
// 3. AGREGAR AL CARRITO (Delegación de eventos)
// ==========================================
const initCartButtons = () => {
    // En lugar de hacer un bucle por cada botón, escuchamos el contenedor principal (body).
    // Esto funciona incluso si agregas productos dinámicamente con JS más adelante.
    document.body.addEventListener("click", (e) => {
        if (e.target.matches(".producto button")) {
            mostrarNotificacion("Producto agregado al carrito 🛒");
        }
    });
};

// ==========================================
// 4. VALIDACIÓN DE LOGIN (Segura y Limpia)
// ==========================================
const initLoginValidation = () => {
    const formularioLogin = document.querySelector(".login-container form");

    if (!formularioLogin) return;

    formularioLogin.addEventListener("submit", (e) => {
        // Obtenemos los inputs de manera segura dentro del formulario actual
        const usuarioInput = formularioLogin.querySelector("input[name='usuario']");
        const passwordInput = formularioLogin.querySelector("input[name='password']");

        // .trim() evita que el usuario ponga solo espacios en blanco
        if (!usuarioInput?.value.trim() || !passwordInput?.value.trim()) {
            e.preventDefault();
            mostrarNotificacion("⚠️ Por favor, complete todos los campos", "error");
        }
    });
};

// ==========================================
// 5. PREVIEW DE IMAGEN REAL (No solo el nombre)
// ==========================================
const initImagePreview = () => {
    const inputImagen = document.querySelector("input[type='file']");
    // Asume que tienes un elemento <img> en tu HTML para mostrar la preview
    const previewContainer = document.querySelector(".img-preview-placeholder"); 

    if (!inputImagen) return;

    inputImagen.addEventListener("change", function () {
        const archivo = this.files[0];

        if (archivo) {
            // Validar que realmente sea una imagen
            if (!archivo.type.startsWith("image/")) {
                mostrarNotificacion("Por favor, selecciona un archivo de imagen válido", "error");
                this.value = ""; // Resetea el input
                return;
            }

            // Crear una URL temporal para mostrar la imagen en tiempo real en la web
            if (previewContainer) {
                previewContainer.src = URL.createObjectURL(archivo);
            } else {
                mostrarNotificacion(`Imagen seleccionada: ${archivo.name}`);
            }
        }
    });
};

// ==========================================
// 6. HELPER: SISTEMA DE NOTIFICACIONES TOAST
// ==========================================
// Reemplaza los molestos 'alert()' nativos por notificaciones elegantes estilo Toast.
const mostrarNotificacion = (mensaje, tipo = "success") => {
    let toastContainer = document.querySelector(".toast-container");
    
    if (!toastContainer) {
        toastContainer = document.createElement("div");
        toastContainer.className = "toast-container";
        document.body.appendChild(toastContainer);
    }

    const toast = document.createElement("div");
    toast.className = `toast ${tipo}`;
    toast.innerText = mensaje;

    toastContainer.appendChild(toast);

    // Animación de salida y remoción
    setTimeout(() => {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 300);
    }, 3000);
};