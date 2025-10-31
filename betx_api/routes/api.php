<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\TransactionController; // Assurez-vous que le fichier est bien App/Http/Controllers/TransactionController.php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController; // Le contrôleur pour initier le paiement
use App\Http\Controllers\WebhookController;


// Route pour déclencher la redirection de paiement FedaPay (appelée par Angular)
Route::post('/payment/initiate', [PaymentController::class, 'initiateDeposit']);

// Route pour les Webhooks (NE DOIT PAS ÊTRE SOUMISE À UN MIDDLEWARE AUTH)
Route::post('/fedapay/webhook', [WebhookController::class, 'handleFedaPay']);

// --- 1. Routes d'Authentification (Publiques) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- 2. Webhook Fedapay (Doit être Public) ---
// Note : Le nommage n'est pas nécessaire pour une API, mais ne nuit pas.
Route::post('/fedapay/webhook', [TransactionController::class, 'handleFedapayWebhook']);

// --- 3. Routes Protégées par Sanctum (Utilisateurs et Admin) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // a) Infos Utilisateur & Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);
    // Cette route est essentielle pour getCurrentUser() côté Angular
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // b) Routes de Transactions pour l'Utilisateur
    Route::prefix('transactions')->group(function () {
        
        // Dépôt et Retrait (appellent le contrôleur)
        Route::post('/deposit/initiate', [TransactionController::class, 'initiateDeposit']); 
        Route::post('/withdrawal/request', [TransactionController::class, 'requestWithdrawal']);
        
        // Historique de l'utilisateur (peut rester ici si vous le souhaitez, mais mieux dans le contrôleur)
        Route::get('/', function (Request $request) {
            return $request->user()->transactions()->orderByDesc('created_at')->get();
        });
    });

    // c) Routes Protégées par le Middleware d'Administration
    Route::prefix('admin')->middleware('admin')->group(function () {
        
        // La protection 'auth:sanctum' est héritée du groupe parent
        
        // Transactions en attente et Utilisateurs
        Route::get('/transactions/pending', [AdminController::class, 'getPendingTransactions']);
        Route::get('/users', [AdminController::class, 'getUsers']);
        
        // Traitement des Demandes Manuelles
        Route::post('/transactions/{transactionId}/approve', [AdminController::class, 'approveTransaction']);
        Route::post('/transactions/{transactionId}/reject', [AdminController::class, 'rejectTransaction']);

    });
}); // Fin du groupe 'auth:sanctum'