<?php
$notas_cromaticas = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];

$escalas = [
    'mayor' => [2, 2, 1, 2, 2, 2, 1],
    'menor_natural' => [2, 1, 2, 2, 1, 2, 2],
    'menor_armónica' => [2, 1, 2, 2, 1, 3, 1],
    'menor_melódica' => [2, 1, 2, 2, 2, 2, 1],
    'jónico' => [2, 2, 1, 2, 2, 2, 1],
    'dórico' => [2, 1, 2, 2, 2, 1, 2],
    'frigio' => [1, 2, 2, 2, 1, 2, 2],
    'lidio' => [2, 2, 2, 1, 2, 2, 1],
    'mixolidio' => [2, 2, 1, 2, 2, 1, 2],
    'eólico' => [2, 1, 2, 2, 1, 2, 2],
    'locrio' => [1, 2, 2, 1, 2, 2, 2],
    'frigia_dominante' => [1, 3, 1, 2, 1, 2, 2],
    'doble_armónica' => [1, 3, 1, 2, 1, 3, 1],
    'hirajoshi' => [2, 1, 4, 1, 4],
    'enigmática' => [1, 3, 2, 2, 2, 1, 1],
    'japonesa_in_sen' => [1, 4, 2, 3, 2]
];

$nombres_escalas = [
    'estandar' => [
        'mayor' => 'Mayor',
        'menor_natural' => 'Menor natural',
        'menor_armónica' => 'Menor armónica',
        'menor_melódica' => 'Menor melódica'
    ],
    'modos' => [
        'jónico' => 'Jónico',
        'dórico' => 'Dórico',
        'frigio' => 'Frigio',
        'lidio' => 'Lidio',
        'mixolidio' => 'Mixolidio',
        'eólico' => 'Eólico',
        'locrio' => 'Locrio'
    ],
    'exoticas' => [
        'frigia_dominante' => 'Frigia dominante',
        'doble_armónica' => 'Doble armónica',
        'hirajoshi' => 'Hirajoshi',
        'enigmática' => 'Enigmática',
        'japonesa_in_sen' => 'Japonesa in sen'
    ]
];

