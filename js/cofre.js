// ================== Partículas ==================
const canvas = document.getElementById('particulas');
const ctx = canvas.getContext('2d');
let particulas = [];

function ajustarCanvas() {
    const dpr = window.devicePixelRatio || 1;
    canvas.width = innerWidth * dpr;
    canvas.height = innerHeight * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
}
ajustarCanvas();
addEventListener('resize', ajustarCanvas);

const COLORES_GEMA = ['#3fd0ff', '#4dff7a', '#ff4d6d', '#c46bff', '#ffe14d'];
const COLORES_CONFETI = ['#ff4d6d', '#ffd84a', '#4dff7a', '#3fd0ff', '#c46bff', '#ffffff', '#ff9a3c'];

function azar(min, max) {
    return min + Math.random() * (max - min);
}

function elegir(lista) {
    return lista[Math.floor(Math.random() * lista.length)];
}

function crearParticula(x, y, tipo, angulo, fuerza) {
    const u = Math.min(innerWidth, innerHeight) / 100; // 1vmin
    return {
        x: x, y: y,
        vx: Math.cos(angulo) * fuerza * u,
        vy: Math.sin(angulo) * fuerza * u,
        tipo: tipo,
        tam: tipo === 'chispa' ? azar(.6, 1.4) * u : azar(1.6, 3) * u,
        color: tipo === 'gema' ? elegir(COLORES_GEMA) : elegir(COLORES_CONFETI),
        rot: azar(0, Math.PI * 2),
        vrot: azar(-.3, .3),
        vida: 0,
        maxVida: tipo === 'chispa' ? azar(25, 45) : azar(120, 200),
        gravedad: tipo === 'chispa' ? .02 * u : (tipo === 'confeti' ? .05 * u : .09 * u),
        u: u
    };
}

// Chorro hacia arriba desde un punto
function explosion(x, y, cantidad, apertura, fuerzaMin, fuerzaMax) {
    for (let i = 0; i < cantidad; i++) {
        const r = Math.random();
        const tipo = r < .35 ? 'moneda' : r < .6 ? 'gema' : r < .9 ? 'confeti' : 'chispa';
        const angulo = -Math.PI / 2 + azar(-apertura, apertura);
        particulas.push(crearParticula(x, y, tipo, angulo, azar(fuerzaMin, fuerzaMax)));
    }
}

// Cañones de confeti desde las esquinas de abajo
function canones() {
    for (let i = 0; i < 70; i++) {
        particulas.push(crearParticula(0, innerHeight, 'confeti', azar(-1.35, -.75), azar(2.2, 3.6)));
        particulas.push(crearParticula(innerWidth, innerHeight, 'confeti', azar(-2.4, -1.8), azar(2.2, 3.6)));
    }
}

// Chispitas alrededor de un punto
function chispas(x, y, radio, cantidad) {
    for (let i = 0; i < cantidad; i++) {
        const a = azar(0, Math.PI * 2);
        const p = crearParticula(x + Math.cos(a) * radio, y + Math.sin(a) * radio, 'chispa', a, azar(.2, .6));
        particulas.push(p);
    }
}

