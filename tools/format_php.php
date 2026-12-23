<?php
declare(strict_types=1);

if ($argc < 2) {
    fwrite(STDERR, "Usage: php format_php.php file.php\n");
    exit(1);
}

$path = $argv[1];
$source = file_get_contents($path);
$tokens = token_get_all($source);
$output = '';
$indent = 0;
$atLineStart = true;

foreach ($tokens as $token) {
    $text = is_array($token) ? $token[1] : $token;
    $type = is_array($token) ? $token[0] : null;

    if ($type === T_OPEN_TAG) {
        $output .= "<?php\n";
        $atLineStart = true;
        continue;
    }
    if ($type === T_CLOSE_TAG) {
        $output = rtrim($output) . "\n?>\n";
        $atLineStart = true;
        continue;
    }
    if ($type === T_INLINE_HTML) {
        $output .= $text;
        $atLineStart = str_ends_with($text, "\n");
        continue;
    }
    if ($type === T_WHITESPACE) {
        if (str_contains($text, "\n")) {
            $output .= "\n";
            $atLineStart = true;
        } elseif (!$atLineStart) {
            $output .= ' ';
        }
        continue;
    }

    if ($text === '{') {
        $output = rtrim($output) . " {\n";
        $indent++;
        $atLineStart = true;
        continue;
    }
    if ($text === '}') {
        $indent = max(0, $indent - 1);
        $output = rtrim($output) . "\n" . str_repeat('    ', $indent) . "}\n";
        $atLineStart = true;
        continue;
    }
    if ($text === ';') {
        $output = rtrim($output) . ";\n";
        $atLineStart = true;
        continue;
    }

    if ($atLineStart && $text !== "\n") {
        $output .= str_repeat('    ', $indent);
        $atLineStart = false;
    }
    $output .= $text;
}

file_put_contents($path, preg_replace("/\n{3,}/", "\n\n", $output));
