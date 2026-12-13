<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ---------------------------------------------------------
// 1. VERIFICAR QUE EL ESTUDIANTE VIENE DE index.php
// ---------------------------------------------------------
// Si no hay datos personales en sesión, no puede hacer el examen.
if (!isset($_SESSION['nombre']) || !isset($_SESSION['email'])) {
    // Si viene desde index.php por POST, guardar datos
    if (isset($_POST['nombre']) && isset($_POST['email'])) {
        $_SESSION['nombre'] = $_POST['nombre'];
        $_SESSION['email'] = $_POST['email'];
    } else {
        // Si no viene de ningún lado, redirigir al inicio
        header('Location: index.php');
        exit;
    }
}

// ---------------------------------------------------------
// 2. DATOS INCRUSTADOS (Solución definitiva)
// ---------------------------------------------------------
$json_reactivos = <<<'JSON'
[
  {"id":"A2-GRA-001","nivel":"A2","habilidad":"Grammar","pregunta":"She ______ to the gym every Monday.","opciones":{"A":"go","B":"goes","C":"is going","D":"going"},"respuesta":"B"},
  {"id":"A2-GRA-002","nivel":"A2","habilidad":"Grammar","pregunta":"Last weekend, we ______ a movie at the cinema.","opciones":{"A":"watch","B":"watched","C":"were watching","D":"have watched"},"respuesta":"B"},
  {"id":"A2-GRA-003","nivel":"A2","habilidad":"Grammar","pregunta":"This book is ______ than the previous one.","opciones":{"A":"more interesting","B":"interestinger","C":"most interesting","D":"more interested"},"respuesta":"A"},
  {"id":"A2-GRA-004","nivel":"A2","habilidad":"Grammar","pregunta":"______ a good restaurant near my house.","opciones":{"A":"There is","B":"There are","C":"It is","D":"They are"},"respuesta":"A"},
  {"id":"A2-GRA-005","nivel":"A2","habilidad":"Grammar","pregunta":"Listen! The baby ______ in the other room.","opciones":{"A":"cry","B":"cries","C":"is crying","D":"crying"},"respuesta":"C"},
  {"id":"A2-VOC-006","nivel":"A2","habilidad":"Vocabulary","pregunta":"I usually ______ at 7:00 AM and have breakfast.","opciones":{"A":"get up","B":"get on","C":"get off","D":"get in"},"respuesta":"A"},
  {"id":"A2-VOC-007","nivel":"A2","habilidad":"Vocabulary","pregunta":"Can I have a ______ of water, please?","opciones":{"A":"plate","B":"cup","C":"bowl","D":"spoon"},"respuesta":"B"},
  {"id":"A2-VOC-008","nivel":"A2","habilidad":"Vocabulary","pregunta":"My mother's sister is my ______.","opciones":{"A":"cousin","B":"aunt","C":"grandmother","D":"niece"},"respuesta":"B"},
  {"id":"A2-VOC-009","nivel":"A2","habilidad":"Vocabulary","pregunta":"I need to buy some medicine. Where is the ______?","opciones":{"A":"bank","B":"school","C":"pharmacy","D":"library"},"respuesta":"C"},
  {"id":"A2-VOC-010","nivel":"A2","habilidad":"Vocabulary","pregunta":"It's raining outside. Don't forget your ______.","opciones":{"A":"hat","B":"umbrella","C":"sunglasses","D":"coat"},"respuesta":"B"},
  {"id":"A2-REA-011","nivel":"A2","habilidad":"Reading","pregunta":"Where does Laura live?","opciones":{"A":"In a big city","B":"In a small town","C":"In the mountains","D":"Near a river"},"respuesta":"B"},
  {"id":"A2-REA-012","nivel":"A2","habilidad":"Reading","pregunta":"What does Laura do every morning?","opciones":{"A":"She visits her grandparents","B":"She goes for a walk","C":"She works in a garden","D":"She watches TV"},"respuesta":"B"},
  {"id":"A2-REA-013","nivel":"A2","habilidad":"Reading","pregunta":"What does Laura love watching?","opciones":{"A":"The sunset","B":"The sunrise","C":"The stars","D":"The moon"},"respuesta":"B"},
  {"id":"A2-REA-014","nivel":"A2","habilidad":"Reading","pregunta":"What does Laura's grandmother give her?","opciones":{"A":"Oranges","B":"Apples","C":"Flowers","D":"Books"},"respuesta":"A"},
  {"id":"A2-REA-015","nivel":"A2","habilidad":"Reading","pregunta":"When does Laura visit her grandparents?","opciones":{"A":"Every day","B":"On weekdays","C":"On weekends","D":"In the summer"},"respuesta":"C"},
  {"id":"B1-GRA-016","nivel":"B1","habilidad":"Grammar","pregunta":"I ______ never ______ sushi before.","opciones":{"A":"have / eat","B":"have / eaten","C":"has / eaten","D":"am / eating"},"respuesta":"B"},
  {"id":"B1-GRA-017","nivel":"B1","habilidad":"Grammar","pregunta":"If it rains tomorrow, we ______ the picnic.","opciones":{"A":"cancel","B":"will cancel","C":"would cancel","D":"cancelled"},"respuesta":"B"},
  {"id":"B1-GRA-018","nivel":"B1","habilidad":"Grammar","pregunta":"The homework ______ by the teacher every day.","opciones":{"A":"is checked","B":"checked","C":"was checked","D":"is checking"},"respuesta":"A"},
  {"id":"B1-GRA-019","nivel":"B1","habilidad":"Grammar","pregunta":"She said she ______ to the party.","opciones":{"A":"is coming","B":"was coming","C":"will come","D":"came"},"respuesta":"B"},
  {"id":"B1-GRA-020","nivel":"B1","habilidad":"Grammar","pregunta":"If I ______ you, I would study more.","opciones":{"A":"am","B":"was","C":"were","D":"be"},"respuesta":"C"},
  {"id":"B1-VOC-021","nivel":"B1","habilidad":"Vocabulary","pregunta":"We need to ______ our flight to London.","opciones":{"A":"book","B":"make","C":"do","D":"take"},"respuesta":"A"},
  {"id":"B1-VOC-022","nivel":"B1","habilidad":"Vocabulary","pregunta":"She is a ______; she works in a hospital.","opciones":{"A":"teacher","B":"lawyer","C":"nurse","D":"engineer"},"respuesta":"C"},
  {"id":"B1-VOC-023","nivel":"B1","habilidad":"Vocabulary","pregunta":"I need to ______ my phone. The battery is low.","opciones":{"A":"connect","B":"charge","C":"turn off","D":"download"},"respuesta":"B"},
  {"id":"B1-VOC-024","nivel":"B1","habilidad":"Vocabulary","pregunta":"She is studying ______ at the university.","opciones":{"A":"economics","B":"economic","C":"economical","D":"economize"},"respuesta":"A"},
  {"id":"B1-VOC-025","nivel":"B1","habilidad":"Vocabulary","pregunta":"We should ______ paper and plastic to help the planet.","opciones":{"A":"reuse","B":"recycle","C":"reduce","D":"repair"},"respuesta":"B"},
  {"id":"B1-REA-026","nivel":"B1","habilidad":"Reading","pregunta":"Where is the Great Barrier Reef located?","opciones":{"A":"Near the US coast","B":"Off the coast of Australia","C":"In the Mediterranean Sea","D":"In the Pacific Ocean"},"respuesta":"B"},
  {"id":"B1-REA-027","nivel":"B1","habilidad":"Reading","pregunta":"What two problems are damaging the reef?","opciones":{"A":"Overfishing and tourism","B":"Climate change and pollution","C":"Plastic and oil spills","D":"Rising seas and storms"},"respuesta":"B"},
  {"id":"B1-REA-028","nivel":"B1","habilidad":"Reading","pregunta":"What should tourists NOT do when visiting the reef?","opciones":{"A":"Take pictures","B":"Swim with fish","C":"Touch the coral","D":"Wear sunscreen"},"respuesta":"C"},
  {"id":"B1-REA-029","nivel":"B1","habilidad":"Reading","pregunta":"What has the Australian government created?","opciones":{"A":"New tourism agencies","B":"Marine parks","C":"Research centers","D":"Fishing companies"},"respuesta":"B"},
  {"id":"B1-REA-030","nivel":"B1","habilidad":"Reading","pregunta":"Why were marine parks created?","opciones":{"A":"To attract tourists","B":"To limit fishing and preserve the ecosystem","C":"To build hotels","D":"To study marine life"},"respuesta":"B"},
  {"id":"B2-GRA-031","nivel":"B2","habilidad":"Grammar","pregunta":"If she ______ harder, she ______ the exam.","opciones":{"A":"had studied / would have passed","B":"studied / would pass","C":"has studied / will pass","D":"would study / passed"},"respuesta":"A"},
  {"id":"B2-GRA-032","nivel":"B2","habilidad":"Grammar","pregunta":"If I ______ rich, I ______ in a castle now.","opciones":{"A":"were / would live","B":"had been / would have lived","C":"am / will live","D":"was / lived"},"respuesta":"A"},
  {"id":"B2-GRA-033","nivel":"B2","habilidad":"Grammar","pregunta":"The new hospital ______ next year.","opciones":{"A":"will build","B":"will be built","C":"would be built","D":"is building"},"respuesta":"B"},
  {"id":"B2-GRA-034","nivel":"B2","habilidad":"Grammar","pregunta":"I ______ my phone ______ yesterday.","opciones":{"A":"had / repair","B":"had / repaired","C":"got / repair","D":"have / repaired"},"respuesta":"B"},
  {"id":"B2-GRA-035","nivel":"B2","habilidad":"Grammar","pregunta":"She's late. She ______ missed the bus.","opciones":{"A":"must have","B":"might have","C":"can't have","D":"should have"},"respuesta":"A"},
  {"id":"B2-VOC-036","nivel":"B2","habilidad":"Vocabulary","pregunta":"After years of experience, she finally got a ______ to manager.","opciones":{"A":"promotion","B":"transfer","C":"raise","D":"contract"},"respuesta":"A"},
  {"id":"B2-VOC-037","nivel":"B2","habilidad":"Vocabulary","pregunta":"The government is investing in ______ energy sources.","opciones":{"A":"renewable","B":"recyclable","C":"reusable","D":"sustainable"},"respuesta":"A"},
  {"id":"B2-VOC-038","nivel":"B2","habilidad":"Vocabulary","pregunta":"The doctor prescribed some ______ for the infection.","opciones":{"A":"antibiotics","B":"surgery","C":"therapy","D":"check-up"},"respuesta":"A"},
  {"id":"B2-VOC-039","nivel":"B2","habilidad":"Vocabulary","pregunta":"This new software is ______ to the previous version.","opciones":{"A":"superior","B":"inferior","C":"similar","D":"updated"},"respuesta":"A"},
  {"id":"B2-VOC-040","nivel":"B2","habilidad":"Vocabulary","pregunta":"The news report was ______ by millions of people worldwide.","opciones":{"A":"viewed","B":"listened","C":"wrote","D":"heard"},"respuesta":"A"},
  {"id":"B2-REA-041","nivel":"B2","habilidad":"Reading","pregunta":"According to the text, in which fields is AI used?","opciones":{"A":"Only medicine and education","B":"Medicine, finance, and education","C":"Only finance and technology","D":"Medicine, finance, and agriculture"},"respuesta":"B"},
  {"id":"B2-REA-042","nivel":"B2","habilidad":"Reading","pregunta":"How can AI help in healthcare?","opciones":{"A":"By analyzing medical images","B":"By replacing doctors","C":"By creating new drugs","D":"By performing surgeries"},"respuesta":"A"},
  {"id":"B2-REA-043","nivel":"B2","habilidad":"Reading","pregunta":"What is one ethical concern about AI mentioned in the text?","opciones":{"A":"It is too expensive","B":"It can cause bias and discrimination","C":"It is not accurate","D":"It uses too much energy"},"respuesta":"B"},
  {"id":"B2-REA-044","nivel":"B2","habilidad":"Reading","pregunta":"What could be a consequence of AI use in the workplace?","opciones":{"A":"Higher salaries","B":"Massive job displacement","C":"Shorter working hours","D":"Less automation"},"respuesta":"B"},
  {"id":"B2-REA-045","nivel":"B2","habilidad":"Reading","pregunta":"What is the author's overall view on AI?","opciones":{"A":"AI should be banned","B":"AI is dangerous and should be regulated","C":"AI is here to stay and will reshape the world","D":"AI is overrated and not useful"},"respuesta":"C"},
  {"id":"A2-LIS-046","nivel":"A2","habilidad":"Listening","pregunta":"What is Tom doing on Saturday morning?","opciones":{"A":"Going to the gym","B":"Going shopping","C":"Staying at home","D":"Going to the beach"},"respuesta":"A"},
  {"id":"A2-LIS-047","nivel":"A2","habilidad":"Listening","pregunta":"Where is Tom meeting his sister?","opciones":{"A":"At the gym","B":"At a new Italian restaurant","C":"At the beach","D":"At home"},"respuesta":"B"},
  {"id":"A2-LIS-048","nivel":"A2","habilidad":"Listening","pregunta":"What is Sarah doing on Saturday?","opciones":{"A":"Going to the gym","B":"Staying at home","C":"Going shopping with her mother","D":"Going to the beach"},"respuesta":"C"},
  {"id":"A2-LIS-049","nivel":"A2","habilidad":"Listening","pregunta":"Why is Sarah's mother going shopping?","opciones":{"A":"To buy a dress for a wedding","B":"To buy food","C":"To buy a gift for Tom","D":"To buy new shoes"},"respuesta":"A"},
  {"id":"A2-LIS-050","nivel":"A2","habilidad":"Listening","pregunta":"What is the weather going to be like on Sunday?","opciones":{"A":"Rainy","B":"Cold","C":"Sunny","D":"Windy"},"respuesta":"C"},
  {"id":"B1-LIS-051","nivel":"B1","habilidad":"Listening","pregunta":"How long did Emma stay in Japan?","opciones":{"A":"One week","B":"Two weeks","C":"One month","D":"Three days"},"respuesta":"B"},
  {"id":"B1-LIS-052","nivel":"B1","habilidad":"Listening","pregunta":"How did Emma and her friend travel to Kyoto?","opciones":{"A":"By bus","B":"By plane","C":"By bullet train","D":"By car"},"respuesta":"C"},
  {"id":"B1-LIS-053","nivel":"B1","habilidad":"Listening","pregunta":"What was special about the bamboo forest?","opciones":{"A":"It was very crowded","B":"It was peaceful and quiet","C":"It was raining","D":"It was in Tokyo"},"respuesta":"B"},
  {"id":"B1-LIS-054","nivel":"B1","habilidad":"Listening","pregunta":"What problem did Emma have on the third day?","opciones":{"A":"She lost her passport","B":"She missed the train","C":"She left her phone in a taxi","D":"She got sick"},"respuesta":"C"},
  {"id":"B1-LIS-055","nivel":"B1","habilidad":"Listening","pregunta":"What did Emma learn from the trip?","opciones":{"A":"To be more patient and flexible","B":"To speak Japanese","C":"To travel alone","D":"To save money"},"respuesta":"A"},
  {"id":"B2-LIS-056","nivel":"B2","habilidad":"Listening","pregunta":"According to the speaker, what is one positive aspect of social media?","opciones":{"A":"It increases anxiety","B":"It brings people together across the globe","C":"It spreads misinformation","D":"It reduces privacy"},"respuesta":"B"},
  {"id":"B2-LIS-057","nivel":"B2","habilidad":"Listening","pregunta":"What is one of the most significant concerns mentioned?","opciones":{"A":"The cost of advertising","B":"The spread of misinformation","C":"The lack of entertainment","D":"The speed of the internet"},"respuesta":"B"},
  {"id":"B2-LIS-058","nivel":"B2","habilidad":"Listening","pregunta":"What has research suggested about excessive social media use?","opciones":{"A":"It improves mental health","B":"It has no effect on mental health","C":"It correlates with anxiety and depression","D":"It increases physical activity"},"respuesta":"C"},
  {"id":"B2-LIS-059","nivel":"B2","habilidad":"Listening","pregunta":"What ethical question does the speaker raise about social media companies?","opciones":{"A":"How much they pay their employees","B":"How they collect and use personal data","C":"How they design their websites","D":"How they train their staff"},"respuesta":"B"},
  {"id":"B2-LIS-060","nivel":"B2","habilidad":"Listening","pregunta":"What solution does the speaker propose?","opciones":{"A":"Banning social media entirely","B":"Teaching digital literacy and stronger regulation","C":"Ignoring the problem","D":"Reducing internet speed"},"respuesta":"B"}
]
JSON;

