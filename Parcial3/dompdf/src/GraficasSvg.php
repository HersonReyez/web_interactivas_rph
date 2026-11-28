<?php

declare(strict_types=1);

/**
 * Gráfica 1: Barras verticales con el promedio de calificación por grupo.
 */
function svgBarrasPorGrupo(array $grupos): string
{
    $width = 500;
    $height = 210;
    $baseY = 175;
    $escala = 1.4; // 100 puntos = 140px

    $svg = "<svg width='{$width}' height='{$height}' xmlns='http://www.w3.org/2000/svg'>";

    // Líneas guía horizontales (0 a 100)
    foreach ([0, 25, 50, 75, 100] as $marca) {
        $y = $baseY - ($marca * $escala);
        $svg .= "<line x1='40' y1='{$y}' x2='485' y2='{$y}' stroke='#e2e8f0' stroke-width='1'/>";
        $svg .= "<text x='32' y='" . ($y + 3) . "' font-size='9' fill='#64748b' text-anchor='end'>{$marca}</text>";
    }

    $paleta = ['#2563eb', '#0d9488', '#4f46e5', '#0284c7', '#7c3aed', '#059669'];
    $anchoBarra = 42;
    $separacion = 72;
    $i = 0;

    foreach ($grupos as $nombre => $datos) {
        $promedio = round($datos['suma_calif'] / $datos['conteo'], 1);
        $altoBarra = $promedio * $escala;
        $x = 55 + ($i * $separacion);
        $y = $baseY - $altoBarra;
        $color = $paleta[$i % count($paleta)];
        $centroX = $x + ($anchoBarra / 2);

        $svg .= "<rect x='{$x}' y='{$y}' width='{$anchoBarra}' height='{$altoBarra}' rx='4' fill='{$color}'/>";
        $svg .= "<text x='{$centroX}' y='" . ($y - 5) . "' font-size='10' font-weight='bold' fill='#0f172a' text-anchor='middle'>{$promedio}</text>";
        $svg .= "<text x='{$centroX}' y='" . ($baseY + 16) . "' font-size='10' fill='#334155' text-anchor='middle'>{$nombre}</text>";
        $i++;
    }

    $svg .= '</svg>';
    return $svg;
}

/**
 * Gráfica 2: Barras horizontales de distribución por nivel de calificación.
 */
function svgDistribucionRangos(array $rangos, int $total): string
{
    $width = 500;
    $height = 185;
    $paleta = ['#10b981', '#3b82f6', '#f59e0b', '#ef4444'];
    $maxAncho = 250;
    $i = 0;

    $svg = "<svg width='{$width}' height='{$height}' xmlns='http://www.w3.org/2000/svg'>";

    foreach ($rangos as $etiqueta => $cantidad) {
        $y = 18 + ($i * 42);
        $porcentaje = $total > 0 ? round(($cantidad / $total) * 100, 1) : 0;
        $anchoBarra = ($porcentaje / 100) * $maxAncho;
        $color = $paleta[$i % count($paleta)];

        $svg .= "<text x='8' y='" . ($y + 14) . "' font-size='10' fill='#334155'>{$etiqueta}</text>";
        $svg .= "<rect x='150' y='{$y}' width='{$maxAncho}' height='20' rx='4' fill='#f1f5f9'/>";
        $svg .= "<rect x='150' y='{$y}' width='{$anchoBarra}' height='20' rx='4' fill='{$color}'/>";
        $svg .= "<text x='410' y='" . ($y + 14) . "' font-size='10' font-weight='bold' fill='#0f172a'>{$cantidad} ({$porcentaje}%)</text>";
        $i++;
    }

    $svg .= '</svg>';
    return $svg;
}

/**
 * Gráfica 3: Gráfica de dona con el estado de asistencia del alumnado.
 */
function svgDonaAsistencia(array $nivelesAsistencia, int $total): string
{
    $width = 500;
    $height = 175;
    $cx = 95;
    $cy = 88;
    $radio = 68;
    $paleta = ['#0d9488', '#3b82f6', '#ef4444'];

    $svg = "<svg width='{$width}' height='{$height}' xmlns='http://www.w3.org/2000/svg'>";

    $anguloInicio = -M_PI / 2;
    $i = 0;

    foreach ($nivelesAsistencia as $etiqueta => $cantidad) {
        $color = $paleta[$i % count($paleta)];
        $fraccion = $total > 0 ? ($cantidad / $total) : 0;

        if ($fraccion > 0) {
            if ($fraccion >= 0.9999) {
                $svg .= "<circle cx='{$cx}' cy='{$cy}' r='{$radio}' fill='{$color}'/>";
            } else {
                $anguloFin = $anguloInicio + ($fraccion * 2 * M_PI);
                $x1 = round($cx + $radio * cos($anguloInicio), 2);
                $y1 = round($cy + $radio * sin($anguloInicio), 2);
                $x2 = round($cx + $radio * cos($anguloFin), 2);
                $y2 = round($cy + $radio * sin($anguloFin), 2);
                $largeArc = ($fraccion > 0.5) ? 1 : 0;

                $svg .= "<path d='M {$cx} {$cy} L {$x1} {$y1} A {$radio} {$radio} 0 {$largeArc} 1 {$x2} {$y2} Z' fill='{$color}'/>";
                $anguloInicio = $anguloFin;
            }
        }

        // Leyenda a la derecha
        $leyendaY = 38 + ($i * 38);
        $porcentaje = $total > 0 ? round($fraccion * 100, 1) : 0;
        $svg .= "<rect x='200' y='{$leyendaY}' width='14' height='14' rx='3' fill='{$color}'/>";
        $svg .= "<text x='222' y='" . ($leyendaY + 11) . "' font-size='10' fill='#334155'>{$etiqueta}: <tspan font-weight='bold' fill='#0f172a'>{$cantidad} alumnos ({$porcentaje}%)</tspan></text>";
        $i++;
    }

    // Centro blanco para convertir el pastel en dona
    $svg .= "<circle cx='{$cx}' cy='{$cy}' r='38' fill='#ffffff'/>";
    $svg .= "<text x='{$cx}' y='" . ($cy - 2) . "' font-size='14' font-weight='bold' fill='#0f172a' text-anchor='middle'>{$total}</text>";
    $svg .= "<text x='{$cx}' y='" . ($cy + 12) . "' font-size='8' fill='#64748b' text-anchor='middle'>ALUMNOS</text>";

    $svg .= '</svg>';
    return $svg;
}