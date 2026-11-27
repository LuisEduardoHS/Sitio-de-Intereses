document.addEventListener("DOMContentLoaded", () => {
    const contenedor = document.getElementById("catalog-grid");
    const mensaje = document.getElementById("catalog-message");
    const buscador = document.getElementById("buscar-catalogo");
    const formulario = document.querySelector(".catalog-search");
    const selectores = {
        genero: document.getElementById("filtro-genero"),
        plataforma: document.getElementById("filtro-plataforma"),
        orden: document.getElementById("orden-catalogo")
    };
    const ordenPredeterminado = "-added";
    let controladorBusqueda = null;

    function crearTarjeta(juego) {
        const tarjeta = document.createElement("article");
        tarjeta.className = "catalog-card";

        const enlace = document.createElement("a");
        enlace.href = `juego.php?id=${encodeURIComponent(juego.id)}`;
        enlace.className = "catalog-card-link";

        const portada = document.createElement("div");
        portada.className = "catalog-cover";

         if (
            typeof juego.imagen === "string" &&
            juego.imagen.startsWith("https://")
        ) {
            const imagen = document.createElement("img");

            imagen.src = juego.imagen;
            imagen.alt = `Portada de ${juego.nombre}`;
            imagen.loading = "lazy";

            portada.appendChild(imagen);
        } else {
            const placeholder = document.createElement("span");
            placeholder.textContent = "Sin imagen";
            portada.appendChild(placeholder);
        }

        const informacion = document.createElement("div");
        informacion.className = "catalog-card-info";

        const titulo = document.createElement("h3");
        titulo.textContent = juego.nombre;

        const generos = document.createElement("p");
        generos.textContent = Array.isArray(juego.generos)
            ? juego.generos.join(" · ")
            : "";

        informacion.appendChild(titulo);
        informacion.appendChild(generos);

        enlace.appendChild(portada);
        enlace.appendChild(informacion);
        tarjeta.appendChild(enlace);

        return tarjeta;
    }

    async function cargarVideojuegos(parametros) {

        mensaje.hidden = false;
        mensaje.textContent = "Cargando videojuegos...";
        contenedor.replaceChildren();

        if (controladorBusqueda !== null) {
            controladorBusqueda.abort();
        }

        controladorBusqueda = new AbortController();

        try {
            const url = `api/videojuegos.php?${parametros.toString()}`;

            const respuesta = await fetch(url, {
                signal: controladorBusqueda.signal
            });

            if (!respuesta.ok) {
                throw new Error("No se pudo cargar el catálogo.");
            }

            const datos = await respuesta.json();

            if (!Array.isArray(datos.resultados)) {
                throw new Error("Respuesta inesperada del servidor.");
            }

            if (datos.resultados.length === 0) {
                mensaje.textContent = "No se encontraron videojuegos.";
                return;
            }

            const fragmento = document.createDocumentFragment();

            datos.resultados.forEach((juego) => {
                fragmento.appendChild(crearTarjeta(juego));
            });

            contenedor.appendChild(fragmento);

            mensaje.hidden = true;

        } catch (error) {
            if (error.name === "AbortError") {
                return;
            }

            console.error("Error al cargar videojuegos:", error);

            mensaje.textContent =
                "No fue posible cargar los videojuegos. Intenta nuevamente.";
        }
    }

    function actualizarCatalogo() {
        const valores = {
            buscar: buscador.value.trim(),
            genero: selectores.genero.value,
            plataforma: selectores.plataforma.value,
            orden: selectores.orden.value
        };
        const url = new URL(window.location.href);
        const parametros = new URLSearchParams();

        for (const [nombre, valor] of Object.entries(valores)) {
            if (valor !== "") {
                parametros.set(nombre, valor);
            }

            if (valor === "" || (nombre === "orden" && valor === ordenPredeterminado)) {
                url.searchParams.delete(nombre);
            } else {
                url.searchParams.set(nombre, valor);
            }
        }

        if (url.href !== window.location.href) {
            window.history.replaceState({}, "", url);
        }

        cargarVideojuegos(parametros);
    }

    formulario.addEventListener("submit", (evento) => {
        evento.preventDefault();
        actualizarCatalogo();
    });

    const parametrosIniciales = new URLSearchParams(window.location.search);
    for (const [nombre, selector] of Object.entries(selectores)) {
        const valorPredeterminado = nombre === "orden" ? ordenPredeterminado : "";
        selector.value = parametrosIniciales.get(nombre) ?? valorPredeterminado;

        if (selector.selectedIndex === -1) {
            selector.value = valorPredeterminado;
        }

        selector.addEventListener("change", actualizarCatalogo);
    }

    actualizarCatalogo();
});
