<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{

    
    /**
     * Récupère toutes les demandes en attente (retraits et dépôts manuels).
     */
    public function getPendingTransactions()
    {
        $pendingTransactions = Transaction::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($pendingTransactions);
    }


    /**
     * Récupère tous les utilisateurs.
     */
    public function getUsers()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        // Optionnel : Retirer les mots de passe avant l'envoi
        return response()->json($users->makeHidden('password', 'remember_token'));
    }

    /**
     * Traite l'approbation d'une transaction manuelle (dépôt ou retrait).
     */
    public function approveTransaction(Request $request, $transactionId)
    {
        $transaction = Transaction::findOrFail($transactionId);

        if ($transaction->status !== 'pending') {
            return response()->json(['error' => 'Cette transaction n\'est pas en attente.'], 400);
        }

        try {
            DB::beginTransaction();
            
            // 1. Logique spécifique pour les DÉPÔTS MANUELS (Auto-recharge 1Xbet)
            if ($transaction->type === 'deposit' && $transaction->method === 'manual') {
                
                // *OPTIONNEL : AJOUTER UNE NOTE SI L'ADMIN DOIT LA FOURNIR*
                $xbetRef = $request->input('xbet_ref', 'Manuel_'.time());
                $transaction->xbet_ref = $xbetRef;
            }
            
            // 2. Logique spécifique pour les RETRAITS (Marquer comme effectué)
            // L'Admin a traité le retrait de son côté (ex: virement mobile money) et confirme.
            if ($transaction->type === 'withdrawal') {
                // Rien à faire côté API 1Xbet, car l'API Cashdesk a déjà fourni le code de retrait (withdrawal_code)
                // L'admin confirme simplement qu'il a payé l'utilisateur.
            }

            // 3. Mise à jour finale du statut
            $transaction->update(['status' => 'completed', 'admin_note' => $request->input('admin_note', 'Approuvée par Admin.')]);
            
            // TODO: Envoyer une notification à l'utilisateur
            
            DB::commit();
            return response()->json(['message' => 'Transaction approuvée et finalisée.'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Erreur critique lors de l\'approbation.', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Traite le rejet/annulation d'une transaction.
     */
    public function rejectTransaction(Request $request, $transactionId)
    {
        $request->validate([
            'reason' => 'required|string|min:10', // Exiger une raison pour le rejet
        ]);
        
        $transaction = Transaction::findOrFail($transactionId);

        if ($transaction->status !== 'pending') {
            return response()->json(['error' => 'Cette transaction n\'est pas en attente.'], 400);
        }
        
        // 1. Mise à jour du statut
        $transaction->update([
            'status' => 'cancelled', // ou 'failed' selon votre convention
            'admin_note' => 'Rejetée : ' . $request->reason
        ]);
        
        // TODO: Envoyer une notification à l'utilisateur avec la raison du rejet
        
        return response()->json(['message' => 'Transaction rejetée/annulée.'], 200);
    }
}