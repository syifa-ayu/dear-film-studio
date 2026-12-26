const $ = (id) => document.getElementById(id);
const video = $('video');
const strip = $('strip');
const ctx = strip.getContext('2d');

const filters = {
    "original": "none",
    "clean": "brightness(1.12) contrast(.92) saturate(.94) sepia(.06)",
    "midnight": "brightness(.88) contrast(.95) saturate(.9) hue-rotate(8deg)",
    "vintage": "sepia(.22) contrast(.9) saturate(.85)",
    "warm": "sepia(.22) saturate(1.2) brightness(1.06)",
    "angel": "brightness(1.1) contrast(.88) sepia(.1) saturate(.9)",
    "vhs": "contrast(1.15) saturate(.78) sepia(.12)",
    "mono": "grayscale(1) contrast(1.12)",
    "dream": "brightness(1.12) contrast(.82) saturate(.85)",
    "moon": "brightness(.94) contrast(.9) saturate(.75) hue-rotate(10deg)"
};

const frames = {
    "lavender": ["#DCCAF2", "#58366F", "LAVENDER FILM CLUB"],
    "cinema": [
        "#111111",
        "#ffffff",
        "CINEMATIC REC"
    ],
    "airmail": [
        "#f2e3c8",
        "#243c58",
        "DEAR POSTCARD"
    ],
    "heart": [
        "#ffffff",
        "#a42b38",
        "LITTLE HEART"
    ],
    "editorial": [
        "#f5f3ef",
        "#171717",
        "DEAR / EDITORIAL"
    ],
    "contact": [
        "#f7f6f2",
        "#222222",
        "ANALOG CONTACT"
    ]
};

// Photo count and frame cards
const countInputs = [...document.querySelectorAll('input[name="shots"]')];
const photoCount = () => Number(document.querySelector('input[name="shots"]:checked').value);
const frameSelect = $('frame');
function updateChoices() {
    $('shoot').textContent = `Start ${photoCount()} photos`;
    countInputs.forEach(input => input.closest('label').classList.toggle('selected', input.checked));
}
countInputs.forEach(input => input.addEventListener('change', updateChoices));
updateChoices();

function showLab(show) {
    $('capture-stage').classList.toggle('d-none', show);
    $('lab-stage').classList.toggle('d-none', !show);
}

let stream = null;
let busy = false;
let cancel = false;
let shots = [];
let ready = false;

function status(message) {
    $('status').textContent = message;
}

function controls() {
    $('start').disabled = !!stream || busy;
    $('shoot').disabled = !stream || busy;
    $('stop').disabled = !stream;
    $('save').disabled = !ready || busy;
    $('download').disabled = !ready || busy;

    countInputs.forEach(input => input.disabled = busy);
    ['frame', 'filter', 'caption'].forEach((id) => {
        $(id).disabled = busy;
    });
}

// Frame, filter, and caption settings
$('filter').onchange = () => {
    video.style.filter = filters[$('filter').value];
    render();
};
$('frame').onchange = render;
$('caption').oninput = render;

// Camera controls
$('start').onclick = async () => {
    try {
        if (!navigator.mediaDevices?.getUserMedia) {
            throw Error('Gunakan localhost atau HTTPS.');
        }

        $('start').disabled = true;
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user' },
            audio: false,
        });
        video.srcObject = stream;
        await video.play();
        $('hint').hidden = true;
        status('Kamera siap.');
    } catch (e) {
        stream?.getTracks().forEach((track) => track.stop());
        stream = null;
        status('Kamera tidak tersedia: ' + e.message);
    }
    controls();
};

$('stop').onclick = () => {
    cancel = true;
    stream?.getTracks().forEach((track) => track.stop());
    stream = null;
    video.srcObject = null;
    $('hint').hidden = false;
    $('count').textContent = '';
    status('Kamera dimatikan.');
    controls();
};

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

// Capture a mirrored 4:3 photo
function capture() {
    const canvas = document.createElement('canvas');
    canvas.width = 800;
    canvas.height = 600;

    const context = canvas.getContext('2d');
    const w = video.videoWidth;
    const h = video.videoHeight;
    if (!w || !h) throw Error('Kamera belum siap');

    const sw = Math.min(w, h * 4 / 3);
    const sh = sw * 3 / 4;
    context.translate(800, 0);
    context.scale(-1, 1);
    context.drawImage(video, (w - sw) / 2, (h - sh) / 2, sw, sh, 0, 0, 800, 600);
    return canvas;
}