$json_textos = <<<'JSON'
{
  "A2": {"titulo": "Laura's Morning Routine", "texto": "My name is Laura. I live in a small town near the beach. Every morning, I go for a walk along the shore. I love watching the sunrise over the ocean. On weekends, I visit my grandparents. They have a beautiful garden with many flowers. My grandmother always gives me fresh oranges from her trees. I enjoy spending time with them."},
  "B1": {"titulo": "The Great Barrier Reef", "texto": "The Great Barrier Reef is the world's largest coral reef system. It is located off the coast of Australia and is home to thousands of species of fish and marine life. Unfortunately, climate change and pollution are damaging the reef. Scientists are working on projects to protect it. Tourists can visit the reef, but they should not touch the coral because it is very fragile. The Australian government has created marine parks to limit fishing and preserve the ecosystem."},
  "B2": {"titulo": "Artificial Intelligence: Promise and Peril", "texto": "Artificial intelligence (AI) has become one of the most transformative technologies of the 21st century. It is used in many fields, including medicine, finance, and education. In healthcare, AI algorithms can analyze medical images to detect diseases like cancer at early stages. This has the potential to save millions of lives. However, AI also raises serious ethical concerns. For example, automated decision-making can lead to bias and discrimination if the data used to train the algorithms is not representative. Additionally, the increasing use of AI in the workplace could lead to massive job displacement. Some experts argue that governments should regulate AI development to ensure it is used responsibly. Others believe that innovation should not be restricted. Despite the controversy, one thing is clear: AI is here to stay and will continue to reshape our world in ways we are only beginning to understand."}
}
JSON;

