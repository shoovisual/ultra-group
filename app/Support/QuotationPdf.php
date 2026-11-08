<?php

namespace App\Support;

use App\Models\QuoteRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class QuotationPdf
{
    /** Build the quotation and return it so the browser can preview it. */
    public static function stream(QuoteRequest $quote): Response
    {
        $quote->loadMissing('items');

        $fontDirectory = storage_path('fonts');

        if (! is_dir($fontDirectory)) {
            mkdir($fontDirectory, 0755, true);
        }

        return Pdf::loadView('quotation-document', [
            'quote' => $quote,
            'logoSrc' => self::logoPath(),
        ])
            ->setPaper('a4', 'portrait')
            ->stream('Quotation '.$quote->reference.'.pdf');
    }

    /**
     * DomPDF ignores CSS classes inside an SVG, so the logo is written
     * with the same fills as attributes before it is embedded.
     */
    private static function logoPath(): ?string
    {
        $source = public_path('images/main-logo.svg');

        if (! is_file($source)) {
            return null;
        }

        $svg = file_get_contents($source);
        $svg = preg_replace('/<style\b[^>]*>.*?<\/style>/s', '', $svg) ?? $svg;
        $svg = str_replace(
            ['class="cls-1"', 'class="cls-2"', 'class="cls-3"'],
            ['fill="#fdb900"', 'fill="#231f20"', 'fill="#fc8200"'],
            $svg
        );

        $directory = storage_path('app/quotation-pdf');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $path = $directory.DIRECTORY_SEPARATOR.'logo.svg';
        file_put_contents($path, $svg);

        return str_replace('\\', '/', $path);
    }
}
