<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StripePaymentService;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    protected $stripePaymentService;

    public function __construct(StripePaymentService $stripePaymentService)
    {
        $this->stripePaymentService = $stripePaymentService;
    }

    /**
     * Handle Stripe webhook
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('stripe-signature');

        if (!$signature) {
            Log::error('Missing Stripe signature header');
            return response('Missing signature', 400);
        }

        $result = $this->stripePaymentService->handleWebhook($payload, $signature);

        if ($result['success']) {
            return response('Webhook handled', 200);
        }

        return response('Webhook error: ' . ($result['error'] ?? 'Unknown error'), 400);
    }
}
