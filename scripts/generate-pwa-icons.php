<?php

$outDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'pwa';
if (!is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

function inTriangle(int $x, int $y, array $a, array $b, array $c): bool
{
    $sign = static function (array $p1, array $p2, array $p3): float {
        return ($p1[0] - $p3[0]) * ($p2[1] - $p3[1]) - ($p2[0] - $p3[0]) * ($p1[1] - $p3[1]);
    };
    $d1 = $sign([$x, $y], $a, $b);
    $d2 = $sign([$x, $y], $b, $c);
    $d3 = $sign([$x, $y], $c, $a);
    $hasNeg = $d1 < 0 || $d2 < 0 || $d3 < 0;
    $hasPos = $d1 > 0 || $d2 > 0 || $d3 > 0;

    return !($hasNeg && $hasPos);
}

function makeIcon(int $size, bool $maskable, string $path): void
{
    $im = imagecreatetruecolor($size, $size);
    imagesavealpha($im, true);

    for ($y = 0; $y < $size; $y++) {
        for ($x = 0; $x < $size; $x++) {
            $nx = $x / max($size - 1, 1);
            $ny = $y / max($size - 1, 1);
            $r = (int) (26 + (99 - 26) * $nx);
            $g = (int) (26 + (102 - 26) * (1 - $ny));
            $b = (int) (46 + (241 - 46) * $nx);
            imagesetpixel($im, $x, $y, imagecolorallocate($im, $r, $g, $b));
        }
    }

    $margin = (int) ($size * ($maskable ? 0.12 : 0.08));
    $peak = [(int) ($size / 2), $margin + (int) ($size * 0.16)];
    $left = [$margin + (int) ($size * 0.08), $size - $margin];
    $right = [$size - $margin - (int) ($size * 0.08), $size - $margin];
    $snowL = [(int) ($size / 2 - $size * 0.05), $margin + (int) ($size * 0.28)];
    $snowR = [(int) ($size / 2 + $size * 0.08), $margin + (int) ($size * 0.32)];

    $mountain = imagecolorallocate($im, 236, 240, 255);
    $snow = imagecolorallocate($im, 255, 255, 255);
    imagefilledpolygon($im, [$peak[0], $peak[1], $left[0], $left[1], $right[0], $right[1]], $mountain);
    imagefilledpolygon($im, [$peak[0], $peak[1], $snowL[0], $snowL[1], $snowR[0], $snowR[1]], $snow);

    imagepng($im, $path);
    imagedestroy($im);
}

makeIcon(192, false, $outDir . DIRECTORY_SEPARATOR . 'icon-192.png');
makeIcon(512, false, $outDir . DIRECTORY_SEPARATOR . 'icon-512.png');
makeIcon(192, true, $outDir . DIRECTORY_SEPARATOR . 'icon-192-maskable.png');
makeIcon(512, true, $outDir . DIRECTORY_SEPARATOR . 'icon-512-maskable.png');

echo "PWA icons generated in {$outDir}\n";
