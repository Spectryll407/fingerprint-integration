<?php

namespace App\Services;

use Fingerprint\ServerAPI\Api\FingerprintApi;
use Fingerprint\ServerAPI\Configuration;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class FpjsService
{
    private FingerprintApi $client;
    private string $secretKey;

    public function __construct()
    {
        $this->secretKey = config("services.fingerprint.secret_key", env("FINGERPRINT_SECRET_KEY"));
        
        $regionConfig = config("services.fingerprint.region", env("FINGERPRINT_REGION", "eu"));
        $region = $this->mapRegion($regionConfig);
        
        $config = Configuration::getDefaultConfiguration(
            $this->secretKey,
            $region
        );
        
        $this->client = new FingerprintApi(
            new Client(),
            $config
        );
    }

    private function mapRegion(string $region): string
    {
        return match(strtolower($region)) {
            "us" => Configuration::REGION_US,
            "ap", "asia" => Configuration::REGION_ASIA,
            "eu", "europe" => Configuration::REGION_EUROPE,
            default => Configuration::REGION_EUROPE,
        };
    }

    public function getEvent(string $requestId): ?array
    {
        try {
            list($model, $response) = $this->client->getEvent($requestId);
            
            if ($response->getStatusCode() === 200) {
                $eventData = json_decode($response->getBody()->getContents(), true);
                return $eventData;
            }
            
            Log::error("Fingerprint API error", [
                "status_code" => $response->getStatusCode(),
                "request_id" => $requestId
            ]);
            
            return null;
        } catch (\Exception $e) {
            Log::error("Fingerprint API exception", [
                "message" => $e->getMessage(),
                "request_id" => $requestId,
                "trace" => $e->getTraceAsString()
            ]);
            
            return null;
        }
    }

    public function getIpAddress(array $eventData): ?string
    {
        return $eventData["products"]["identification"]["data"]["ip"] ?? 
               $eventData["ip"] ?? 
               null;
    }

    public function getCity(array $eventData): ?string
    {
        return $eventData["products"]["ipInfo"]["data"]["v4"]["geolocation"]["city"]["name"] ?? 
               null;
    }

    public function getCountry(array $eventData): ?string
    {
        return $eventData["products"]["ipInfo"]["data"]["v4"]["geolocation"]["country"]["name"] ?? 
               null;
    }

    public function getVisitorId(array $eventData): ?string
    {
        return $eventData["products"]["identification"]["data"]["visitorId"] ?? 
               $eventData["visitorId"] ?? 
               null;
    }

    public function formatResponse(array $eventData): array
    {
        return [
            "ip_address" => $this->getIpAddress($eventData),
            "city" => $this->getCity($eventData),
            "country" => $this->getCountry($eventData),
            "visitor_id" => $this->getVisitorId($eventData),
            "request_id" => $eventData["requestId"] ?? null,
            "timestamp" => $eventData["timestamp"] ?? null,
            "raw_data" => $eventData
        ];
    }
}

