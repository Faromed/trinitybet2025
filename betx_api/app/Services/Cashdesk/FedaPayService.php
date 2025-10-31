<?php

namespace App\Services;

use FedaPay\FedaPay;
use FedaPay\Transaction;
use App\Models\User;

class FedaPayService
{
    public function __construct()
    {
        // 1. Authentification FedaPay au moment de l'initialisation du Service
        FedaPay::setApiKey(env('FEDAPAY_SECRET_KEY'));
        FedaPay::setEnvironment(env('FEDAPAY_ENVIRONMENT', 'sandbox'));
    }

    /**
     * Crée une transaction FedaPay pour le dépôt (avec redirection).
     * @param User $user
     * @param float $amount
     * @param string $redirectUrl URL de retour après paiement (devra être une route Angular)
     * @return string URL de redirection vers la page de paiement FedaPay
     * @throws \Exception
     */
    public function createAndGetRedirectUrl(User $user, float $amount, string $redirectUrl)
    {
        $transaction = Transaction::create([
            'description' => 'Dépôt pour compte 1XBet',
            'amount' => $amount,
            'currency' => ['iso' => 'XOF'],
            'callback_url' => $redirectUrl,
            // Création/Référence du client
            'customer' => [
                'firstname' => $user->firstname ?? 'Utilisateur',
                'lastname' => $user->lastname ?? 'Trinitybet',
                'email' => $user->email,
                'phone_number' => [
                    // Assurez-vous que le champ 'phone' de votre modèle User existe
                    'number' => $user->phone_number, 
                    'country' => 'bj' // Assurez-vous que c'est le code pays correct
                ]
            ]
        ]);

        // Génération du Token et de l'URL de paiement
        $token = $transaction->generateToken();
        
        return $token->url;
    }

    /**
     * Tente d'effectuer un paiement mobile SANS redirection (pour certains opérateurs).
     * @param Transaction $transactionModel La transaction que vous avez enregistrée localement
     * @param string $mode Le mode de paiement (ex: 'mtn_benin')
     * @param array $phone_number Le numéro de téléphone du client
     * @return \FedaPay\Transaction La transaction FedaPay mise à jour
     * @throws \Exception
     */
    public function sendMobilePaymentNow(float $amount, string $mode, array $customerData, array $phoneNumber)
    {
         // 1. Créer la transaction FedaPay
         $transaction = Transaction::create([
            'description' => 'Dépôt mobile instantané',
            'amount' => $amount,
            'currency' => ['iso' => 'XOF'],
            'customer' => $customerData // Array avec 'firstname', 'lastname', 'email', 'phone_number'
        ]);

        // 2. Déclencher le paiement mobile instantané
        $fedapayTransaction = $transaction->sendNow($mode, $phoneNumber);
        
        return $fedapayTransaction;
    }
}