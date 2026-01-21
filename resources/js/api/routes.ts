/**
 * Route Definitions & Type Map
 * Generated on: 2026-01-21T20:31:12+00:00
 * Do not edit manually - regenerate with: php artisan trpc:generate
 */

/* eslint-disable @typescript-eslint/triple-slash-reference */
/// <reference path="./laravel.d.ts" />

import type { NoBody, PaginatedResponse, ValidationError } from './types';

// default routes
export interface Route {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

// dashboard routes
export interface DashboardRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

// invites routes
export interface InvitesAcceptRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: App.Data.Invite.InviteData;
    readonly error: ValidationError;
}

export interface InvitesAcceptStoreRoute {
    readonly request: App.Data.Invite.AcceptInviteData;
    readonly query: NoBody;
    readonly response: App.Data.UserData;
    readonly error: ValidationError;
}

export interface InvitesDestroyRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface InvitesIndexRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: App.Data.Invite.InviteData;
    readonly error: ValidationError;
}

export interface InvitesResendRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface InvitesStoreRoute {
    readonly request: App.Data.Invite.CreateInviteData;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

// auth routes
export interface LoginRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface LoginStoreRoute {
    readonly request: App.Data.Auth.LoginData;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface LogoutRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface PasswordEmailRoute {
    readonly request: App.Data.Auth.ForgotPasswordData;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface PasswordRequestRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface PasswordResetRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface PasswordUpdateRoute {
    readonly request: App.Data.Auth.ResetPasswordData;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface RegisterRoute {
    readonly request: NoBody;
    readonly query: NoBody;
    readonly response: unknown;
    readonly error: ValidationError;
}

export interface RegisterStoreRoute {
    readonly request: App.Data.Auth.RegisterData;
    readonly query: NoBody;
    readonly response: App.Data.UserData;
    readonly error: ValidationError;
}


/** Map route names to their type definitions */
export interface RouteTypeMap {
    '': Route;
    'dashboard': DashboardRoute;
    'invites.accept': InvitesAcceptRoute;
    'invites.accept.store': InvitesAcceptStoreRoute;
    'invites.destroy': InvitesDestroyRoute;
    'invites.index': InvitesIndexRoute;
    'invites.resend': InvitesResendRoute;
    'invites.store': InvitesStoreRoute;
    'login': LoginRoute;
    'login.store': LoginStoreRoute;
    'logout': LogoutRoute;
    'password.email': PasswordEmailRoute;
    'password.request': PasswordRequestRoute;
    'password.reset': PasswordResetRoute;
    'password.update': PasswordUpdateRoute;
    'register': RegisterRoute;
    'register.store': RegisterStoreRoute;
}

/** Route definitions */
export const routes = {
    // default routes
    '': {
        path: 'up' as const,
        method: 'get' as const,
        params: [] as const,
        middleware: [] as const,
        authenticated: false,
    },

    // dashboard routes
    'dashboard': {
        path: 'dashboard' as const,
        method: 'get' as const,
        params: [] as const,
        middleware: ['web', 'auth'] as const,
        authenticated: true,
    },

    // invites routes
    'invites.accept': {
        path: 'invites/accept/{token}' as const,
        method: 'get' as const,
        params: ['token'] as const,
        middleware: ['web', 'guest'] as const,
        authenticated: false,
    },
    'invites.accept.store': {
        path: 'invites/accept' as const,
        method: 'post' as const,
        params: [] as const,
        middleware: ['web', 'guest', 'precognitive'] as const,
        authenticated: false,
    },
    'invites.destroy': {
        path: 'invites/{invite}' as const,
        method: 'delete' as const,
        params: ['invite'] as const,
        middleware: ['web', 'auth', 'can:manage-invites'] as const,
        authenticated: true,
    },
    'invites.index': {
        path: 'invites' as const,
        method: 'get' as const,
        params: [] as const,
        middleware: ['web', 'auth', 'can:manage-invites'] as const,
        authenticated: true,
    },
    'invites.resend': {
        path: 'invites/{invite}/resend' as const,
        method: 'post' as const,
        params: ['invite'] as const,
        middleware: ['web', 'auth', 'can:manage-invites'] as const,
        authenticated: true,
    },
    'invites.store': {
        path: 'invites' as const,
        method: 'post' as const,
        params: [] as const,
        middleware: ['web', 'auth', 'can:manage-invites', 'precognitive'] as const,
        authenticated: true,
    },

    // auth routes
    'login': {
        path: 'login' as const,
        method: 'get' as const,
        params: [] as const,
        middleware: ['web', 'guest'] as const,
        authenticated: false,
    },
    'login.store': {
        path: 'login' as const,
        method: 'post' as const,
        params: [] as const,
        middleware: ['web', 'guest', 'precognitive'] as const,
        authenticated: false,
    },
    'logout': {
        path: 'logout' as const,
        method: 'post' as const,
        params: [] as const,
        middleware: ['web', 'auth'] as const,
        authenticated: true,
    },
    'password.email': {
        path: 'forgot-password' as const,
        method: 'post' as const,
        params: [] as const,
        middleware: ['web', 'guest', 'precognitive'] as const,
        authenticated: false,
    },
    'password.request': {
        path: 'forgot-password' as const,
        method: 'get' as const,
        params: [] as const,
        middleware: ['web', 'guest'] as const,
        authenticated: false,
    },
    'password.reset': {
        path: 'reset-password/{token}' as const,
        method: 'get' as const,
        params: ['token'] as const,
        middleware: ['web', 'guest'] as const,
        authenticated: false,
    },
    'password.update': {
        path: 'reset-password' as const,
        method: 'post' as const,
        params: [] as const,
        middleware: ['web', 'guest', 'precognitive'] as const,
        authenticated: false,
    },
    'register': {
        path: 'register' as const,
        method: 'get' as const,
        params: [] as const,
        middleware: ['web', 'guest'] as const,
        authenticated: false,
    },
    'register.store': {
        path: 'register' as const,
        method: 'post' as const,
        params: [] as const,
        middleware: ['web', 'guest', 'precognitive'] as const,
        authenticated: false,
    },

} as const;

/** All available route names */
export type RouteName = keyof typeof routes;

/** Route configuration object type */
export type Routes = typeof routes;

/** Extract routes by HTTP method */
export type GetRoutes = {
    [K in RouteName]: Routes[K]['method'] extends 'get' ? K : never
}[RouteName];

export type PostRoutes = {
    [K in RouteName]: Routes[K]['method'] extends 'post' ? K : never
}[RouteName];

export type PutRoutes = {
    [K in RouteName]: Routes[K]['method'] extends 'put' ? K : never
}[RouteName];

export type PatchRoutes = {
    [K in RouteName]: Routes[K]['method'] extends 'patch' ? K : never
}[RouteName];

export type DeleteRoutes = {
    [K in RouteName]: Routes[K]['method'] extends 'delete' ? K : never
}[RouteName];

/** Extract routes that require authentication */
export type AuthenticatedRoutes = {
    [K in RouteName]: Routes[K]['authenticated'] extends true ? K : never
}[RouteName];

/** Extract public routes (no authentication required) */
export type PublicRoutes = {
    [K in RouteName]: Routes[K]['authenticated'] extends false ? K : never
}[RouteName];
