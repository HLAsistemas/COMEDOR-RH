<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pantalla de comedor | COMEDOR-RH</title>
    <style>
        :root { font-family: Inter, "Segoe UI", sans-serif; color: #18312c; background: #f3f7f5; }
        * { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body { display: grid; grid-template-rows: auto 1fr; background: #f3f7f5; transition: background .25s ease; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 1rem 2rem; background: #165b49; color: white; }
        header img { display: block; height: 90px; width: auto; }
        #reloj { font-size: clamp(1.4rem, 3vw, 2.6rem); font-weight: 700; text-align: right; }
        #fecha { font-size: clamp(1rem, 1.6vw, 1.4rem); opacity: .9; text-align: right; }
        main { display: grid; place-items: center; padding: 2rem; text-align: center; }
        .estado { display: grid; justify-items: center; gap: 1.25rem; }
        .estado[hidden] { display: none; }
        h1 { margin: 0; font-size: clamp(2.5rem, 7vw, 6rem); line-height: 1.05; }
        p { margin: 0; font-size: clamp(1.3rem, 3vw, 2.6rem); }
        .icono { display: grid; place-items: center; width: clamp(110px, 14vw, 190px); aspect-ratio: 1; border-radius: 50%; color: white; }
        .icono svg { width: 62%; height: 62%; }
        #foto { width: clamp(180px, 22vw, 320px); aspect-ratio: 4 / 5; object-fit: cover; border-radius: 16px; border: 6px solid white; box-shadow: 0 16px 40px #0003; background: #dce8e2; }
        #foto[hidden] { display: none; }
        .detalle { color: #436157; font-size: clamp(1.1rem, 2.2vw, 2rem); }
        body.exito { background: #e3f4ea; }
        body.exito .icono { background: #1f8a55; }
        body.exito h1 { color: #175a37; }
        body.error { background: #fde8e5; }
        body.error .icono { background: #c0392b; }
        body.error h1 { color: #9c3028; }
        .controles { position: fixed; right: 1rem; bottom: 1rem; display: flex; gap: .5rem; }
        .controles[hidden] { display: none; }
        .controles button, #monitores button, .config-acciones button { border: 0; border-radius: 8px; padding: .6rem .9rem; background: #165b49; color: white; font: inherit; font-weight: 700; cursor: pointer; }
        .controles button { opacity: .85; }
        button.secundario { background: #e5efea !important; color: #174b3e !important; }
        #config-monitor { width: min(92vw, 520px); border: 0; border-radius: 14px; padding: 1.5rem; box-shadow: 0 18px 60px #0005; }
        #config-monitor::backdrop { background: #10231db3; }
        #config-monitor h2 { margin: 0 0 .5rem; }
        #config-monitor p { font-size: 1rem; margin: 0 0 1rem; color: #436157; }
        #monitores { display: grid; gap: .5rem; margin-bottom: 1rem; }
        #monitores button { display: flex; justify-content: space-between; gap: 1rem; text-align: left; background: #f0f6f2; color: #18312c; border: 2px solid #dce8e2; }
        #monitores button.guardado { border-color: #165b49; }
        #monitores small { color: #60736b; font-weight: 400; }
        .config-acciones { display: flex; justify-content: flex-end; }
        #aviso-pantalla-completa { position: fixed; left: 0; right: 0; top: 0; padding: 1rem; background: #10231de6; color: white; font: inherit; font-size: clamp(1.1rem, 2.4vw, 1.8rem); font-weight: 700; border: 0; cursor: pointer; }
        #aviso-pantalla-completa[hidden] { display: none; }
        #aviso-compatibilidad { color: #9c3028; }
    </style>
</head>
<body>
    <header>
        <img src="{{ asset('images/logo-comedor.png') }}" alt="Comedor Hilaturas Los Ángeles">
        <div>
            <div id="reloj"></div>
            <div id="fecha"></div>
        </div>
    </header>
    <main>
        <section id="estado-espera" class="estado">
            <h1>¡Bienvenido!</h1>
            <p>Presenta tu gafete para registrar tu comida.</p>
            <p id="aviso-compatibilidad" hidden>Este navegador no permite conectar la pantalla con el registro.</p>
        </section>
        <section id="estado-resultado" class="estado" hidden aria-live="assertive">
            <img id="foto" alt="">
            <div class="icono" id="icono"></div>
            <h1 id="titulo"></h1>
            <p id="mensaje"></p>
            <div class="detalle" id="detalle"></div>
        </section>
    </main>
    <div class="controles" id="controles">
        <button id="configurar-monitor" type="button">Elegir monitor</button>
        <button id="pantalla-completa" type="button">Pantalla completa</button>
    </div>
    <button id="aviso-pantalla-completa" type="button" hidden>Haz clic aquí para mostrar en pantalla completa</button>
    <dialog id="config-monitor" aria-labelledby="config-monitor-titulo">
        <h2 id="config-monitor-titulo">¿En qué monitor se muestra?</h2>
        <p id="config-monitor-ayuda">Elige el monitor que da al frente del mostrador. La pantalla se moverá ahí en pantalla completa y se recordará en este equipo.</p>
        <div id="monitores"></div>
        <div class="config-acciones">
            <button type="button" class="secundario" id="cerrar-config-monitor">Cancelar</button>
        </div>
    </dialog>
    <script>
    (() => {
        const DURACION_MS = 4000;
        const espera = document.getElementById('estado-espera');
        const resultado = document.getElementById('estado-resultado');
        const foto = document.getElementById('foto');
        const icono = document.getElementById('icono');
        const titulo = document.getElementById('titulo');
        const mensaje = document.getElementById('mensaje');
        const detalle = document.getElementById('detalle');
        const reloj = document.getElementById('reloj');
        const fecha = document.getElementById('fecha');
        const botonPantallaCompleta = document.getElementById('pantalla-completa');
        const iconoExito = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
        const iconoError = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M7 7l10 10M17 7L7 17"/></svg>';
        let temporizador;

        const actualizarReloj = () => {
            const ahora = new Date();
            reloj.textContent = ahora.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
            fecha.textContent = ahora.toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        };

        const mostrarEspera = () => {
            document.body.classList.remove('exito', 'error');
            resultado.hidden = true;
            espera.hidden = false;
        };

        const mostrarResultado = (datos) => {
            clearTimeout(temporizador);
            const exito = datos.tipo === 'exito';
            document.body.classList.toggle('exito', exito);
            document.body.classList.toggle('error', !exito);
            icono.innerHTML = exito ? iconoExito : iconoError;
            titulo.textContent = exito ? '¡Comida registrada!' : 'No se pudo registrar';
            mensaje.textContent = exito ? '¡Buen provecho!' : (datos.mensaje || 'Acude con el encargado del comedor.');

            const empleado = datos.empleado;
            detalle.textContent = empleado
                ? [empleado.nombre, empleado.empresa_nombre, empleado.clave].filter(Boolean).join(' — ')
                : '';

            foto.hidden = true;
            icono.hidden = false;
            if (empleado?.foto_url) {
                foto.alt = `Foto de ${empleado.nombre}`;
                foto.onload = () => {
                    foto.hidden = false;
                    icono.hidden = true;
                };
                foto.onerror = () => {
                    foto.hidden = true;
                    icono.hidden = false;
                };
                foto.src = empleado.foto_url;
            }

            espera.hidden = true;
            resultado.hidden = false;
            temporizador = setTimeout(mostrarEspera, DURACION_MS);
        };

        // --- Monitor y pantalla completa ---------------------------------------------
        const CLAVE_MONITOR = 'comedor-rh-pantalla-monitor';
        const controles = document.getElementById('controles');
        const avisoPantallaCompleta = document.getElementById('aviso-pantalla-completa');
        const dialogoMonitor = document.getElementById('config-monitor');
        const listaMonitores = document.getElementById('monitores');
        const ayudaMonitor = document.getElementById('config-monitor-ayuda');
        const soportaMonitores = 'getScreenDetails' in window;

        const leerMonitorGuardado = () => {
            try {
                return JSON.parse(localStorage.getItem(CLAVE_MONITOR) || 'null');
            } catch {
                return null;
            }
        };

        const guardarMonitor = (monitor) => {
            const datos = {
                label: monitor.label || '',
                left: monitor.left,
                top: monitor.top,
                width: monitor.width,
                height: monitor.height,
            };
            try {
                localStorage.setItem(CLAVE_MONITOR, JSON.stringify(datos));
            } catch {
                // Sin almacenamiento disponible: se usa solo en esta sesión.
            }
        };

        const buscarMonitor = (monitores, guardado) => {
            if (!guardado) return null;
            return monitores.find((m) => m.left === guardado.left && m.top === guardado.top
                    && m.width === guardado.width && m.height === guardado.height)
                || monitores.find((m) => guardado.label && m.label === guardado.label)
                || null;
        };

        const permisoMonitores = async () => {
            try {
                const estado = await navigator.permissions.query({ name: 'window-management' });
                return estado.state;
            } catch {
                return 'prompt';
            }
        };

        const entrarPantallaCompleta = async (monitor) => {
            if (document.fullscreenElement) return true;
            try {
                await document.documentElement.requestFullscreen(monitor ? { screen: monitor } : undefined);
                return true;
            } catch {
                return false;
            }
        };

        const monitorDestino = async () => {
            if (!soportaMonitores || (await permisoMonitores()) !== 'granted') return null;
            try {
                const detalles = await window.getScreenDetails();
                return buscarMonitor(detalles.screens, leerMonitorGuardado());
            } catch {
                return null;
            }
        };

        const nombreMonitor = (monitor, indice) => {
            const nombre = monitor.label || `Monitor ${indice + 1}`;
            return monitor.isPrimary ? `${nombre} (principal)` : nombre;
        };

        const abrirConfiguracion = async () => {
            listaMonitores.replaceChildren();
            if (!soportaMonitores) {
                ayudaMonitor.textContent = 'Este navegador no permite elegir el monitor. Usa Chrome o Edge actualizados, o arrastra esta ventana al monitor y pulsa "Pantalla completa".';
                dialogoMonitor.showModal();
                return;
            }

            let detalles;
            try {
                detalles = await window.getScreenDetails();
            } catch {
                ayudaMonitor.textContent = 'El navegador bloqueó el permiso para ver los monitores. Permite "Administración de ventanas" para este sitio (icono a la izquierda de la dirección) y vuelve a intentarlo.';
                dialogoMonitor.showModal();
                return;
            }

            const guardado = buscarMonitor(detalles.screens, leerMonitorGuardado());
            detalles.screens.forEach((monitor, indice) => {
                const boton = document.createElement('button');
                const nombre = document.createElement('span');
                const medida = document.createElement('small');
                boton.type = 'button';
                nombre.textContent = nombreMonitor(monitor, indice);
                medida.textContent = `${monitor.width} × ${monitor.height}`;
                boton.append(nombre, medida);
                boton.classList.toggle('guardado', monitor === guardado);
                boton.addEventListener('click', async () => {
                    guardarMonitor(monitor);
                    dialogoMonitor.close();
                    if (document.fullscreenElement) await document.exitFullscreen().catch(() => {});
                    await entrarPantallaCompleta(monitor);
                });
                listaMonitores.append(boton);
            });
            dialogoMonitor.showModal();
        };

        const pantallaCompletaEnMonitorGuardado = async () => {
            const ok = await entrarPantallaCompleta(await monitorDestino());
            avisoPantallaCompleta.hidden = ok;
            return ok;
        };

        document.getElementById('configurar-monitor').addEventListener('click', abrirConfiguracion);
        document.getElementById('cerrar-config-monitor').addEventListener('click', () => dialogoMonitor.close());
        botonPantallaCompleta.addEventListener('click', pantallaCompletaEnMonitorGuardado);
        avisoPantallaCompleta.addEventListener('click', pantallaCompletaEnMonitorGuardado);
        document.addEventListener('fullscreenchange', () => {
            const completa = Boolean(document.fullscreenElement);
            controles.hidden = completa;
            if (completa) avisoPantallaCompleta.hidden = true;
        });

        // Al abrir: si ya hay un monitor elegido, intenta ir a pantalla completa en él.
        // Los navegadores solo lo permiten sin clic si el sitio tiene activada la
        // "pantalla completa automática"; si no, se muestra el aviso para un clic.
        if (leerMonitorGuardado()) {
            pantallaCompletaEnMonitorGuardado();
        }

        actualizarReloj();
        setInterval(actualizarReloj, 15000);

        if (!('BroadcastChannel' in window)) {
            document.getElementById('aviso-compatibilidad').hidden = false;
            return;
        }

        const canal = new BroadcastChannel('comedor-rh-pantalla-cliente');
        canal.addEventListener('message', (evento) => {
            if (evento.data && typeof evento.data === 'object') mostrarResultado(evento.data);
        });
    })();
    </script>
</body>
</html>
