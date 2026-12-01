<?php

declare(strict_types=1);

$file = $argv[1] ?? '';
$minimum = filter_var($argv[2] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 100],
]);

if ($minimum === false || !is_file($file)) {
    fwrite(STDERR, "Se requiere el reporte Clover y un umbral entero entre 1 y 100.\n");
    exit(2);
}

$report = simplexml_load_file($file, SimpleXMLElement::class, LIBXML_NONET);
$metrics = $report === false ? null : $report->project->metrics;
$lines = (int) ($metrics['statements'] ?? 0);
$covered = (int) ($metrics['coveredstatements'] ?? -1);

if ($lines <= 0 || $covered < 0 || $covered > $lines) {
    fwrite(STDERR, "Clover no contiene métricas de cobertura válidas.\n");
    exit(2);
}

printf("Cobertura de líneas: %.2f%% (%d/%d). Mínimo: %d%%.\n", 100 * $covered / $lines, $covered, $lines, $minimum);

if (100 * $covered < $minimum * $lines) {
    fwrite(STDERR, "La cobertura de líneas está por debajo del umbral.\n");
    exit(1);
}
