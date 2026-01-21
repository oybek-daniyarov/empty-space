# Laravel Typed API - Improvements & Repositioning

## The Actual Problem You're Solving

```
Next.js / React SPA ←→ Laravel API
         ↑
   No type safety here
   Manual types suck
   Wayfinder doesn't help
```

Wayfinder is Inertia-only. For Next.js + Laravel, you're on your own.

## What Developers Currently Do

```typescript
// Manually type everything 😩
interface User {
  id: number;
  name: string;
  email: string;
  // hope this matches Laravel...
}

const res = await fetch('/api/users/1');
const user: User = await res.json(); // pray it's correct
```

Then Laravel changes a field and the frontend silently breaks.

## What You Should Build

**End-to-end type safety like tRPC, but for Laravel:**

```typescript
// Generated from Laravel Data classes + routes
import { api } from '@/api';

// Fully typed - request, response, errors
const user = await api.users.show({ user: 1 });
//    ^? User (inferred from Laravel)

// React Query - generated hooks
const { data } = useQuery(api.users.show.queryOptions({ user: 1 }));
//      ^? User

// Mutations with typed body
const mutation = useMutation(api.users.store.mutationOptions());
mutation.mutate({ name: 'John', email: 'john@example.com' });
//               ^? CreateUserData (from Laravel)
```

---

## Reposition the Package

### Current Name
`laravel-typed-api` - generic, forgettable

### Suggested Names
- `laravel-trpc` - immediately understood
- `laravel-typed-client` - clear purpose
- `laravel-api-bridge` - connects two worlds
- `typelink` - short, memorable

### Tagline
> "tRPC-like type safety for Laravel APIs. Zero manual types."

---

## Feature Priority for Next.js + Laravel

| Priority | Feature | Why |
|----------|---------|-----|
| 🔴 Must | Typed fetch client | Core value prop |
| 🔴 Must | React Query hooks generation | Everyone uses it |
| 🔴 Must | Request body types from Data classes | End-to-end safety |
| 🔴 Must | Response types from Data classes | End-to-end safety |
| 🟡 Should | Error response types | Handle 422 validation |
| 🟡 Should | Auth header injection (Sanctum) | Common need |
| 🟡 Should | SWR support | Next.js popular choice |
| 🟢 Nice | OpenAPI generation | Documentation |
| 🟢 Nice | Tanstack Router integration | File-based routing |
| ⚫ Drop | Inertia helpers | Not your market |

---

## Ideal Developer Experience

### Laravel Side
```php
#[TypedApi(middleware: 'auth:sanctum')]
class UserController
{
    #[TypedRoute(response: UserData::class)]
    public function show(User $user): UserData
    {
        return UserData::from($user);
    }

    #[TypedRoute(request: CreateUserData::class, response: UserData::class)]
    public function store(CreateUserRequest $request): UserData
    {
        // ...
    }
}
```

### Generated TypeScript
```typescript
// api/client.ts - generated
export const api = {
  users: {
    index: createEndpoint<void, User[]>('GET', '/api/users'),
    show: createEndpoint<{ user: number }, User>('GET', '/api/users/{user}'),
    store: createEndpoint<CreateUserData, User>('POST', '/api/users'),
    update: createEndpoint<UpdateUserData, User>('PUT', '/api/users/{user}'),
    destroy: createEndpoint<{ user: number }, void>('DELETE', '/api/users/{user}'),
  },
} as const;

// React Query hooks - generated
export const userQueries = {
  show: (params: { user: number }) => queryOptions({
    queryKey: ['users', 'show', params],
    queryFn: () => api.users.show(params),
  }),
  // ...
};
```

### Next.js Usage
```typescript
// app/users/[id]/page.tsx
import { api, userQueries } from '@/api';

export default async function UserPage({ params }: { params: { id: string } }) {
  // Server Component - direct fetch
  const user = await api.users.show({ user: Number(params.id) });

  return <UserProfile user={user} />;
}

// Client Component
function UserProfile({ userId }: { userId: number }) {
  const { data: user } = useQuery(userQueries.show({ user: userId }));
  //      ^? User - fully typed from Laravel
}
```

