<?php
/**
 * Tarea: Ada Lovelace - Página generada desde el servidor
 * Servidor: PHP 8+
 */

$fecha_generacion = date("d/m/Y - H:i:s");
$titulo = "Ada Lovelace: La Pionera de la Programación";

$secciones = [
    [
        "id" => "quien-era",
        "num" => 1,
        "titulo" => "¿Quién era Ada Lovelace?",
        "imagen" => "img/ada_lovelace.jpg",
        "alt" => "Retrato representativo de Ada Lovelace",
        "pie" => "Augusta Ada King, Condesa de Lovelace (1815 - 1852)",
        "contenido" => [
            "Augusta Ada King, condesa de Lovelace (nacida como Augusta Ada Byron en Londres, el 10 de diciembre de 1815 y fallecida el 27 de noviembre de 1852), fue una matemática, informática teórica y escritora británica.",
            "Era la única hija legítima del célebre poeta romántico <strong>Lord Byron</strong> y de la matemática y activista <strong>Anne Isabella Milbanke</strong>. Su madre promovió intensamente en Ada el estudio de las matemáticas, la lógica y la ciencia desde niña, con el fin de alejarla de las 'peligrosas pasiones poéticas' de su padre.",
            "Ada demostró desde muy joven un talento deslumbrante para las ciencias exactas. Ella misma definía su enfoque como <em>'ciencia poética'</em> (poetical science), una perspectiva que le permitía unir el rigor del análisis matemático con una portentosa imaginación intuitiva para anticipar el futuro de la tecnología."
        ]
    ],
    [
        "id" => "con-quien-trabajaba",
        "num" => 2,
        "titulo" => "¿Con quién trabajaba?",
        "imagen" => "img/charles_babbage.jpg",
        "alt" => "Colaboración entre Charles Babbage y Ada Lovelace",
        "pie" => "Charles Babbage, matemático e inventor británico ('El Padre de la Computación')",
        "contenido" => [
            "El colaborador y mentor determinante en su carrera fue <strong>Charles Babbage</strong> (1791 - 1871), matemático, filósofo e inventor británico considerado uno de los padres conceptuales del ordenador.",
            "Se conocieron en junio de 1833 en una velada científica cuando Ada tenía apenas 17 años. Babbage quedó inmediatamente fascinado por la capacidad deductiva y la agudeza mental de Lovelace, a quien llegó a apodarla como <em>'The Enchantress of Numbers'</em> (La Encantadora de Números).",
            "Además de con Babbage, Ada mantuvo correspondencia y debates científicos con figuras ilustres de su época como la astrónoma y matemática <strong>Mary Somerville</strong> (quien actuó como su mentora inicial), el físico <strong>Michael Faraday</strong> y el científico <strong>David Brewster</strong>."
        ]
    ],
    [
        "id" => "en-que-trabajaban",
        "num" => 3,
        "titulo" => "¿En qué trabajaban?",
        "imagen" => "img/maquina_analitica.jpg",
        "alt" => "Esquema y concepto de la Máquina Analítica de Charles Babbage",
        "pie" => "La Máquina Analítica: primer diseño de un ordenador programable de propósito general",
        "contenido" => [
            "Trabajaron fundamentalmente en el diseño y conceptualización de la <strong>Máquina Analítica</strong> (<em>Analytical Engine</em>), sucesora de la Máquina Diferencial.",
            "A diferencia de las calculadoras mecánicas de la época —que únicamente ejecutaban sumas o tablas predeterminadas—, la Máquina Analítica incorporaba todos los elementos lógicos de la arquitectura de una computadora moderna:",
            "• <strong>El Molino (Mill):</strong> Equivalente a la actual Unidad Central de Procesamiento (CPU), donde se ejecutaban las operaciones.<br>• <strong>El Almacén (Store):</strong> Equivalente a la memoria RAM, capaz de guardar hasta 1.000 números de 50 dígitos.<br>• <strong>Entrada y Salida:</strong> Mediante tarjetas perforadas de cartón, inspiradas directamente en el revolucionario telar automático de Joseph Marie Jacquard.",
            "Aunque las limitaciones técnicas y la falta de financiación de la era victoriana impidieron construirla físicamente en vida de ambos, su diseño teórico era plenamente funcional y Turing-completo."
        ]
    ],
    [
        "id" => "que-invento",
        "num" => 4,
        "titulo" => "¿Qué inventó y por qué es tan importante para nosotros?",
        "imagen" => "img/primer_algoritmo.jpg",
        "alt" => "Primer algoritmo de la historia y salto conceptual al software",
        "pie" => "Nota G (1843): El primer programa informático y el nacimiento conceptual del Software",
        "contenido" => [
            "<strong>1. El primer algoritmo informático de la historia:</strong> En 1842, el ingeniero militar italiano Luigi Menabrea publicó un artículo en francés describiendo la máquina de Babbage. Ada lo tradujo al inglés y le añadió un conjunto de extensas anotaciones personales (las famosas <em>'Notas de Lovelace'</em>), que triplicaban en extensión al texto original. En la <strong>'Nota G'</strong>, Ada detalló paso a paso una secuencia de instrucciones para calcular los <strong>Números de Bernoulli</strong>. Este diagrama estructurado es reconocido unánimemente como el <em>primer programa de ordenador de la historia</em>, convirtiendo a Ada en la primera programadora.",
            "<strong>2. Los fundamentos de la programación moderna:</strong> En sus notas introdujo por primera vez conceptos esenciales como el <strong>bucle</strong> (iteración de instrucciones), las <strong>bifurcaciones condicionales</strong> y las <strong>subrutinas</strong>.",
            "<strong>3. El salto conceptual decisivo (El Software y la Computación Universal):</strong> Mientras Babbage pensaba en su máquina como un prodigio para calcular números astronómicos y tablas matemáticas, Ada tuvo una intuición profética: comprendió que si la máquina podía manipular números, y esos números podían representar cualquier tipo de entidad lógica (como notas musicales, letras o imágenes), <em>la máquina podría procesar cualquier tipo de información</em>.",
            "<strong>Por qué es vital para nosotros hoy en día:</strong> Lovelace fue quien desvinculó la máquina del simple cálculo numérico para inaugurar la era del procesamiento simbólico y los ordenadores de propósito general. Prácticamente todo el ecosistema digital que usamos a diario —desde navegadores web y servidores como este, hasta teléfonos inteligentes, videojuegos e inteligencia artificial— desciende directamente de esa visión visionaria del software."
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?></title>
    <style>
        :root {
            --bg-color: #0f172a;
            --surface-color: #1e293b;
            --surface-card: #182234;
            --accent-color: #38bdf8;
            --accent-gold: #f59e0b;
            --accent-gradient: linear-gradient(135deg, #38bdf8 0%, #818cf8 100%);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: #334155;
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4), 0 8px 10px -6px rgba(0, 0, 0, 0.4);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            line-height: 1.7;
            padding-bottom: 60px;
        }

        header {
            background: var(--surface-color);
            border-bottom: 1px solid var(--border-color);
            padding: 40px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        header::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent-gradient);
        }

        .badge-server {
            display: inline-block;
            background: rgba(56, 189, 248, 0.15);
            color: var(--accent-color);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 9999px;
            padding: 6px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: var(--text-secondary);
            font-size: 1.1rem;
            max-width: 650px;
            margin: 0 auto;
        }

        .container {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            box-shadow: var(--shadow);
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 30px;
            align-items: center;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            border-color: #475569;
        }

        /* Alternar orden visual en las filas pares */
        .card:nth-child(even) {
            grid-template-columns: 340px 1fr;
        }

        .card:nth-child(even) .card-img-wrapper {
            order: -1;
        }

        .card-header {
            margin-bottom: 16px;
        }

        .card-number {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--accent-gold);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: block;
            margin-bottom: 6px;
        }

        h2 {
            font-size: 1.6rem;
            color: #ffffff;
            line-height: 1.3;
        }

        .card-body p {
            color: #cbd5e1;
            margin-bottom: 14px;
            font-size: 1rem;
        }

        .card-body p:last-child {
            margin-bottom: 0;
        }

        .card-body strong {
            color: var(--accent-color);
        }

        .card-body em {
            color: #fbcfe8;
            font-style: italic;
        }

        .card-img-wrapper {
            background: #0b1120;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            text-align: center;
            display: flex;
            flex-direction: column;
        }

        .card-img-wrapper img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }

        .card-img-wrapper:hover img {
            transform: scale(1.03);
        }

        .img-caption {
            font-size: 0.8rem;
            color: var(--text-secondary);
            padding: 10px 14px;
            background: rgba(15, 23, 42, 0.8);
            border-top: 1px solid var(--border-color);
            line-height: 1.4;
        }

        footer {
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 30px;
            border-top: 1px solid var(--border-color);
            padding-top: 25px;
        }

        @media (max-width: 820px) {
            .card, .card:nth-child(even) {
                grid-template-columns: 1fr;
            }
            .card:nth-child(even) .card-img-wrapper {
                order: 2;
            }
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="badge-server">Renderizado Dinámico desde Servidor (PHP)</div>
    <h1><?= htmlspecialchars($titulo) ?></h1>
    <p class="subtitle">Documento monográfico sobre la figura clave que concibió la ciencia del software y la computación programable.</p>
</header>

<main class="container">
    <?php foreach ($secciones as $sec): ?>
        <article class="card" id="<?= htmlspecialchars($sec['id']) ?>">
            <div class="card-text">
                <div class="card-header">
                    <span class="card-number">Punto <?= $sec['num'] ?></span>
                    <h2><?= htmlspecialchars($sec['titulo']) ?></h2>
                </div>
                <div class="card-body">
                    <?php foreach ($sec['contenido'] as $parrafo): ?>
                        <p><?= $parrafo ?></p>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card-img-wrapper">
                <img src="<?= htmlspecialchars($sec['imagen']) ?>" alt="<?= htmlspecialchars($sec['alt']) ?>">
                <div class="img-caption"><?= htmlspecialchars($sec['pie']) ?></div>
            </div>
        </article>
    <?php endforeach; ?>
</main>

<footer>
    <p>Página generada con PHP en el servidor &bull; <?= $fecha_generacion ?></p>
    <p style="margin-top: 5px; font-size: 0.8rem; color: #64748b;">Desarrollo de Aplicaciones Web &bull; Biografía y Aportaciones de Ada Lovelace</p>
</footer>

</body>
</html>
