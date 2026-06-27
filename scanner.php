<?php

$directory = __DIR__; // Diretório raiz do sistema
$patterns = [
    'eval' => '/eval\s*\(/i',
    'base64_decode' => '/base64_decode\s*\(\s*.+?\)/i',
    'exec' => '/exec\s*\(/i',
    'system' => '/system\s*\(/i',
    'shell_exec' => '/shell_exec\s*\(/i',
    'passthru' => '/passthru\s*\(/i',
    'assert' => '/assert\s*\(/i',
    'fopen' => '/fopen\s*\(.*("|\'|)(w|a|x|c)(b)?("|\'|)/i',
    'php_input' => '/php:\/\/input/i',
    'chmod' => '/chmod\s*\(/i',
];

function scanDirectory($dir, $patterns)
{
    $results = [];

    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && in_array($file->getExtension(), ['php'])) {
            $content = file($file->getRealPath());
            foreach ($content as $lineNumber => $lineContent) {
                foreach ($patterns as $patternName => $pattern) {
                    if (preg_match($pattern, $lineContent)) {
                        $results[] = [
                            'file' => $file->getRealPath(),
                            'line' => $lineNumber + 1,
                            'pattern' => $patternName,
                            'content' => trim($lineContent)
                        ];
                    }
                }
            }
        }
    }

    return $results;
}

$results = scanDirectory($directory, $patterns);

echo "<h2>🔍 Resultado do Scanner Completo:</h2>";

if (empty($results)) {
    echo "<p style='color:green;'>Nenhum padrão suspeito encontrado.</p>";
} else {
    echo "<ul>";
    foreach ($results as $item) {
        echo "<li>";
        echo "<strong>Arquivo:</strong> {$item['file']}<br>";
        echo "<strong>Linha:</strong> {$item['line']}<br>";
        echo "<strong>Padrão:</strong> {$item['pattern']}<br>";
        echo "<strong>Trecho:</strong> <code>{$item['content']}</code>";
        echo "</li><br>";
    }
    echo "</ul>";
}
