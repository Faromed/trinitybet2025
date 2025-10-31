<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction as LocalTransaction; // Renommer pour éviter le conflit
use FedaPay\Webhook;
use App\Models\User;    
use FedaPay\Error\SignatureVerification;
use Symfony\Component\HttpFoundation\Response;

class WebhookController extends Controller
{
    /**
     * Gère les événements (Webhooks) envoyés par FedaPay.
     */
    public function handleFedaPay(Request $request)
    {
        $endpointSecret = env('FEDAPAY_WEBHOOK_SECRET');
        $payload = $request->getContent();
        $sigHeader = $request->server('HTTP_X_FEDAPAY_SIGNATURE');
        
        if (!$sigHeader) {
            return response()->json(['error' => 'Signature manquante.'], Response::HTTP_BAD_REQUEST);
        }

        try {
            // 1. VÉRIFICATION DE LA SIGNATURE (Sécurité)
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
            
        } catch (\UnexpectedValueException $e) {
            // Mauvais format de payload
            return response()->json(['error' => 'Payload invalide.'], Response::HTTP_BAD_REQUEST);
        } catch (SignatureVerification $e) {
            // Signature invalide - REJETÉ !
            return response()->json(['error' => 'Signature invalide.'], Response::HTTP_BAD_REQUEST);
        }

        // 2. TRAITEMENT DE L'ÉVÉNEMENT
        // Nous nous concentrons sur les changements de statut de transaction.
        switch ($event->name) {
            case 'transaction.approved':
            // case 'transaction.updated': // Si le statut final est 'approved'

                $fedapayTx = $event->resource;
                
                // VÉRIFIER SI LA TRANSACTION N'EXISTE PAS DÉJÀ (Idempotence)
                $localTx = LocalTransaction::where('fedapay_id', $fedapayTx->id)->first();

                // Si la transaction n'existe pas, nous la CRÉONS MAINTENANT
                if (!$localTx) {
                    
                    // --- Extraction des données de la description ---
                    $description = $fedapayTx->description;
                    
                    // Utiliser le type (Manuel ou Auto) pour la logique de statut
                    $isManual = (strpos($description, 'Type:MANUAL') !== false); 

                    // Définition du statut initial après paiement réussi
                    if ($isManual) {
                        // Admin doit intervenir pour recharger/payer
                        $initialStatus = 'pending'; 
                    } else {
                        // Le système doit tenter la recharge API immédiatement
                        $initialStatus = 'pending_api_recharge'; 
                    }
                    
                    // Extraction des autres données (userId, targetXbetId)
                    preg_match('/User:(\d+)/', $description, $userMatch);
                    preg_match('/1XBET:(\w+)/', $description, $xbetMatch);
                    $userId = $userMatch[1] ?? null;
                    $targetXbetId = $xbetMatch[1] ?? 'INCONNU';


                    if ($userId) {
                        // 🚀 CRÉATION DE LA TRANSACTION LOCALE (Statut: Pending recharge/Admin)
                        $newTx = LocalTransaction::create([
                            'user_id' => (int) $userId,
                            'fedapay_id' => $fedapayTx->id,
                            'type' => 'deposit',
                            'method' => $fedapayTx->mode, // Ex: mtn_benin
                            'amount' => $fedapayTx->amount,
                            'status' => $initialStatus, // Utilisation du statut défini ci-dessus
                            'target_xbet_id' => $targetXbetId,
                            'admin_note' => 'Paiement FedaPay approuvé.'
                        ]);
                        
                        // --- Si Automatique, Tenter la Recharge 1XBet Immédiatement ---
                        if (!$isManual) {
                            // TODO: APPEL RÉEL À L'API 1XBET ICI (dans un Job ou directement)
                            // Si succès: $newTx->update(['status' => 'completed']);
                            // Si échec: $newTx->update(['status' => 'failed', 'admin_note' => 'Échec API 1Xbet, nécessite vérification Admin.']);
                        }
                    }
                }
                break;
                
            // case 'customer.created':
            // ... autres événements ...
        }

        // 3. Réponse rapide (Code 200)
        return response()->json(['message' => 'Webhook reçu et traité.'], Response::HTTP_OK);
    }
}