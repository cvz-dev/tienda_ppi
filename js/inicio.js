// Animaciones de la página de inicio: aparición al hacer scroll y parallax.

// Si el usuario pidió menos movimiento en su sistema, no se anima nada
const menosMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

// La clase "animar" activa en el CSS el estado oculto de .revelar.
// Así, si este script no corre, el contenido se ve normal.
if (!menosMovimiento) {
    document.documentElement.classList.add("animar");
}

// 1. Aparecer: cuando un elemento .revelar entra a la pantalla se le agrega .visible
const revelar = document.querySelectorAll(".revelar");

const observador = new IntersectionObserver(function (entradas) {
    entradas.forEach(function (entrada) {
        if (entrada.isIntersecting) {
            entrada.target.classList.add("visible");
            observador.unobserve(entrada.target);   // solo aparece una vez
        }
    });
}, { threshold: 0.15 });

revelar.forEach(function (elemento) {
    observador.observe(elemento);
});

// 2. Parallax: cada elemento con data-parallax se mueve a otra velocidad que la página.
//    Positivo = se queda atrás (va más lento); negativo = se adelanta.
const capas = document.querySelectorAll("[data-parallax]");
let pendiente = false;

function moverCapas() {
    capas.forEach(function (capa) {
        const velocidad = parseFloat(capa.dataset.parallax);
        const caja = capa.parentElement.getBoundingClientRect();
        // Distancia entre el centro de la sección y el centro de la pantalla
        const distancia = caja.top + caja.height / 2 - window.innerHeight / 2;
        capa.style.transform = "translateY(" + (-distancia * velocidad) + "px)";

        // La intro además se desvanece mientras se baja
        if (capa.hasAttribute("data-desvanecer")) {
            const opacidad = 1 - window.scrollY / (window.innerHeight * 0.7);
            capa.style.opacity = Math.max(opacidad, 0);
        }
    });
    pendiente = false;
}

if (!menosMovimiento) {
    // requestAnimationFrame evita recalcular más de una vez por cuadro
    window.addEventListener("scroll", function () {
        if (!pendiente) {
            pendiente = true;
            window.requestAnimationFrame(moverCapas);
        }
    });
    window.addEventListener("resize", moverCapas);
    moverCapas();
}