$reactivos = json_decode($json_reactivos, true);
$textos = json_decode($json_textos, true);

if ($reactivos === null || $textos === null) {
    die('Error crítico: Los datos internos no pudieron ser procesados.');
}
// ---------------------------------------------------------
// 3. DEFINIR LAS 9 SECCIONES DEL EXAMEN
// ---------------------------------------------------------
// Cada sección indica: nivel, habilidad y rango de reactivos.
$secciones = [
    1  => ['nivel' => 'A2', 'habilidad' => 'Grammar',    'inicio' => 0,  'fin' => 4],
    2  => ['nivel' => 'A2', 'habilidad' => 'Vocabulary', 'inicio' => 5,  'fin' => 9],
    3  => ['nivel' => 'A2', 'habilidad' => 'Reading',    'inicio' => 10, 'fin' => 14],
    4  => ['nivel' => 'A2', 'habilidad' => 'Listening',  'inicio' => 45, 'fin' => 49],
    5  => ['nivel' => 'B1', 'habilidad' => 'Grammar',    'inicio' => 15, 'fin' => 19],
    6  => ['nivel' => 'B1', 'habilidad' => 'Vocabulary', 'inicio' => 20, 'fin' => 24],
    7  => ['nivel' => 'B1', 'habilidad' => 'Reading',    'inicio' => 25, 'fin' => 29],
    8  => ['nivel' => 'B1', 'habilidad' => 'Listening',  'inicio' => 50, 'fin' => 54],
    9  => ['nivel' => 'B2', 'habilidad' => 'Grammar',    'inicio' => 30, 'fin' => 34],
    10 => ['nivel' => 'B2', 'habilidad' => 'Vocabulary', 'inicio' => 35, 'fin' => 39],
    11 => ['nivel' => 'B2', 'habilidad' => 'Reading',    'inicio' => 40, 'fin' => 44],
    12 => ['nivel' => 'B2', 'habilidad' => 'Listening',  'inicio' => 55, 'fin' => 59],
];

