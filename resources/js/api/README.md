# Generated API Client

> Auto-generated on 2026-01-21T20:31:12+00:00
> **Do not edit manually** - Regenerate with: `php artisan trpc:generate`

## Generated Files

| File | Description |
|------|-------------|
| `types.ts` | Core types (HttpMethod, ApiError, PaginatedResponse, ValidationError) |
| `routes.ts` | Route definitions, RouteTypeMap, method-filtered route types |
| `helpers.ts` | Type helpers (RequestOf, ResponseOf, ParamsOf, QueryOf) |
| `url-builder.ts` | Type-safe URL builder with query string support |
| `fetch.ts` | Low-level fetch wrapper with full type safety |
| `client.ts` | Configurable API client factory with method-specific calls |
| `inertia.ts` | Inertia.js helpers (route, visit, formAction) |
| `index.ts` | Barrel exports for easy importing |

## Quick Start

### Method-Specific Client

```typescript
import { createApiClient } from './client';

const client = createApiClient({
    baseUrl: '/api',
    headers: { Authorization: `Bearer ${token}` },
});

// Only GET routes appear in autocomplete
const users = await client.get('users.index');
const user = await client.get('users.show', { path: { user: 1 } });

// Only POST routes appear in autocomplete
const newUser = await client.post('users.store', {
    body: { name: 'John', email: 'john@example.com' }
});

// Only PUT routes appear in autocomplete
await client.put('users.update', {
    path: { user: 1 },
    body: { name: 'Jane' }
});

// Only DELETE routes appear in autocomplete
await client.delete('users.destroy', { path: { user: 1 } });
```

### Low-Level Fetch

```typescript
import { fetchApi } from './fetch';

const user = await fetchApi('users.show', {
    path: { user: 1 },
    config: {
        headers: { 'X-Custom-Header': 'value' },
    },
});
```

## Type Helpers

Extract types from route names:

```typescript
import type {
    RequestOf,
    ResponseOf,
    ParamsOf,
    QueryOf,
    ErrorOf
} from './helpers';

// Request body type for a route
type CreateUserPayload = RequestOf<'users.store'>;

// Response type for a route
type UserResponse = ResponseOf<'users.show'>;

// URL parameters type (e.g., { user: number })
type UserParams = ParamsOf<'users.show'>;

// Query string parameters type
type UserQuery = QueryOf<'users.index'>;

// Error response type
type UserError = ErrorOf<'users.store'>;
```

### Available Type Helpers

| Helper | Description |
|--------|-------------|
| `RequestOf<T>` | Request body type for route T |
| `ResponseOf<T>` | Response type for route T |
| `ParamsOf<T>` | URL path parameters type |
| `QueryOf<T>` | Query string parameters type |
| `ErrorOf<T>` | Error response type |
| `RequiresPathParams<T>` | Boolean - does route require path params? |

### Route Filter Types

```typescript
import type {
    GetRoutes,
    PostRoutes,
    PutRoutes,
    PatchRoutes,
    DeleteRoutes
} from './routes';

// Only GET route names
type ReadRoutes = GetRoutes; // 'users.index' | 'users.show' | ...

// Only mutation route names
type MutationRoutes = PostRoutes | PutRoutes | DeleteRoutes;
```

## URL Building

```typescript
import { url, getRoute, requiresPath, getMethod } from './url-builder';

// Build URLs with type safety
const userUrl = url('users.show', { user: 123 });
// Result: 'api/users/123'

// With query parameters
const listUrl = url('users.index', null, { query: { page: 2 } });
// Result: 'api/users?page=2'

// Get route metadata
const route = getRoute('users.show');
// { path: 'api/users/{user}', method: 'get', params: ['user'] }

// Check if route requires path params
if (requiresPath('users.show')) {
    // Route needs { user: number }
}

// Get HTTP method
const method = getMethod('users.store'); // 'post'
```

## Inertia.js Integration

```typescript
import { router } from '@inertiajs/react';
import { route, visit, formAction } from './inertia';

// Generate type-safe URLs
const userUrl = route('users.show', { user: 123 });

// Navigate with Inertia
visit('users.index');
visit('users.show', { user: 123 });
visit('users.index', null, { query: { page: 2 } });

// With Inertia options
visit('users.show', { user: 123 }, {
    preserveState: true,
    preserveScroll: true,
});

// Form helper
function CreateUserForm() {
    const { action, method } = formAction('users.store');

    return (
        <form action={action} method={method}>
            <input name="name" />
            <input name="email" type="email" />
            <button type="submit">Create</button>
        </form>
    );
}

// Or spread directly
<form {...formAction('users.store')}>
```

## Error Handling

```typescript
import type { ValidationError, ApiError } from './types';

try {
    await api.users.store({ name: '', email: 'invalid' });
} catch (error) {
    if (isValidationError(error)) {
        // error.errors: { name?: string[], email?: string[] }
        console.log(error.errors.email?.[0]);
    }
}

function isValidationError(error: unknown): error is ValidationError {
    return (
        typeof error === 'object' &&
        error !== null &&
        'errors' in error
    );
}
```

## Configuration

### Default Usage

```typescript
import { api } from './api';

// Uses relative URLs, works with Laravel session/cookie auth
const users = await api.users.index();
```

### Custom Base URL

```typescript
import { createApi } from './api';

const api = createApi({
    baseUrl: import.meta.env.VITE_API_URL,  // or process.env.NEXT_PUBLIC_API_URL
    headers: {
        Authorization: `Bearer ${token}`,
    },
    onError: (error) => {
        if (error.status === 401) {
            window.location.href = '/login';
        }
    },
});

const users = await api.users.index();
```

## Regenerate

```bash
php artisan trpc:generate
```