---

## What Makes This Valuable

1. **Zero manual types** - Everything flows from Laravel Data classes
2. **Single source of truth** - Laravel defines, TypeScript consumes
3. **Instant type errors** - Change Laravel, TypeScript breaks immediately
4. **React Query first-class** - Not an afterthought
5. **Next.js optimized** - Works with Server Components, App Router

---

## Competition Check

| Solution | Laravel + Next.js? |
|----------|-------------------|
| tRPC | ❌ Node only |
| Wayfinder | ❌ Inertia only |
| Ziggy | ⚠️ Routes only, no types |
| Manual | 😩 Pain |
| **Your package** | ✅ Full solution |

**You have no real competition in this space.**

---

## Technical Issues Found

### Issue 1: DefaultRouteCollector API-Only Filter

**The Problem:**
```php
// DefaultRouteCollector.php:48
if (! Str::startsWith($uri, $apiPrefix.'/')) {
    continue;
}
```

When `api_prefix` is empty string `''`, it checks:
```php
Str::startsWith('login', '/') // false - skipped!
Str::startsWith('/', '/') // true - only root route passes
```

**Suggested Fix:**
```php
if ($apiPrefix !== '' && ! Str::startsWith($uri, $apiPrefix)) {
    continue;
}
```

### Issue 2: Spatie Integration Friction

Package references `./laravel.d.ts` but Spatie defaults to different path. Need auto-detection:
```php
// Automatically read from typescript-transformer config
'laravel_types_path' => null, // null = auto-detect from spatie config
```

---

## Naming Suggestions

### Functions
| Current | Suggested | Reason |
|---------|-----------|--------|
| `inertiaUrl()` | `route()` | Laravel-familiar |
| `inertiaVisit()` | `visit()` | Shorter |
| `inertiaForm()` | `formAction()` | More descriptive |
| `buildUrl()` | `url()` | Simpler |

### Types
| Current | Suggested | Reason |
|---------|-----------|--------|
| `RouteRequest<T>` | `RequestOf<T>` | Shorter |
| `RouteResponse<T>` | `ResponseOf<T>` | Shorter |
| `PathParamsObject<T>` | `ParamsOf<T>` | Shorter |

---

## Configuration Suggestions

### Route Collection Modes
```php
'route_mode' => 'all', // 'all', 'api', 'web', 'named', 'attributed'
```

### Include/Exclude Patterns
```php
'include_routes' => ['api.*', 'users.*'],
'exclude_routes' => ['debugbar.*', 'horizon.*'],
```

### Output File Selection
```php
'output_files' => [
    'routes' => true,
    'types' => true,
    'helpers' => true,
    'react-query' => true,
    'swr' => false,        // opt-out if not using
    'rtk-query' => false,
],
```

---

## CLI Improvements

### Validation Warnings
```bash
php artisan typed-api:generate

# ⚠ Route 'users.show' has #[TypedRoute] but response type not found
# ⚠ LoginData class not transformed - missing #[TypeScript] attribute?
# ✓ Generated 16 routes (6 with request types, 4 with response types)
```

### Debug Command
```bash
php artisan typed-api:debug login.store

# Route: POST /login
# Name: login.store
# Controller: LoginController@store
# Request Type: App\Data\Auth\LoginData ✓
# Response Type: none
```

### Watch Mode
```bash
php artisan typed-api:watch
# Regenerates on file changes
```

---

## Action Items

1. **Drop Inertia support** - Wayfinder owns that market
2. **Rename/rebrand** - Position as "tRPC for Laravel"
3. **React Query first** - It's the standard for Next.js
4. **Fix the rough edges** - Route collection, Spatie integration
5. **Great docs for Next.js** - Step-by-step guide
6. **Show the magic** - GIF of autocomplete working end-to-end
