<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;

class QRController extends Controller
{
        public function generateQrCode()
    {
        $formUrl = 'https://your-frontend-app.com/form/unique-token-123';

    $result = Builder::create()
        ->data($formUrl)
        ->size(250)
        ->build();

    $qrCode = base64_encode($result->getString());

    return response()->json([
        'url' => $formUrl,
        'qr_code' => 'data:image/png;base64,' . $qrCode,
    ]);
    }
}