function dibujarParticula(p) {
    const alfa = Math.min(1, (p.maxVida - p.vida) / 30);
    ctx.save();
    ctx.globalAlpha = alfa;
    ctx.translate(p.x, p.y);

    if (p.tipo === 'moneda') {
        // moneda girando: se estrecha en horizontal
        const ancho = Math.abs(Math.cos(p.rot)) * p.tam + 1;
        ctx.fillStyle = '#b86b00';
        ctx.beginPath();
        ctx.ellipse(0, 0, ancho, p.tam, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#ffd84a';
        ctx.beginPath();
        ctx.ellipse(0, 0, ancho * .75, p.tam * .75, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#fff6c2';
        ctx.fillRect(-ancho * .3, -p.tam * .5, Math.max(1, ancho * .25), p.tam * .5);
    } else if (p.tipo === 'gema') {
        ctx.rotate(p.rot * .3);
        ctx.fillStyle = p.color;
        ctx.beginPath();
        ctx.moveTo(0, -p.tam * 1.2);
        ctx.lineTo(p.tam * .8, 0);
        ctx.lineTo(0, p.tam * 1.2);
        ctx.lineTo(-p.tam * .8, 0);
        ctx.closePath();
        ctx.fill();
        ctx.fillStyle = 'rgba(255,255,255,.75)';
        ctx.fillRect(-p.tam * .3, -p.tam * .6, p.tam * .3, p.tam * .4);
    } else if (p.tipo === 'confeti') {
        ctx.rotate(p.rot);
        ctx.scale(1, Math.cos(p.rot * 2));
        ctx.fillStyle = p.color;
        ctx.fillRect(-p.tam * .5, -p.tam * .25, p.tam, p.tam * .5);
    } else {
        // chispa en forma de cruz pixel
        ctx.fillStyle = Math.random() < .5 ? '#ffffff' : '#fff1a8';
        const t = p.tam;
        ctx.fillRect(-t / 2, -t * 1.5, t, t * 3);
        ctx.fillRect(-t * 1.5, -t / 2, t * 3, t);
    }
    ctx.restore();
}

// ================== Cámara ==================
const escena = document.getElementById('escena');
let zoom = 1;
let zoomObjetivo = 1;
let temblor = 0;

function aplicarCamara() {
    zoom += (zoomObjetivo - zoom) * .06;
    temblor *= .93;
    const tx = azar(-temblor, temblor);
    const ty = azar(-temblor, temblor);
    escena.style.transform = `translate(${tx}px, ${ty}px) scale(${zoom})`;
    canvas.style.transform = `translate(${tx * .5}px, ${ty * .5}px)`;
}

// ================== Bucle ==================
function bucle() {
    ctx.clearRect(0, 0, innerWidth, innerHeight);

    for (const p of particulas) {
        p.vy += p.gravedad;
        if (p.tipo === 'confeti') {
            p.vx *= .985;
            p.vy *= .985;
        }
        p.x += p.vx;
        p.y += p.vy;
        p.rot += p.vrot;
        p.vida++;
        dibujarParticula(p);
    }
    particulas = particulas.filter(p => p.vida < p.maxVida && p.y < innerHeight + 50);

    aplicarCamara();
    requestAnimationFrame(bucle);
}
requestAnimationFrame(bucle);

// ================== Secuencia ==================
const boton = document.getElementById('boton');
const esperar = ms => new Promise(r => setTimeout(r, ms));

function bocaDelCofre() {
    const r = document.getElementById('cofre').getBoundingClientRect();
    return { x: r.left + r.width / 2, y: r.top + r.height * .45 };
}

function flash() {
    const f = document.getElementById('flash');
    f.classList.remove('activo');
    void f.offsetWidth; // reinicia la animación
    f.classList.add('activo');
}

async function pedirNombre(codigo) {
    try {
        const datos = new FormData();
        datos.append('c', codigo);
        const resp = await fetch('desvelar.php', { method: 'POST', body: datos });
        return await resp.json();
    } catch (e) {
        return { ok: false };
    }
}

async function desvelar() {
    boton.disabled = true;
    const cofre = document.getElementById('cofre');
    const premio = document.getElementById('premio');
    const rayos = document.getElementById('rayos');

    // Pedimos el nombre ya (en paralelo con la animación)
    const promesa = pedirNombre(boton.dataset.codigo);

    // 1) Se acerca la cámara y el cofre tiembla cada vez más
    document.getElementById('saludo').style.opacity = 0;
    cofre.classList.add('cargando');
    zoomObjetivo = 1.4;
    for (let i = 0; i < 16; i++) {
        const b = bocaDelCofre();
        chispas(b.x, b.y, azar(60, 140), 4);
        temblor = i * .5;
        await esperar(100);
    }

    const datos = await promesa;
    if (!datos.ok) {
        cofre.classList.remove('cargando');
        zoomObjetivo = 1;
        escena.innerHTML = '<p class="aviso">Este cofre ya está vacío 💀</p>';
        return;
    }

    // Precargamos la foto
    const foto = document.getElementById('foto');
    const marco = foto.parentElement;
    marco.dataset.inicial = datos.nombre.charAt(0).toUpperCase();
    foto.onerror = () => {
        foto.style.display = 'none';
        marco.classList.add('sin-foto');
    };
    foto.src = datos.foto;
    document.getElementById('nombre').textContent = datos.nombre;

    // 2) ¡Se abre! Explosión, rayos, la cámara retrocede de golpe
    cofre.classList.remove('cargando');
    cofre.classList.add('abierto');
    rayos.classList.add('activos');
    flash();
    temblor = 22;
    zoomObjetivo = 1.1;

    let b = bocaDelCofre();
    explosion(b.x, b.y, 160, .9, 2.5, 5.5);

    // chorro continuo de cosas
    for (let i = 0; i < 26; i++) {
        b = bocaDelCofre();
        explosion(b.x, b.y, 14, .55, 2.5, 5);
        if (i % 6 === 0) temblor = 10;
        await esperar(90);
    }

    // 3) Gran flash y sale la foto con el nombre
    flash();
    temblor = 16;
    zoomObjetivo = 1;
    cofre.classList.add('oculto');
    premio.classList.add('visible');
    canones();
    b = bocaDelCofre();
    explosion(b.x, b.y, 80, 1.3, 2, 4.5);

    // 4) 8 segundos fijo, luego se disuelve hasta el segundo 12
    await esperar(8000);
    premio.classList.add('disolver');
    rayos.style.transition = 'opacity 4s linear';
    rayos.style.opacity = 0;

    // 5) Ya no queda nada
    await esperar(4000);
    escena.innerHTML = '';
}

if (boton) {
    boton.addEventListener('click', desvelar);
}