$total_secciones = count($secciones);

// ---------------------------------------------------------
// 4. DETERMINAR LA SECCIÓN ACTUAL
// ---------------------------------------------------------
$seccion_actual = isset($_GET['sec']) ? (int)$_GET['sec'] : 1;

// Validar que esté entre 1 y 9
if ($seccion_actual < 1 || $seccion_actual > $total_secciones) {
    $seccion_actual = 1;
}

// ---------------------------------------------------------
// 5. GUARDAR RESPUESTAS DE LA SECCIÓN ANTERIOR (si vienen)
// ---------------------------------------------------------
// Si el estudiante viene de hacer clic en "Siguiente", 
// las respuestas de la sección anterior llegan por POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['respuestas'])) {
    if (!isset($_SESSION['respuestas']) || !is_array($_SESSION['respuestas'])) {
        $_SESSION['respuestas'] = [];
    }
    $_SESSION['respuestas'] = array_merge($_SESSION['respuestas'], $_POST['respuestas']);
}

// ---------------------------------------------------------
// 6. SI EL ESTUDIANTE VIENE DE index.php POR PRIMERA VEZ
// ---------------------------------------------------------
// Limpiar respuestas previas si viene desde index.php (nombre y email por POST)
if (isset($_POST['nombre']) && isset($_POST['email'])) {
    $_SESSION['respuestas'] = [];
}

