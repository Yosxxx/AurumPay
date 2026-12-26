<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\HtmlString;

class QrCodeService
{
    public function svg(string $text, int $size = 200): HtmlString
    {
        $renderer = new ImageRenderer(new RendererStyle($size, 0), new SvgImageBackEnd);
        $svg = (new Writer($renderer))->writeString($text);

        // The XML header is only valid in a separate file, not inside a page.
        return new HtmlString(substr($svg, strpos($svg, '<svg')));
    }
}