$resultado = [];
$nota_seleccionada = '';
$escala_seleccionada = '';
$categoria_seleccionada = 'estandar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nota_seleccionada = $_POST['nota'];
    $escala_seleccionada = $_POST['escala'];
    $categoria_seleccionada = $_POST['categoria'] ?? 'estandar';

    $indice_raiz = array_search($nota_seleccionada, $notas_cromaticas);

    if ($indice_raiz !== false && array_key_exists($escala_seleccionada, $escalas)) {
        $resultado[] = $notas_cromaticas[$indice_raiz];
        $indice_actual = $indice_raiz;
        $intervalos = $escalas[$escala_seleccionada];

        for ($i = 0; $i < count($intervalos) - 1; $i++) {
            $indice_actual = ($indice_actual + $intervalos[$i]) % 12;
            $resultado[] = $notas_cromaticas[$indice_actual];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escala fácil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="contenedor">
        <h1>Escala fácil</h1>
        <p>Selecciona la categoría, tónica y escala.</p>

        <div class="tabs-categorias">
            <button type="button" class="btn-tab <?= $categoria_seleccionada === 'estandar' ? 'active' : '' ?>" onclick="seleccionarCategoria('estandar', this)">Estándar</button>
            <button type="button" class="btn-tab <?= $categoria_seleccionada === 'modos' ? 'active' : '' ?>" onclick="seleccionarCategoria('modos', this)">Modos griegos</button>
            <button type="button" class="btn-tab <?= $categoria_seleccionada === 'exoticas' ? 'active' : '' ?>" onclick="seleccionarCategoria('exoticas', this)">Exóticas</button>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="categoria" id="categoria" value="<?= $categoria_seleccionada ?>">

            <div class="grupo-form">
                <label for="nota">Tónica:</label>
                <select name="nota" id="nota" required>
                    <option value="" disabled selected>Elige una nota...</option>
                    <?php foreach ($notas_cromaticas as $nota): ?>
                        <option value="<?= $nota ?>" <?= ($nota === $nota_seleccionada) ? 'selected' : '' ?>><?= $nota ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grupo-form">
                <label for="escala">Escala:</label>
                <select name="escala" id="escala" required>
                    <option value="" disabled selected>Elige una escala...</option>
                    <?php foreach ($nombres_escalas[$categoria_seleccionada] as $val => $txt): ?>
                        <option value="<?= $val ?>" <?= ($val === $escala_seleccionada) ? 'selected' : '' ?>><?= $txt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-calcular">Presiona aquí.</button>
        </form>

        <?php if (!empty($resultado)): ?>
            <div class="resultado">
                <h2>Notas de <?= $nota_seleccionada ?> <?= str_replace('_', ' ', strtolower($escala_seleccionada)) ?>:</h2>
                <div class="notas-display">
                    <?php foreach ($resultado as $nota): ?>
                        <span class="nota-bola"><?= $nota ?></span>
                    <?php endforeach; ?>
                </div>
                
                <button type="button" class="btn-reproducir" onclick='reproducirEscala(<?= json_encode($resultado) ?>)'>▶ Reproducir escala</button>

                <h3 class="titulo-diapason">Diapasón (afinación estándar)</h3>
                <div class="contenedor-diapason">
                    <div id="fretboard" class="fretboard"></div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="footer-codigo">
        <div class="contenedor-logos">
            <a href="https://www.instagram.com/azu.dev400/" target="_blank" rel="noopener noreferrer">
                <img src="recursosImagenes/logoInstagram.png" alt="Ir a mi Instagram" class="imagen-enlace logo-ig">
            </a>
            <a href="https://codigo400.com/" target="_blank" rel="noopener noreferrer">
                <img src="recursosImagenes/logo-codigo-400.png" alt="Ir a Código 400" class="imagen-enlace logo-cod400">
            </a>
        </div>
        <p class="texto-gris">Azu.dev - Código 400 2026</p>
    </div>

    <script>
    const notasCromaticas = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
    const escalasPorCategoria = <?= json_encode($nombres_escalas) ?>;

    function seleccionarCategoria(cat, boton) {
        document.getElementById('categoria').value = cat;
        
        document.querySelectorAll('.btn-tab').forEach(btn => btn.classList.remove('active'));
        boton.classList.add('active');
        
        const select = document.getElementById('escala');
        select.innerHTML = '<option value="" disabled selected>Elige una escala...</option>';
        
        Object.entries(escalasPorCategoria[cat]).forEach(([value, text]) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = text;
            select.appendChild(option);
        });
    }

    function reproducirEscala(notas) {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const baseFreq = { 'C':16.35,'C#':17.32,'D':18.35,'D#':19.45,'E':20.60,'F':21.83,'F#':23.12,'G':24.50,'G#':25.96,'A':27.50,'A#':29.14,'B':30.87 };

        let time = ctx.currentTime;
        let octave = 3; 
        let lastIndex = -1;

        notas.forEach((nota) => {
            let noteIndex = notasCromaticas.indexOf(nota);
            if (noteIndex < lastIndex) { octave++; }
            lastIndex = noteIndex;

            let freq = baseFreq[nota] * Math.pow(2, octave);

            let sampleRate = ctx.sampleRate;
            let N = Math.round(sampleRate / freq);
            let length = sampleRate * 1.5; 
            let buffer = ctx.createBuffer(1, length, sampleRate);
            let data = buffer.getChannelData(0);

            for (let i = 0; i < N; i++) {
                data[i] = Math.random() * 2 - 1;
            }

            let decay = 0.98; 
            for (let i = N; i < length; i++) {
                data[i] = (data[i - N] + (data[i - N - 1] || 0)) * 0.5 * decay;
            }

            let source = ctx.createBufferSource();
            source.buffer = buffer;

            let gain = ctx.createGain();
            gain.gain.setValueAtTime(0.8, time); 
            gain.gain.linearRampToValueAtTime(0, time + 1.4);
            
            source.connect(gain);
            gain.connect(ctx.destination);
            source.start(time);

            time += 0.35; 
        });
    }

    function dibujarDiapason(escalaActual) {
        const fretboard = document.getElementById('fretboard');
        if(!fretboard) return;
        
        const afinacion = ['e', 'B', 'G', 'D', 'A', 'E'];
        const afinacionReal = ['E', 'B', 'G', 'D', 'A', 'E'];
        const trastes = 13; 

        fretboard.innerHTML = '';

        afinacionReal.forEach((notaAbierta, indexString) => {
            const stringDiv = document.createElement('div');
            stringDiv.className = 'guitar-string';

            let labelString = document.createElement('div');
            labelString.className = 'string-label';
            labelString.innerText = afinacion[indexString];
            stringDiv.appendChild(labelString);

            let startIndex = notasCromaticas.indexOf(notaAbierta);

            for(let i = 0; i < trastes; i++) {
                let notaActual = notasCromaticas[(startIndex + i) % 12];
                let fretDiv = document.createElement('div');
                fretDiv.className = 'fret';

                if(i === 0) fretDiv.classList.add('nut');

                if(escalaActual.includes(notaActual)) {
                    let dot = document.createElement('div');
                    dot.className = 'fret-dot';
                    dot.innerText = notaActual;
                    if(notaActual === escalaActual[0]) {
                        dot.classList.add('root-note');
                    }
                    fretDiv.appendChild(dot);
                }
                stringDiv.appendChild(fretDiv);
            }
            fretboard.appendChild(stringDiv);
        });
    }

    <?php if(!empty($resultado)): ?>
    dibujarDiapason(<?= json_encode($resultado) ?>);
    <?php endif; ?>
    </script>
</body>
</html>