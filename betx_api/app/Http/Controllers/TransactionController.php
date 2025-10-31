<?php


namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Services\Cashdesk\CashdeskApiClient; // Pour l'API 1Xbet
use Illuminate\Support\Facades\DB;
// use Fedapay\Fedapay; // Supposons que ceci est votre SDK Fedapay

class TransactionController extends Controller
{
    protected $xbetClient;

    public function __construct(CashdeskApiClient $xbetClient)
    {
        $this->xbetClient = $xbetClient;
    }

    /**
     * Initialise la transaction et le paiement Fedapay.
     */
    public function initiateDeposit(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'amount' => 'required|numeric|min:100', // Montant minimum
            'target_xbet_id' => 'required|string|min:5',
            'deposit_type' => 'required|in:auto,manual',
        ]);
        
        $amount = $request->amount;
        $targetXbetId = $request->target_xbet_id;
        $method = $request->deposit_type;

        try {
            // 1. Créer la transaction en PENDING
            $transaction = $user->transactions()->create([
                'type' => 'deposit',
                'method' => $method,
                'amount' => $amount,
                'target_xbet_id' => $targetXbetId,
                'status' => 'pending',
            ]);

            if ($method === 'manual') {
                // Pour le dépôt manuel, on informe l'utilisateur du statut
                return response()->json([
                    'message' => 'Dépôt manuel initié. Veuillez procéder au paiement.',
                    'transaction_id' => $transaction->id,
                    // Ici, vous redirigeriez vers une page d'instructions de paiement manuel (ex: Mobile Money)
                ]);
            }

            // --- Logique de Dépôt Automatique (Fedapay) ---
            
            // 2. Initialisation du paiement Fedapay (via leur API/SDK)
            // L'intégration réelle dépend des exigences de Fedapay. Ici, un exemple conceptuel.
            
            // $fedapayCharge = Fedapay::Charge->create([
            //     'amount' => $amount,
            //     'currency' => 'XOF', // ou devise appropriée
            //     'description' => "Recharge 1Xbet ID: {$targetXbetId}",
            //     'callback_url' => route('fedapay.webhook'), // Le lien de retour pour la confirmation
            //     'metadata' => ['transaction_id' => $transaction->id],
            // ]);
            
            // $paymentUrl = $fedapayCharge->url; // URL de redirection pour le paiement
            
            // Pour l'exemple, supposons que nous retournons l'URL de paiement ou les infos pour la modal
            return response()->json([
                'message' => 'Paiement Fedapay initié.',
                'transaction_id' => $transaction->id,
                'payment_url' => 'https://fedapay.com/checkout?ref=' . $transaction->id, // URL réelle
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de l\'initialisation du dépôt.', 'details' => $e->getMessage()], 500);
        }
    }
    
    // ... Autres méthodes

    /**
     * Reçoit le webhook de Fedapay et exécute la recharge 1Xbet.
     */
    public function handleFedapayWebhook(Request $request)
    {
        // 1. Vérification de la signature du webhook (TRÈS IMPORTANT pour la sécurité)
        // Vous devez utiliser la clé secrète de webhook Fedapay pour valider que la requête est légitime.
        // if (! $this->verifyFedapaySignature($request)) {
        //     return response()->json(['error' => 'Signature invalide.'], 403);
        // }
        
        $event = $request->json('event');
        $data = $request->json('data');

        // On ne traite que les événements de paiement réussi
        if ($event !== 'charge.completed' || $data['status'] !== 'completed') {
            return response()->json(['message' => 'Événement non pertinent ou paiement non complété.'], 200);
        }

        $transactionId = $data['metadata']['transaction_id'] ?? null;
        $fedapayRef = $data['reference'] ?? 'N/A';
        
        if (! $transactionId) {
            return response()->json(['error' => 'ID de transaction manquant.'], 400);
        }

        $transaction = Transaction::find($transactionId);

        if (!$transaction || $transaction->status !== 'pending' || $transaction->method !== 'auto') {
            return response()->json(['message' => 'Transaction déjà traitée ou non applicable.'], 200);
        }
        
        // --- Début du Traitement de la Recharge 1Xbet ---
        
        try {
            DB::beginTransaction();
            
            // 2. Appel à l'API 1Xbet via CashdeskApiClient
            // Les ID 1Xbet sont souvent numériques, assurons-nous du type.
            $userId = (int) $transaction->target_xbet_id;
            $summa = (float) $transaction->amount;
            $lng = 'fr'; // Langue
            
            $response = $this->xbetClient->addDeposit($userId, $summa, $lng);

            if ($response->isSuccess()) {
                // 3. Succès de la recharge 1Xbet
                $transaction->update([
                    'status' => 'completed',
                    'payment_ref' => $fedapayRef,
                    'xbet_ref' => $response->getData()['transaction_id'] ?? 'N/A',
                ]);
                
                DB::commit();
                
                // 4. Notification (Push/Email) - À implémenter
                // Mail::to($transaction->user->email)->send(new DepositSuccessMail($transaction));
                
                return response()->json(['message' => 'Dépôt 1Xbet réussi et transaction mise à jour.'], 200);
            } else {
                // 3. Échec de la recharge 1Xbet (après paiement Fedapay)
                // L'admin devra vérifier et rembourser ou corriger manuellement.
                $transaction->update([
                    'status' => 'failed', 
                    'payment_ref' => $fedapayRef,
                    'admin_note' => 'Échec API 1Xbet : ' . $response->getMessage(),
                ]);
                DB::commit();
                
                // 4. Notification d'échec
                return response()->json(['error' => 'Paiement reçu, mais échec de la recharge 1Xbet.'], 500);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            // Gérer les erreurs de serveur ou de base de données
            $transaction->update(['status' => 'failed', 'admin_note' => 'Erreur critique interne.']);
            return response()->json(['error' => 'Erreur critique lors du traitement du webhook.'], 500);
        }
    }



    /**
     * Soumet une demande de retrait.
     */
    public function requestWithdrawal(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'amount' => 'required|numeric|min:100', // Montant minimum
            'withdrawal_code' => 'required|string|max:255', // Le code de retrait 1Xbet
        ]);
        
        // Vérification de l'ID 1Xbet cible (par défaut, le sien)
        $targetXbetId = $user->xbet_id;

        $transaction = $user->transactions()->create([
            'type' => 'withdrawal',
            'method' => 'manual', // Retrait toujours manuel (traitement admin)
            'amount' => $request->amount,
            'target_xbet_id' => $targetXbetId,
            'withdrawal_code' => $request->withdrawal_code,
            'status' => 'pending', // En attente de traitement par l'admin
        ]);
        
        // Notification Admin (pour qu'il traite la demande)
        // Notification Utilisateur (demande reçue)

        return response()->json([
            'message' => 'Demande de retrait soumise. En attente de traitement par l\'administrateur.',
            'transaction' => $transaction,
        ], 201);
    }
}
