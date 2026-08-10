<?php
declare(strict_types=1);

/**
 * Count project source files and lines by extension.
 *
 * @return array{by_type: array<string, array{files:int, lines:int, bytes:int}>, total_files:int, total_lines:int, total_bytes:int}
 */
function project_tech_stats(string $root): array
{
    $map = [
        'php' => ['label' => 'PHP', 'ext' => ['php']],
        'css' => ['label' => 'CSS', 'ext' => ['css']],
        'js' => ['label' => 'JavaScript', 'ext' => ['js']],
        'json' => ['label' => 'JSON', 'ext' => ['json']],
        'svg' => ['label' => 'SVG', 'ext' => ['svg']],
    ];

    $byType = [];
    foreach ($map as $key => $meta) {
        $byType[$key] = [
            'label' => $meta['label'],
            'files' => 0,
            'lines' => 0,
            'bytes' => 0,
        ];
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );

    $skipDirs = ['vendor', 'node_modules', '.git'];

    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }

        $path = $file->getPathname();
        $normalized = str_replace('\\', '/', $path);
        foreach ($skipDirs as $skip) {
            if (str_contains($normalized, '/' . $skip . '/')) {
                continue 2;
            }
        }

        $ext = strtolower($file->getExtension());
        $matched = null;
        foreach ($map as $key => $meta) {
            if (in_array($ext, $meta['ext'], true)) {
                $matched = $key;
                break;
            }
        }
        if ($matched === null) {
            continue;
        }

        $contents = @file_get_contents($path);
        if ($contents === false) {
            continue;
        }

        $lines = substr_count($contents, "\n");
        if ($contents !== '' && !str_ends_with($contents, "\n")) {
            $lines += 1;
        }

        $byType[$matched]['files'] += 1;
        $byType[$matched]['lines'] += $lines;
        $byType[$matched]['bytes'] += strlen($contents);
    }

    $totalFiles = 0;
    $totalLines = 0;
    $totalBytes = 0;
    foreach ($byType as $row) {
        $totalFiles += $row['files'];
        $totalLines += $row['lines'];
        $totalBytes += $row['bytes'];
    }

    return [
        'by_type' => $byType,
        'total_files' => $totalFiles,
        'total_lines' => $totalLines,
        'total_bytes' => $totalBytes,
    ];
}

function format_bytes(int $bytes): string
{
    if ($bytes < 1024) {
        return $bytes . ' B';
    }
    if ($bytes < 1024 * 1024) {
        return round($bytes / 1024, 1) . ' KB';
    }
    return round($bytes / (1024 * 1024), 2) . ' MB';
}