// Photo session and countdown
$('shoot').onclick = async () => {
    if (busy || !stream) return;
    busy = true;
    cancel = false;
    ready = false;
    shots = [];
    strip.classList.add('d-none');
    controls();

    try {
        const total = photoCount();
        for (let i = 0; i < total; i++) {
            for (let n = 5; n >= 1; n--) {
                if (cancel) throw Error('Sesi dihentikan');
                $('count').textContent = n;
                status(`Foto ${i + 1} / ${total}`);
                await sleep(1000);
            }
            if (cancel) throw Error('Sesi dihentikan');
            shots.push(capture());
            $('count').textContent = '✦';
            await sleep(350);
        }
        ready = true;
        stream?.getTracks().forEach(track => track.stop());
        stream = null;
        video.srcObject = null;
        $('hint').hidden = false;
        showLab(true);
        render();
        status('Photo strip siap!');
    } catch (e) {
        status(e.message);
    } finally {
        $('count').textContent = '';
        busy = false;
        controls();
    }
};

// Compose the final photo strip
function render() {
    if (!ready) return;
    const [bg, fg, name] = frames[$('frame').value];
    const key = $('frame').value;
    const side = key === 'cinema' || key === 'contact' ? 85 : 50;
    const photoWidth = 900 - side * 2;
    const photoHeight = Math.round(photoWidth * 3 / 4);
    const step = photoHeight + 35;
    const footerY = 50 + shots.length * step - 35;
    strip.width = 900;
    strip.height = footerY + 190;
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, strip.width, strip.height);

    if (key === 'airmail') {
        for (let y = 0; y < strip.height; y += 48) {
            ctx.fillStyle = y % 96 === 0 ? '#a33340' : '#294c70';
            ctx.fillRect(0, y, 20, 30);
            ctx.fillRect(880, y, 20, 30);
        }
    }
    if (key === 'lavender') {
        ctx.strokeStyle = fg;
        ctx.lineWidth = 3;
        ctx.strokeRect(18, 18, strip.width - 36, strip.height - 36);
        ctx.fillStyle = fg;
        ctx.font = '26px Georgia';
        ctx.textAlign = 'center';
        for (let i = 0; i < shots.length; i++) {
            const y = 50 + i * step + photoHeight / 2;
            ctx.fillText('✦', 25, y);
            ctx.fillText('✦', 875, y);
        }
    }
    shots.forEach((canvas, i) => {
        const y = 50 + i * step;
        ctx.save();
        ctx.filter = filters[$('filter').value];
        ctx.drawImage(canvas, side, y, photoWidth, photoHeight);
        ctx.restore();
        if (key === 'cinema' || key === 'contact') {
            ctx.fillStyle = fg;
            ctx.font = '20px monospace';
            ctx.save();
            ctx.translate(35, y + photoHeight);
            ctx.rotate(-Math.PI / 2);
            ctx.fillText(`FRAME ${String(i + 1).padStart(2, '0')}`, 0, 0);
            ctx.restore();
        }
    });
    ctx.textAlign = 'center';
    ctx.fillStyle = fg;
    ctx.font = 'bold 38px Georgia';
    ctx.fillText(name, 450, footerY + 35, 800);
    ctx.font = 'italic 32px Georgia';
    ctx.fillText($('caption').value || 'Dear Film Studio', 450, footerY + 85, 800);
    ctx.font = '22px monospace';
    ctx.fillText(new Date().toLocaleDateString('id-ID'), 450, footerY + 130);
    if (key === 'cinema' || key === 'heart') {
        ctx.fillStyle = '#b52d40';
        ctx.font = 'bold 24px sans-serif';
        ctx.textAlign = 'right';
        ctx.fillText(key === 'cinema' ? '● REC' : '♡', 845, footerY + 160);
    }
    strip.classList.remove('d-none');
}

// Download or save to the shared gallery
$('download').onclick = () => {
    const link = document.createElement('a');
    link.download = 'dear-film.png';
    link.href = strip.toDataURL('image/png');
    link.click();
};

$('save').onclick = async () => {
    if (!confirm('Simpan ke galeri bersama? Foto akan terlihat oleh pengunjung situs.')) return;
    $('save').disabled = true;

    try {
        const blob = await new Promise((resolve) => strip.toBlob(resolve, 'image/png'));
        if (!blob) throw Error('Gagal membuat PNG');
        const data = new FormData();
        data.append('photo', blob, 'strip.png');
        for (const key of ['frame', 'filter', 'caption']) {
            data.append(key, $(key).value);
        }
        const response = await fetch('/sessions', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: data,
        });
        const result = await response.json();
        if (!response.ok) throw Error(result.message || 'Gagal menyimpan');
        status(result.message);
    } catch (e) {
        status(e.message);
    } finally {
        controls();
    }
};

window.addEventListener('pagehide', () => stream?.getTracks().forEach((track) => track.stop()));
controls();

$('redo').onclick = () => {
    ready = false;
    shots = [];
    strip.classList.add('d-none');
    showLab(false);
    status('Pilih jumlah foto dan aktifkan kamera untuk foto ulang.');
    controls();
};
