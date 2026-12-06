<?php

declare(strict_types=1);

namespace Floor9design\LaravelJsonApiTools\Tests\Unit\Http\Requests;

use Floor9design\LaravelJsonApiTools\Http\Requests\JsonApiRequest;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\TestCase;

class JsonApiRequestTest extends TestCase
{
    public function testItReturnsValidatedResourceData(): void
    {
        $request = $this->makeRequest([
            'data' => [
                'type' => 'users',
                'id' => '42',
                'attributes' => [
                    'name' => 'Rick',
                    'active' => false,
                ],
            ],
        ]);

        self::assertSame('users', $request->getResourceType());
        self::assertSame('42', $request->getResourceId());
        self::assertSame([
            'name' => 'Rick',
            'active' => false,
        ], $request->getResourceAttributes());
        self::assertSame('Rick', $request->getResourceAttribute('name'));
        self::assertFalse($request->getResourceAttribute('active', true));
        self::assertSame('fallback', $request->getResourceAttribute('missing', 'fallback'));
    }

    public function testItAllowsTheIdAndAttributesToBeOmitted(): void
    {
        $request = $this->makeRequest([
            'data' => ['type' => 'users'],
        ]);

        self::assertSame('users', $request->getResourceType());
        self::assertNull($request->getResourceId());
        self::assertNull($request->getResourceAttributes());
        self::assertNull($request->getResourceAttribute('name'));
    }

    public function testItRejectsAnUnexpectedTypeAndANonStringId(): void
    {
        $request = $this->makeRequest([
            'data' => [
                'type' => 'projects',
                'id' => 42,
            ],
        ]);

        try {
            $request->getResourceType();
            self::fail('Expected the resource to fail validation.');
        } catch (ValidationException $exception) {
            self::assertArrayHasKey('data.type', $exception->errors());
            self::assertArrayHasKey('data.id', $exception->errors());
        }
    }

    /** @param array<string, mixed> $payload */
    private function makeRequest(array $payload): JsonApiRequest
    {
        $request = new class extends JsonApiRequest {
            public function rules(): array
            {
                return [
                    ...$this->getResourceRules('users'),
                    'data.attributes' => ['sometimes', 'array'],
                    'data.attributes.name' => ['sometimes', 'string'],
                    'data.attributes.active' => ['sometimes', 'boolean'],
                ];
            }
        };

        $factory = new Factory(new Translator(new ArrayLoader(), 'en'));
        $request->setValidator($factory->make($payload, $request->rules()));

        return $request;
    }
}