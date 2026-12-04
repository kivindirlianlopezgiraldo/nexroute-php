<?php
/**
 * Pie del panel administrativo.
 */
?>
        </main>
    </div>
</div>

<script>
    (() => {
        const boton = document.getElementById("admin-menu-toggle");
        const cuerpo = document.body;

        if (!boton) {
            return;
        }

        boton.addEventListener("click", () => {
            const abierto = cuerpo.classList.toggle("admin-nav-open");
            boton.setAttribute("aria-expanded", abierto ? "true" : "false");
        });

        document.addEventListener("keydown", (evento) => {
            if (evento.key === "Escape") {
                cuerpo.classList.remove("admin-nav-open");
                boton.setAttribute("aria-expanded", "false");
            }
        });
    })();
</script>
</body>
</html>
