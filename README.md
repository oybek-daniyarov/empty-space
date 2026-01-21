# Empty Space

A demo Laravel application showcasing the [laravel-trpc](https://github.com/oybek-daniyarov/laravel-trpc) package for end-to-end type-safe routing between Laravel and React/Inertia.

## Purpose

This project demonstrates how `laravel-trpc` provides fully typed API integration:

- **Type-safe route URLs** - `route('users.show', { user: 1 })` with TypeScript autocomplete
- **Typed form requests** - `RequestOf<'login.store'>` infers form data types from Laravel
- **Typed responses** - `ResponseOf<'invites.index'>` infers response types from PHP Data classes
- **Zero manual type definitions** - Types are generated from your Laravel controllers and Spatie Data classes

## Stack

- **Backend**: Laravel 12, PHP 8.5
- **Frontend**: React, Inertia.js, TypeScript, Tailwind CSS v4
- **Type Generation**: [laravel-trpc](https://packagist.org/packages/oybek-daniyarov/laravel-trpc), [spatie/laravel-data](https://spatie.be/docs/laravel-data), [spatie/typescript-transformer](https://spatie.be/docs/typescript-transformer)
- **Testing**: Pest

## Features Demonstrated

- User authentication (login, register, password reset)
- User invitation system with typed forms and responses
- First registered user becomes admin automatically
- Invited users are scoped to their inviter

## Getting Started

```bash
# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Generate TypeScript types
php artisan trpc:generate

# Start development
composer run dev
```

## Type Generation

After modifying controllers or Data classes, regenerate types:

```bash
php artisan trpc:generate
```

This generates typed helpers in `resources/js/api/` that provide:

```typescript
// Type-safe route URLs
import { route } from '@/api';
form.post(route('login.store'));

// Typed form data
import { type RequestOf } from '@/api';
const form = useForm<RequestOf<'login.store'>>({
    email: '',
    password: '',
    remember: false,
});

// Typed responses
import { type ResponseOf } from '@/api';
type Invite = ResponseOf<'invites.index'>;
```

## License

MIT
