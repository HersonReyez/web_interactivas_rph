<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/GraficasSvg.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Cargar datos desde data.json
$rutaJson = __DIR__ . '/data.json';
if (!file_exists($rutaJson)) {
    http_response_code(404);
    exit('Error: No se encontró el archivo data.json');
}

$contenido = json_decode(file_get_contents($rutaJson), true);
$titulo = $contenido['titulo'] ?? 'Reporte Académico';
$unidad = $contenido['unidad'] ?? 'puntos';
$alumnos = $contenido['puntos'] ?? [];
$totalAlumnos = count($alumnos);

if ($totalAlumnos === 0) {
    exit('El archivo data.json no contiene registros.');
}

// 2. Procesar métricas
$sumaCalif = 0.0;
$sumaAsist = 0.0;
$tareasEntregadas = 0;
$tareasTotales = 0;
$generos = ['F' => 0, 'M' => 0];
$grupos = [];

$rangosCalif = [
    'Excelente (90-100)' => 0,
    'Bueno (80-89)'      => 0,
    'Regular (70-79)'    => 0,
    'Suficiente (60-69)' => 0,
];

$nivelesAsistencia = [
    'Óptima (90% - 100%)'  => 0,
    'Regular (60% - 89%)'  => 0,
    'Crítica (< 60%)'      => 0,
];

$alumnosEnRiesgo = [];

foreach ($alumnos as $alumno) {
    $calif = (float) $alumno['total'];
    $asist = (float) $alumno['asistencia'];
    $grupo = $alumno['categoria'];
    $gen   = $alumno['genero'];

    $sumaCalif += $calif;
    $sumaAsist += $asist;
    $tareasEntregadas += (int) $alumno['tareas_entregadas'];
    $tareasTotales    += (int) $alumno['tareas_totales'];

    if (isset($generos[$gen])) {
        $generos[$gen]++;
    }

    if (!isset($grupos[$grupo])) {
        $grupos[$grupo] = ['suma_calif' => 0.0, 'conteo' => 0];
    }
    $grupos[$grupo]['suma_calif'] += $calif;
    $grupos[$grupo]['conteo']++;

    // Clasificación por calificación
    if ($calif >= 90) {
        $rangosCalif['Excelente (90-100)']++;
    } elseif ($calif >= 80) {
        $rangosCalif['Bueno (80-89)']++;
    } elseif ($calif >= 70) {
        $rangosCalif['Regular (70-79)']++;
    } else {
        $rangosCalif['Suficiente (60-69)']++;
    }

    // Clasificación por asistencia
    if ($asist >= 90) {
        $nivelesAsistencia['Óptima (90% - 100%)']++;
    } elseif ($asist >= 60) {
        $nivelesAsistencia['Regular (60% - 89%)']++;
    } else {
        $nivelesAsistencia['Crítica (< 60%)']++;
        $alumnosEnRiesgo[] = $alumno;
    }
}

ksort($grupos);

$promedioGeneral = round($sumaCalif / $totalAlumnos, 1);
$promedioAsistencia = round($sumaAsist / $totalAlumnos, 1);
$porcentajeTareas = $tareasTotales > 0
    ? round(($tareasEntregadas / $tareasTotales) * 100, 1)
    : 0;

// 3. Generar los SVG
$svgGrupos = svgBarrasPorGrupo($grupos);
$svgRangos = svgDistribucionRangos($rangosCalif, $totalAlumnos);
$svgAsistencia = svgDonaAsistencia($nivelesAsistencia, $totalAlumnos);

