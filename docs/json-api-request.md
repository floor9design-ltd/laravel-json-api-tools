# JsonApiRequest

`JsonApiRequest` is a base Laravel form request for JSON:API payloads that contain a single resource under `data`. It provides common validation rules and getters for the validated resource.

## Creating a resource

Extend `JsonApiRequest`, call `getResourceRules()` with the expected resource type, and add your endpoint’s attribute rules.

```php
<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Floor9design\LaravelJsonApiTools\Http\Requests\JsonApiRequest;

class StoreProjectRequest extends JsonApiRequest
{
    public function rules(): array
    {
        return [
            ...$this->getResourceRules('projects'),
            'data.attributes' => ['required', 'array'],
            'data.attributes.name' => ['required', 'string', 'max:255'],
        ];
    }
}
```

For a route that accepts `StoreProjectRequest`, send a body like this with `Content-Type: application/vnd.api+json`.

```json
{
    "data": {
        "type": "projects",
        "attributes": {
            "name": "Website rebuild"
        }
    }
}
```

Type-hint `StoreProjectRequest` in your controller. Once Laravel has validated the request, you can read the resource using these methods.

| Method | Result for the example above |
| --- | --- |
| `$request->getResourceType()` | `'projects'` |
| `$request->getResourceId()` | `null` |
| `$request->getResourceAttributes()` | `['name' => 'Website rebuild']` |
| `$request->getResourceAttribute('name')` | `'Website rebuild'` |
| `$request->getResourceAttribute('description', 'No description')` | `'No description'` |

`getResourceAttributes()` returns `null` when there are no validated attributes. Define rules for the individual attributes your endpoint uses.

## Requiring an ID for an update

The base rules require `data.type` to match the expected type and validate `data.id` as a non-empty string when supplied. To require a UUID for an update, override the ID rule after spreading the base rules.

```php
public function rules(): array
{
    return [
        ...$this->getResourceRules('projects'),
        'data.id' => ['required', 'string', 'uuid'],
        'data.attributes' => ['sometimes', 'array'],
        'data.attributes.name' => ['sometimes', 'required', 'string', 'max:255'],
    ];
}
```

If your route also identifies the project, check that `data.id` matches the project in the URL. Apply authorisation through your form request, route middleware or policy as you normally would in Laravel.