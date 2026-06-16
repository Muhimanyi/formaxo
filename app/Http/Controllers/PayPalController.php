<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Formation;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalController extends Controller
{
    private function getAccessToken(): string
    {
        $response = Http::withBasicAuth(
            config('paypal.client_id'),
            config('paypal.secret')
        )->asForm()->post(config('paypal.api_url') . '/v1/oauth2/token', [
            'grant_type' => 'client_credentials',
        ]);

        return $response->json('access_token');
    }

    public function testToken(): string
    {
        try {
            return $this->getAccessToken();
        } catch (\Throwable $e) {
            return 'ERREUR: ' . $e->getMessage();
        }
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
        ]);

        $formation = Formation::findOrFail($request->formation_id);
        $token = $this->getAccessToken();

        $response = Http::withToken($token)->post(
            config('paypal.api_url') . '/v2/checkout/orders',
            [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => (string) $formation->id,
                        'description' => $formation->title,
                        'amount' => [
                            'currency_code' => config('paypal.currency'),
                            'value' => number_format((float) $formation->price, 2, '.', ''),
                        ],
                    ],
                ],
            ]
        );

        if ($response->failed()) {
            Log::error('PayPal createOrder failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return response()->json(['error' => 'Impossible de créer la commande PayPal.'], 422);
        }

        return response()->json([
            'id' => $response->json('id'),
        ]);
    }

    public function captureOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'contact' => 'required|string|max:255',
        ]);

        $token = $this->getAccessToken();

        $response = Http::withToken($token)->post(
            config('paypal.api_url') . "/v2/checkout/orders/{$request->order_id}/capture",
        );

        if ($response->failed()) {
            Log::error('PayPal captureOrder failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return response()->json(['error' => 'Échec de la validation du paiement.'], 422);
        }

        $purchaseUnit = $response->json('purchase_units.0');
        $formationId = $purchaseUnit['reference_id'] ?? null;

        if (!$formationId || !($formation = Formation::find($formationId))) {
            return response()->json(['error' => 'Formation introuvable.'], 404);
        }

        ContactMessage::create([
            'name' => $request->contact,
            'email' => $request->contact . '@telegram.paiement',
            'message' => "Je viens de payer la formation : {$formation->title} ; je désire l'avoir.\n\nContact Telegram : {$request->contact}",
        ]);

        return response()->json([
            'success' => true,
            'message' => "Paiement confirmé ! Un administrateur vous contactera sous peu sur Telegram pour vous envoyer la formation.",
        ]);
    }

    public function createPlanOrder(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);
        $token = $this->getAccessToken();

        $response = Http::withToken($token)->post(
            config('paypal.api_url') . '/v2/checkout/orders',
            [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => 'plan_' . $plan->id,
                        'description' => 'Offre ' . $plan->name,
                        'amount' => [
                            'currency_code' => config('paypal.currency'),
                            'value' => number_format((float) $plan->price, 2, '.', ''),
                        ],
                    ],
                ],
            ]
        );

        if ($response->failed()) {
            Log::error('PayPal createPlanOrder failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return response()->json(['error' => 'Impossible de créer la commande PayPal.'], 422);
        }

        return response()->json([
            'id' => $response->json('id'),
        ]);
    }

    public function capturePlanOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
            'contact' => 'required|string|max:255',
        ]);

        $token = $this->getAccessToken();

        $response = Http::withToken($token)->post(
            config('paypal.api_url') . "/v2/checkout/orders/{$request->order_id}/capture",
        );

        if ($response->failed()) {
            Log::error('PayPal capturePlanOrder failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return response()->json(['error' => 'Échec de la validation du paiement.'], 422);
        }

        $purchaseUnit = $response->json('purchase_units.0');
        $refId = $purchaseUnit['reference_id'] ?? null;

        if (!$refId || !str_starts_with($refId, 'plan_')) {
            return response()->json(['error' => 'Référence introuvable.'], 404);
        }

        $planId = (int) str_replace('plan_', '', $refId);
        $plan = Plan::find($planId);

        if (!$plan) {
            return response()->json(['error' => 'Offre introuvable.'], 404);
        }

        ContactMessage::create([
            'name' => $request->contact,
            'email' => $request->contact . '@telegram.paiement',
            'message' => "Je viens de payer l'accès à l'offre {$plan->name} ; je désire intégrer le canal {$plan->name}.\n\nContact Telegram : {$request->contact}",
        ]);

        return response()->json([
            'success' => true,
            'message' => "Paiement confirmé ! Un administrateur vous contactera sous peu sur Telegram pour vous donner accès à l'offre {$plan->name}.",
        ]);
    }
}
