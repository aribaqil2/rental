<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransCallbackController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payment = $midtrans->handleCallback($request->all());

        return response()->json(['ok' => $payment !== null], $payment ? 200 : 403);
    }
}
