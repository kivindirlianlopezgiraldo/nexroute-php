/**
 * NexRoute Multi-Modal · Interacciones del sitio público.
 *
 * Incluye el menú móvil, los acordeones, las animaciones de entrada y el
 * componente frontend de cotización que se comunica con la API en PHP.
 */

(() => {
    "use strict";

    const body = document.body;
    const header = document.getElementById("site-header");
    const navToggle = document.querySelector(".nav-toggle");
    const nav = document.getElementById("nav");

    /* ------------------------------------------------------------------
       Menú móvil
       ------------------------------------------------------------------ */

    const cerrarMenu = () => {
        body.classList.remove("nav-open");
        if (navToggle) {
            navToggle.setAttribute("aria-expanded", "false");
            navToggle.setAttribute("aria-label", "Abrir menú");
        }
    };

    if (navToggle && nav) {
        navToggle.addEventListener("click", () => {
            const abierto = body.classList.toggle("nav-open");
            navToggle.setAttribute("aria-expanded", abierto ? "true" : "false");
            navToggle.setAttribute("aria-label", abierto ? "Cerrar menú" : "Abrir menú");
        });

        nav.querySelectorAll("a").forEach((enlace) => {
            enlace.addEventListener("click", cerrarMenu);
        });

        document.addEventListener("keydown", (evento) => {
            if (evento.key === "Escape") {
                cerrarMenu();
            }
        });

        document.addEventListener("click", (evento) => {
            if (!body.classList.contains("nav-open")) {
                return;
            }
            if (!nav.contains(evento.target) && !navToggle.contains(evento.target)) {
                cerrarMenu();
            }
        });
    }

    /* ------------------------------------------------------------------
       Sombra del encabezado y botón para volver arriba
       ------------------------------------------------------------------ */

    const toTop = document.getElementById("to-top");

    const actualizarScroll = () => {
        if (header) {
            header.classList.toggle("is-scrolled", window.scrollY > 12);
        }
        if (toTop) {
            toTop.classList.toggle("is-visible", window.scrollY > 420);
        }
    };

    actualizarScroll();
    window.addEventListener("scroll", actualizarScroll, { passive: true });

    if (toTop) {
        toTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    /* ------------------------------------------------------------------
       Mensajes flash
       ------------------------------------------------------------------ */

    document.querySelectorAll(".flash__close").forEach((boton) => {
        boton.addEventListener("click", () => {
            const flash = boton.closest(".flash");
            if (flash) {
                flash.remove();
            }
        });
    });

    /* ------------------------------------------------------------------
       Acordeón de preguntas frecuentes
       ------------------------------------------------------------------ */

    document.querySelectorAll(".faq-question").forEach((boton) => {
        boton.addEventListener("click", () => {
            const item = boton.closest(".faq-item");
            const abierto = item?.classList.contains("is-open");
            const lista = item?.parentElement;

            lista?.querySelectorAll(".faq-item").forEach((otro) => {
                otro.classList.remove("is-open");
                otro.querySelector(".faq-question")?.setAttribute("aria-expanded", "false");
            });

            if (item && !abierto) {
                item.classList.add("is-open");
                boton.setAttribute("aria-expanded", "true");
            }
        });
    });

    /* ------------------------------------------------------------------
       Animaciones de entrada
       ------------------------------------------------------------------ */

    const elementosReveal = document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window && elementosReveal.length) {
        const observador = new IntersectionObserver(
            (entradas) => {
                entradas.forEach((entrada) => {
                    if (entrada.isIntersecting) {
                        entrada.target.classList.add("is-visible");
                        observador.unobserve(entrada.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
        );

        elementosReveal.forEach((elemento) => observador.observe(elemento));
    } else {
        elementosReveal.forEach((elemento) => elemento.classList.add("is-visible"));
    }

    /* ------------------------------------------------------------------
       Componente frontend: cotizador de envíos
       ------------------------------------------------------------------ */

    const quoteForm = document.getElementById("quote-form");

    if (quoteForm) {
        const resultado = document.getElementById("quote-result");
        const marcador = document.getElementById("quote-placeholder");
        const errorGeneral = document.getElementById("quote-error");
        const boton = quoteForm.querySelector('button[type="submit"]');
        const textoBoton = boton ? boton.innerHTML : "";

        const formatearMoneda = (valor) =>
            new Intl.NumberFormat("es-CO", {
                style: "currency",
                currency: "COP",
                maximumFractionDigits: 0,
            }).format(Number(valor) || 0);

        const mostrarError = (mensaje) => {
            if (!errorGeneral) {
                return;
            }
            errorGeneral.textContent = mensaje;
            errorGeneral.hidden = false;
        };

        const limpiarError = () => {
            if (errorGeneral) {
                errorGeneral.hidden = true;
                errorGeneral.textContent = "";
            }
        };

        const pintarResultado = (datos) => {
            if (!resultado || !marcador) {
                return;
            }

            const setTexto = (selector, valor) => {
                const nodo = resultado.querySelector(selector);
                if (nodo) {
                    nodo.textContent = valor;
                }
            };

            setTexto("[data-quote-origen]", datos.origen);
            setTexto("[data-quote-destino]", datos.destino);
            setTexto("[data-quote-precio]", formatearMoneda(datos.total));
            setTexto("[data-quote-dias]", datos.dias_texto);
            setTexto("[data-quote-peso]", `${datos.peso} kg`);
            setTexto("[data-quote-modalidad]", datos.nombre_modalidad);
            setTexto("[data-quote-distancia]", `${datos.distancia} km`);
            setTexto("[data-quote-flete]", formatearMoneda(datos.flete));
            setTexto("[data-quote-seguro]", formatearMoneda(datos.seguro));
            setTexto("[data-quote-manejo]", formatearMoneda(datos.manejo));

            marcador.hidden = true;
            resultado.classList.add("is-visible");
            resultado.setAttribute("aria-live", "polite");
            resultado.scrollIntoView({ behavior: "smooth", block: "nearest" });
        };

        quoteForm.addEventListener("submit", async (evento) => {
            evento.preventDefault();
            limpiarError();

            if (!quoteForm.reportValidity()) {
                return;
            }

            const datos = new FormData(quoteForm);

            if (boton) {
                boton.disabled = true;
                boton.innerHTML = "Calculando…";
            }

            try {
                const respuesta = await fetch(quoteForm.action, {
                    method: "POST",
                    body: datos,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });

                const json = await respuesta.json();

                if (!respuesta.ok || !json.ok) {
                    throw new Error(json.mensaje || "No fue posible calcular la cotización.");
                }

                pintarResultado(json.cotizacion);
            } catch (error) {
                mostrarError(error.message || "Ocurrió un error inesperado. Intenta de nuevo.");
            } finally {
                if (boton) {
                    boton.disabled = false;
                    boton.innerHTML = textoBoton;
                }
            }
        });

        quoteForm.addEventListener("input", limpiarError);
    }
})();
