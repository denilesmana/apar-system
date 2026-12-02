<?php

namespace App\Services;

use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCode
{
    public function svg(string $content, int $size = 240): string
    {
        $style = new RendererStyle(
            size: $size,
            margin: 1,
            fill: Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(15, 23, 42)),
        );

        $svg = (new Writer(new ImageRenderer($style, new SvgImageBackEnd)))->writeString($content);

        return preg_replace('/^<\?xml.*?\?>\s*/', '', $svg);
    }
}