// ---------------------------------------------------------
// 7. OBTENER LOS REACTIVOS DE LA SECCIÓN ACTUAL
// ---------------------------------------------------------
$seccion = $secciones[$seccion_actual];
$reactivos_seccion = array_slice($reactivos, $seccion['inicio'], $seccion['fin'] - $seccion['inicio'] + 1);

// ---------------------------------------------------------
// 8. SI ES SECCIÓN DE READING, CARGAR EL TEXTO
// ---------------------------------------------------------
$texto_reading = null;
if ($seccion['habilidad'] === 'Reading') {
    if (isset($textos[$seccion['nivel']])) {
        $texto_reading = $textos[$seccion['nivel']];
    } else {
        $texto_reading = ['titulo' => 'Texto no disponible', 'texto' => 'Error al cargar el texto.'];
    }
}
// ---------------------------------------------------------
// 9. DETERMINAR SI ES LA ÚLTIMA SECCIÓN
// ---------------------------------------------------------
$es_ultima = ($seccion_actual === $total_secciones);

// ---------------------------------------------------------
// 10. RECUPERAR RESPUESTAS YA DADAS EN ESTA SECCIÓN (si el usuario regresó)
// ---------------------------------------------------------
$respuestas_previas = $_SESSION['respuestas'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examen de Inglés - Sección <?php echo $seccion_actual; ?> de <?php echo $total_secciones; ?></title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📝 Examen de Inglés</h1>
            <p class="datos-usuario">
                <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong> 
                (<?php echo htmlspecialchars($_SESSION['email']); ?>)
            </p>
            <p class="progreso">
                Sección <?php echo $seccion_actual; ?> de <?php echo $total_secciones; ?>
            </p>
        </header>

        <main>
            <?php if ($texto_reading !== null): ?>
                <section class="texto-reading">
                    <h3><?php echo htmlspecialchars($texto_reading['titulo']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($texto_reading['texto'])); ?></p>
                </section>
            <?php endif; ?>
            
                        <?php if ($seccion['habilidad'] === 'Listening'): ?>
                <section class="audio-listening">
                    <h3>🎧 Escucha el audio con atención</h3>
                    <audio controls>
                        <source src="audios/listening_<?php echo strtolower($seccion['nivel']); ?>.mp3" type="audio/mpeg">
                        Tu navegador no soporta el elemento de audio.
                    </audio>
                    <p class="instruccion-audio">Puedes escuchar el audio las veces que necesites antes de responder.</p>
                </section>
            <?php endif; ?>

            <form action="examen.php?sec=<?php echo $es_ultima ? 'fin' : ($seccion_actual + 1); ?>" method="POST" class="form-examen">
                
                <?php foreach ($reactivos_seccion as $reactivo): ?>
                    <div class="reactivo">
                        <p class="reactivo-pregunta">
                            <?php echo htmlspecialchars($reactivo['pregunta']); ?>
                        </p>

                        <div class="opciones">
                            <?php foreach ($reactivo['opciones'] as $letra => $texto_opcion): ?>
                                <label class="opcion">
                                    <input type="radio" 
                                           name="respuestas[<?php echo $reactivo['id']; ?>]" 
                                           value="<?php echo $letra; ?>"
                                           <?php 
                                           // Si ya había respondido esta pregunta antes, marcarla
                                           if (isset($respuestas_previas[$reactivo['id']]) && $respuestas_previas[$reactivo['id']] === $letra) {
                                               echo 'checked';
                                           }
                                           ?>
                                           required>
                                    <span class="opcion-letra"><?php echo $letra; ?>.</span>
                                    <span class="opcion-texto"><?php echo htmlspecialchars($texto_opcion); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="acciones">
                    <?php if ($es_ultima): ?>
                        <button type="submit" formaction="procesar.php" class="btn-enviar">
                            ✅ Enviar respuestas finales
                        </button>
                        <p class="advertencia">⚠️ Esta es la última sección. Al enviar, no podrás modificar tus respuestas.</p>
                    <?php else: ?>
                        <button type="submit" class="btn-siguiente">
                            Siguiente sección →
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </main>

        <footer>
            <p>© 2026 - Proyecto académico de evaluación lingüística</p>
        </footer>
    </div>
</body>
</html>