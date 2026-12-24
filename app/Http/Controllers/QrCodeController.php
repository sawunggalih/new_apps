<?php

namespace App\Http\Controllers;

use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QrCodeController extends Controller
{
    public function index(): View
    {
        return view('qr-code.index');
    }

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:1000'],
        ]);

        if (strlen($validated['text']) > 1200) {
            throw ValidationException::withMessages([
                'text' => 'Tulisan terlalu panjang untuk QR Code dengan koreksi error level H.',
            ]);
        }

        $qrCode = new QrCode(
            data: $validated['text'],
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 600,
            margin: 32,
            minimumVersion: 5,
        );

        $logo = new Logo(
            path: public_path('images/jakpro-logo.png'),
            resizeToWidth: 180,
            punchoutBackground: true,
        );

        $result = (new PngWriter)->write($qrCode, $logo);

        return response()->json([
            'image' => $result->getDataUri(),
            'filename' => 'jakpro-qr-code.png',
            'error_correction_level' => 'H',
        ]);
    }
}
