<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use App\Mail\FormDataMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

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

    public function handleForm(Request $request)
    {
    $userEmail = $request->email;   // email coming from React form
    $message   = $request->message; // message coming from React form
    // $userEmail="geosafe4@gmail.com";
    // $message="Just testing";
    // send mail
    Mail::to($userEmail)->send(new FormDataMail($message));

    return response()->json(['success' => true, 'message' => 'Email sent successfully!']);
    }
}
