<?php

declare(strict_types=1);

namespace Floor9design\LaravelJsonApiTools\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use LogicException;

abstract class JsonApiRequest extends FormRequest
{
    /**
     * @return array<string, list<string|\Illuminate\Validation\Rules\In>>
     */
    protected function getResourceRules(string $type): array
    {
        return [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'string', Rule::in([$type])],
            'data.id' => ['sometimes', 'required', 'string'],
        ];
    }

    /**
     * @return string
     */
    public function getResourceType(): string
    {
        $type = $this->validated('data.type');

        if (!is_string($type)) {
            throw new LogicException('The validated resource type must be a string.');
        }

        return $type;
    }

    /**
     * @return string|null
     */

    public function getResourceId(): ?string
    {
        $id = $this->validated('data.id');

        if ($id !== null && !is_string($id)) {
            throw new LogicException('The validated resource ID must be a string.');
        }

        return $id;
    }

    /** @return array<array-key, mixed>|null */
    public function getResourceAttributes(): ?array
    {
        $attributes = $this->validated('data.attributes');

        if ($attributes === null) {
            return null;
        }

        if (!is_array($attributes)) {
            throw new LogicException('The validated resource attributes must be an array.');
        }

        return $attributes;
    }

    /**
     * @param string $name
     * @param mixed|null $default
     * @return mixed
     */
    public function getResourceAttribute(string $name, mixed $default = null): mixed
    {
        return $this->validated("data.attributes.{$name}", $default);
    }
}