// 4. Armar HTML para Dompdf (usando tablas en lugar de flexbox/grid)
$html = '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <style>
    body {
      font-family: "DejaVu Sans", sans-serif;
      color: #1e293b;
      font-size: 11px;
      margin: 0;
    }
    .banner {
      background-color: #0f172a;
      color: #ffffff;
      padding: 16px 20px;
      border-radius: 6px;
      margin-bottom: 14px;
    }
    .banner h1 {
      margin: 0 0 4px 0;
      font-size: 16px;
    }
    .banner p {
      margin: 0;
      font-size: 10px;
      color: #cbd5e1;
    }
    table.kpis {
      width: 100%;
      border-collapse: separate;
      border-spacing: 8px 0;
      margin: 0 -8px 14px -8px;
    }
    td.kpi {
      width: 25%;
      background-color: #f8fafc;
      border: 1px solid #cbd5e1;
      border-top: 3px solid #2563eb;
      border-radius: 5px;
      padding: 10px;
      vertical-align: top;
    }
    .kpi-label {
      font-size: 8.5px;
      text-transform: uppercase;
      color: #64748b;
      margin-bottom: 4px;
    }
    .kpi-num {
      font-size: 17px;
      font-weight: bold;
      color: #0f172a;
    }
    .kpi-foot {
      font-size: 8.5px;
      color: #475569;
      margin-top: 2px;
    }
    .panel {
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 10px 14px;
      margin-bottom: 12px;
    }
    .panel h2 {
      margin: 0 0 8px 0;
      font-size: 11.5px;
      color: #0f172a;
      border-bottom: 1px solid #f1f5f9;
      padding-bottom: 4px;
    }
    .svg-wrap {
      text-align: center;
    }
    table.riesgo {
      width: 100%;
      border-collapse: collapse;
      font-size: 9.5px;
    }
    table.riesgo th {
      background-color: #1e293b;
      color: #ffffff;
      text-align: left;
      padding: 6px 8px;
    }
    table.riesgo td {
      padding: 5px 8px;
      border-bottom: 1px solid #e2e8f0;
    }
    table.riesgo tr:nth-child(even) {
      background-color: #f8fafc;
    }
    .alerta {
      background-color: #fee2e2;
      color: #991b1b;
      padding: 2px 5px;
      border-radius: 3px;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <div class="banner">
    <h1>' . htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') . '</h1>
    <p>Unidad: ' . htmlspecialchars($unidad, ENT_QUOTES, 'UTF-8') . ' · Generado: ' . date('d/m/Y H:i') . '</p>
  </div>

  <table class="kpis">
    <tr>
      <td class="kpi">
        <div class="kpi-label">Total Alumnos</div>
        <div class="kpi-num">' . $totalAlumnos . '</div>
        <div class="kpi-foot">Mujeres: ' . $generos['F'] . ' | Hombres: ' . $generos['M'] . '</div>
      </td>
      <td class="kpi" style="border-top-color: #0d9488;">
        <div class="kpi-label">Promedio General</div>
        <div class="kpi-num">' . $promedioGeneral . '</div>
        <div class="kpi-foot">Sobre 100 puntos</div>
      </td>
      <td class="kpi" style="border-top-color: #4f46e5;">
        <div class="kpi-label">Asistencia Media</div>
        <div class="kpi-num">' . $promedioAsistencia . '%</div>
        <div class="kpi-foot">' . count($grupos) . ' grupos evaluados</div>
      </td>
      <td class="kpi" style="border-top-color: #f59e0b;">
        <div class="kpi-label">Tareas Entregadas</div>
        <div class="kpi-num">' . $porcentajeTareas . '%</div>
        <div class="kpi-foot">' . $tareasEntregadas . ' de ' . $tareasTotales . ' tareas</div>
      </td>
    </tr>
  </table>

  <div class="panel">
    <h2>1. Promedio de Calificación por Grupo</h2>
    <div class="svg-wrap">' . $svgGrupos . '</div>
  </div>

  <div class="panel">
    <h2>2. Distribución por Nivel de Desempeño</h2>
    <div class="svg-wrap">' . $svgRangos . '</div>
  </div>

  <div class="panel">
    <h2>3. Clasificación por Porcentaje de Asistencia</h2>
    <div class="svg-wrap">' . $svgAsistencia . '</div>
  </div>

  <div class="panel">
    <h2>4. Alumnos en Riesgo por Baja Asistencia (&lt; 60%)</h2>
    <table class="riesgo">
      <thead>
        <tr>
          <th>Alumno</th>
          <th>Grupo</th>
          <th>Calificación</th>
          <th>Asistencia</th>
          <th>Faltas</th>
          <th>Tareas</th>
        </tr>
      </thead>
      <tbody>';

foreach ($alumnosEnRiesgo as $r) {
    $html .= '
        <tr>
          <td>' . htmlspecialchars($r['etiqueta'], ENT_QUOTES, 'UTF-8') . '</td>
          <td>' . htmlspecialchars($r['categoria'], ENT_QUOTES, 'UTF-8') . '</td>
          <td>' . $r['total'] . ' pts</td>
          <td><span class="alerta">' . $r['asistencia'] . '%</span></td>
          <td>' . $r['faltas'] . '</td>
          <td>' . $r['tareas_entregadas'] . '/' . $r['tareas_totales'] . '</td>
        </tr>';
}

$html .= '
      </tbody>
    </table>
  </div>

</body>
</html>';

// 5. Renderizar y mostrar el PDF en el navegador
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('letter', 'portrait');
$dompdf->render();

// Attachment => false abre el visor PDF en el navegador; true lo descarga directo
$dompdf->stream('dashboard_calificaciones.pdf', ['Attachment' => false]);