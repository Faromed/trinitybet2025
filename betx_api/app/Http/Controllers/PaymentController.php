<?php

namespace App\Http\Controllers;

use App\Services\FedaPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $fedapayService;

    public function __construct(FedaPayService $fedapayService)
    {
        $this->fedapayService = $fedapayService;
    }

    /**
     * Initialise le paiement FedaPay SANS créer de transaction locale.
     */
    public function initiateDeposit(Request $request)
    {
        $user = Auth::user();

        // 1. Validation des données
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'method' => 'required|string',
            'target_xbet_id' => 'required|string', // ID 1XBET à stocker
            'redirect_route' => 'required|string',
        ]);

        $amount = (int) $request->amount;

        try {
            // L'information la plus critique (ID 1XBET) doit être transmise soit au Webhook,
            // soit stockée dans la description FedaPay.
            
            // CONSEIL: Utilisez l'ID de l'utilisateur et l'ID 1XBET dans la description FedaPay
            $isManual = ($request->method === 'manual'); // Assurez-vous que le champ 'method' est envoyé
            $description = "Dépôt pour User:{$user->id} | 1XBET:{$request->target_xbet_id} | Type:".($isManual ? 'MANUAL' : 'AUTO');

            // La route de retour doit être celle du frontend
            $fullRedirectUrl = config('app.frontend_url') . $request->redirect_route;

            // 2. Appel au service FedaPay pour obtenir l'URL de redirection
            $redirectUrl = $this->fedapayService->createAndGetRedirectUrl(
                $user, 
                $amount, 
                $fullRedirectUrl, 
                $description // Passe la description complète
            );

            // 3. Réponse pour la redirection
            return response()->json([
                'success' => true,
                'redirect_url' => $redirectUrl,
                'message' => 'Redirection vers FedaPay initiée.'
            ], 200);

        } catch (\Exception $e) {
            Log::error("FedaPay Error: " . $e->getMessage(), ['user_id' => $user->id]);

            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de l\'initialisation du paiement: ' . $e->getMessage()
            ], 500);
        }
    }
}