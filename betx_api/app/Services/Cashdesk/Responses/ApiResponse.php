<?php


namespace App\Services\Cashdesk\Responses;

class ApiResponse
{
    private $success;
    private $data;
    private $message;
    private $statusCode;

    public function __construct($response, $statusCode)
    {
        $this->statusCode = $statusCode;

        if ($statusCode >= 200 && $statusCode < 300) {
            $this->success = true;
            $this->data = $response;
            $this->message = "Request successful";
        } else {
            $this->success = false;
            $this->data = null;
            $this->message = isset($response['error']) ? $response['error'] : 'An error occurred';
        }
    }

    public function isSuccess()
    {
        return $this->success;
    }

    public function getMessage()
    {
        return $this->message;
    }

    public function getData()
    {
        return $this->data;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }
}