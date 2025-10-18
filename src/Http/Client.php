<?php

namespace IssueBadge\Laravel\Http;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use IssueBadge\Laravel\DTO\ValidateKeyResponse;
use IssueBadge\Laravel\DTO\BadgesResponse;
use IssueBadge\Laravel\DTO\IssueResponse;
use IssueBadge\Laravel\Exceptions\IssueBadgeException;
use Ramsey\Uuid\Uuid;

class Client
{
    protected GuzzleClient $httpClient;
    protected string $apiKey;
    protected string $baseUrl;
    
    const DEFAULT_BASE_URL = 'https://app.issuebadge.com/api/v1';

    public function __construct(string $apiKey, ?string $baseUrl = null, int $timeout = 30)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = $baseUrl ?? self::DEFAULT_BASE_URL;
        
        $this->httpClient = new GuzzleClient([
            'base_uri' => $this->baseUrl,
            'timeout' => $timeout,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Validate the API key
     *
     * @return ValidateKeyResponse
     * @throws IssueBadgeException
     */
    public function validateKey(): ValidateKeyResponse
    {
        $response = $this->request('GET', '/validate-key');
        return new ValidateKeyResponse($response);
    }

    /**
     * Get all available badges
     *
     * @return BadgesResponse
     * @throws IssueBadgeException
     */
    public function getAllBadges(): BadgesResponse
    {
        $response = $this->request('GET', '/badge/getall');
        return new BadgesResponse($response);
    }

    /**
     * Issue a badge
     *
     * @param array $data
     * @return IssueResponse
     * @throws IssueBadgeException
     */
    public function issueBadge(array $data): IssueResponse
    {
        $this->validateIssueData($data);
        
        $response = $this->request('POST', '/issue/create', [
            'json' => [
                'name' => $data['name'],
                'badge_id' => $data['badge_id'],
                'idempotency_key' => $data['idempotency_key'],
                'email' => $data['email'],
            ]
        ]);
        
        return new IssueResponse($response);
    }

    /**
     * Issue a badge with auto-generated idempotency key
     *
     * @param string $name
     * @param string $badgeId
     * @param string $email
     * @return IssueResponse
     * @throws IssueBadgeException
     */
    public function issueBadgeWithAutoKey(string $name, string $badgeId, string $email): IssueResponse
    {
        return $this->issueBadge([
            'name' => $name,
            'badge_id' => $badgeId,
            'idempotency_key' => Uuid::uuid4()->toString(),
            'email' => $email,
        ]);
    }

    /**
     * Make HTTP request
     *
     * @param string $method
     * @param string $endpoint
     * @param array $options
     * @return array
     * @throws IssueBadgeException
     */
    protected function request(string $method, string $endpoint, array $options = []): array
    {
        try {
            $response = $this->httpClient->request($method, $endpoint, $options);
            $data = json_decode($response->getBody()->getContents(), true);
            
            if (!isset($data['success']) || !$data['success']) {
                throw new IssueBadgeException(
                    $data['message'] ?? 'Request failed',
                    $response->getStatusCode()
                );
            }
            
            return $data;
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $response = $e->getResponse();
                $data = json_decode($response->getBody()->getContents(), true);
                throw new IssueBadgeException(
                    $data['message'] ?? 'Request failed',
                    $response->getStatusCode()
                );
            }
            throw new IssueBadgeException($e->getMessage(), 0, $e);
        } catch (GuzzleException $e) {
            throw new IssueBadgeException($e->getMessage(), 0, $e);
        }
    }

    /**
     * Validate issue badge data
     *
     * @param array $data
     * @throws IssueBadgeException
     */
    protected function validateIssueData(array $data): void
    {
        $required = ['name', 'badge_id', 'idempotency_key', 'email'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new IssueBadgeException("The {$field} field is required");
            }
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new IssueBadgeException("The email field must be a valid email address");
        }
    }
}