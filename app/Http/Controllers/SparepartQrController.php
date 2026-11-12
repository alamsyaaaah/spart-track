<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Response;

class SparepartQrController extends Controller
{
    public function show(Sparepart $sparepart): Response
    {
        return response($this->png($sparepart), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function download(Sparepart $sparepart): Response
    {
        $filename = preg_replace(
            '/[^A-Za-z0-9._-]/',
            '_',
            $sparepart->barcode
        ).'.png';

        return response($this->png($sparepart), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function png(Sparepart $sparepart): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'outputBase64' => false,
            'scale' => 10,
            'quietzoneSize' => 4,
        ]);

        $png = (new QRCode($options))->render($sparepart->barcode);

        if (! is_string($png)) {
            throw new \RuntimeException('QR Code gagal dirender sebagai PNG.');
        }

        return $png;
    }
}
