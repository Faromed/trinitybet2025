<?php


namespace App\Services\Cashdesk;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Services\Cashdesk\Utils\HashUtils;
use App\Services\Cashdesk\Responses\ApiResponse;

class CashdeskApiClient
{
    private $hash;
    private $cashierpass;
    private $login;
    private $cashdeskid;
    private $baseUrl;
    private $client;

    public function __construct(array $config)
    {
        // Récupération des données sensibles depuis la config/environnement
        $this->hash = $config['hash'];
        $this->cashierpass = $config['cashierpass'];
        $this->login = $config['login'];
        $this->cashdeskid = $config['cashdeskid'];
        $this->baseUrl = 'https://partners.servcul.com/CashdeskBotAPI';
        $this->client = new Client(['timeout' => 5.0]); // Client Guzzle
    }

    // Route pour le dépôt
    public function addDeposit($userId, $summa, $lng)
    {
        // ... (Logique de hachage inchangée)
        $sha256Hash = HashUtils::generateSHA256("hash={$this->hash}&lng={$lng}&userid={$userId}");
        $md5Hash = HashUtils::generateMD5("summa={$summa}&cashierpass={$this->cashierpass}&cashdeskid={$this->cashdeskid}");
        $finalHash = HashUtils::generateSHA256($sha256Hash . $md5Hash);
        $confirm = HashUtils::generateMD5("{$userId}:{$this->hash}");

        $headers = ['sign' => $finalHash];
        $body = [
            'cashdeskid' => $this->cashdeskid,
            'lng' => $lng,
            'summa' => $summa,
            'confirm' => $confirm
        ];

        try {
            $response = $this->client->post("{$this->baseUrl}/Deposit/{$userId}/Add", [
                'headers' => $headers,
                'json' => $body
            ]);

            $responseData = json_decode($response->getBody(), true);
            return new ApiResponse($responseData, $response->getStatusCode());
        } catch (RequestException $e) {
            $responseData = $e->getResponse() ? json_decode($e->getResponse()->getBody(), true) : [];
            return new ApiResponse($responseData, $e->getResponse() ? $e->getResponse()->getStatusCode() : 500);
        }
    }

    // ... (Ajouter les autres méthodes : processPayout, checkBalance, findUser ici, 
    //      en s'assurant que les namespaces sont bien ceux définis plus haut)

    // Route pour le paiement (Payout)
    public function processPayout($userId, $code, $lng)
    {
        // ... (Logique de hachage inchangée)
        $sha256Hash = HashUtils::generateSHA256("hash={$this->hash}&lng={$lng}&userid={$userId}");
        $md5Hash = HashUtils::generateMD5("code={$code}&cashierpass={$this->cashierpass}&cashdeskid={$this->cashdeskid}");
        $finalHash = HashUtils::generateSHA256($sha256Hash . $md5Hash);
        $confirm = HashUtils::generateMD5("{$userId}:{$this->hash}");

        $headers = ['sign' => $finalHash];
        $body = [
            'cashdeskid' => $this->cashdeskid,
            'lng' => $lng,
            'code' => $code,
            'confirm' => $confirm
        ];

        try {
            $response = $this->client->post("{$this->baseUrl}/Deposit/{$userId}/Payout", [
                'headers' => $headers,
                'json' => $body
            ]);

            $responseData = json_decode($response->getBody(), true);
            return new ApiResponse($responseData, $response->getStatusCode());
        } catch (RequestException $e) {
            $responseData = $e->getResponse() ? json_decode($e->getResponse()->getBody(), true) : [];
            return new ApiResponse($responseData, $e->getResponse() ? $e->getResponse()->getStatusCode() : 500);
        }
    }

    // ... (Pour l'exemple, nous allons nous concentrer sur addDeposit pour l'instant)
}