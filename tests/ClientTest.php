<?php

namespace IssueBadge\Laravel\Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use IssueBadge\Laravel\Http\Client;
use IssueBadge\Laravel\Exceptions\IssueBadgeException;

class ClientTest extends TestCase
{
    private function createMockClient(array $responses): Client
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        $httpClient = new GuzzleClient(['handler' => $handlerStack]);
        
        $client = new Client('test-api-key', 'https://api.example.com');
        
        // Use reflection to inject our mock HTTP client
        $reflection = new \ReflectionClass($client);
        $property = $reflection->getProperty('httpClient');
        $property->setAccessible(true);
        $property->setValue($client, $httpClient);
        
        return $client;
    }

    public function test_validate_key_success()
    {
        $responseData = [
            'success' => true,
            'message' => 'API key is valid',
            'user' => [
                'id' => 11,
                'name' => 'Test User',
                'email' => 'test@example.com',
            ],
            'token_info' => [
                'name' => 'auth_token',
                'created_at' => '2025-05-07 00:34:53',
            ],
        ];
        
        $client = $this->createMockClient([
            new Response(200, [], json_encode($responseData))
        ]);
        
        $response = $client->validateKey();
        
        $this->assertTrue($response->success);
        $this->assertEquals('API key is valid', $response->message);
        $this->assertEquals('Test User', $response->user->name);
        $this->assertEquals('test@example.com', $response->user->email);
    }

    public function test_get_all_badges_success()
    {
        $responseData = [
            'success' => true,
            'message' => '',
            'data' => [
                [
                    'id' => 'W238GD8PK',
                    'name' => 'Certificate of Participation',
                ],
                [
                    'id' => 'X789ABCDE',
                    'name' => 'Achievement Badge',
                ],
            ],
        ];
        
        $client = $this->createMockClient([
            new Response(200, [], json_encode($responseData))
        ]);
        
        $response = $client->getAllBadges();
        
        $this->assertTrue($response->success);
        $this->assertCount(2, $response->badges());
        $this->assertEquals('W238GD8PK', $response->badges()->first()->id);
    }

    public function test_issue_badge_success()
    {
        $responseData = [
            'success' => true,
            'message' => 'Badge issued successfully',
        ];
        
        $client = $this->createMockClient([
            new Response(200, [], json_encode($responseData))
        ]);
        
        $response = $client->issueBadge([
            'name' => 'John Doe',
            'badge_id' => 'W238GD8PK',
            'idempotency_key' => 'test-key-123',
            'email' => 'john@example.com',
        ]);
        
        $this->assertTrue($response->success);
        $this->assertEquals('Badge issued successfully', $response->message);
    }

    public function test_issue_badge_validation_errors()
    {
        $client = new Client('test-api-key');
        
        $this->expectException(IssueBadgeException::class);
        $this->expectExceptionMessage('The name field is required');
        
        $client->issueBadge([
            'badge_id' => 'W238GD8PK',
            'idempotency_key' => 'test-key',
            'email' => 'test@example.com',
        ]);
    }

    public function test_issue_badge_invalid_email()
    {
        $client = new Client('test-api-key');
        
        $this->expectException(IssueBadgeException::class);
        $this->expectExceptionMessage('The email field must be a valid email address');
        
        $client->issueBadge([
            'name' => 'John Doe',
            'badge_id' => 'W238GD8PK',
            'idempotency_key' => 'test-key',
            'email' => 'invalid-email',
        ]);
    }

    public function test_api_error_response()
    {
        $responseData = [
            'success' => false,
            'message' => 'Invalid API key',
        ];
        
        $client = $this->createMockClient([
            new Response(401, [], json_encode($responseData))
        ]);
        
        $this->expectException(IssueBadgeException::class);
        $this->expectExceptionMessage('Invalid API key');
        
        $client->validateKey();
    }
}