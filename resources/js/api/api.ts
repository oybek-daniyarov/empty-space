/**
 * Grouped API Client
 * Generated on: 2026-01-21T20:31:12+00:00
 * Do not edit manually - regenerate with: php artisan trpc:generate
 */

import { fetchApi, type ApiClientConfig } from './fetch';
import type { RouteTypeMap } from './routes';

/** Default API endpoints */
export const default = {
    /**
     * Index - GET /up
     */
    index: (config?: ApiClientConfig): Promise<RouteTypeMap['']['response']> => {
        return fetchApi('', {
            path: null,
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['']['response']>;
    },

};

/** Dashboard API endpoints */
export const dashboard = {
    /**
     * Index - GET /dashboard
     */
    index: (config?: ApiClientConfig): Promise<RouteTypeMap['dashboard']['response']> => {
        return fetchApi('dashboard', {
            path: null,
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['dashboard']['response']>;
    },

};

/** Invites API endpoints */
export const invites = {
    /**
     * Accept - GET /invites/accept/{token}
     */
    accept: (params: { token: string | number }, config?: ApiClientConfig): Promise<RouteTypeMap['invites.accept']['response']> => {
        return fetchApi('invites.accept', {
            path: { token: params.token },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['invites.accept']['response']>;
    },

    /**
     * Accept store - POST /invites/accept
     */
    acceptStore: (params: { body: RouteTypeMap['invites.accept.store']['request'] }, config?: ApiClientConfig): Promise<RouteTypeMap['invites.accept.store']['response']> => {
        return fetchApi('invites.accept.store', {
            path: null,
            config: {
                body: params.body,
            },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['invites.accept.store']['response']>;
    },

    /**
     * Destroy - DELETE /invites/{invite}
     */
    destroy: (params: { invite: string | number }, config?: ApiClientConfig): Promise<RouteTypeMap['invites.destroy']['response']> => {
        return fetchApi('invites.destroy', {
            path: { invite: params.invite },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['invites.destroy']['response']>;
    },

    /**
     * Index - GET /invites
     */
    index: (config?: ApiClientConfig): Promise<RouteTypeMap['invites.index']['response']> => {
        return fetchApi('invites.index', {
            path: null,
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['invites.index']['response']>;
    },

    /**
     * Resend - POST /invites/{invite}/resend
     */
    resend: (params: { invite: string | number }, config?: ApiClientConfig): Promise<RouteTypeMap['invites.resend']['response']> => {
        return fetchApi('invites.resend', {
            path: { invite: params.invite },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['invites.resend']['response']>;
    },

    /**
     * Store - POST /invites
     */
    store: (params: { body: RouteTypeMap['invites.store']['request'] }, config?: ApiClientConfig): Promise<RouteTypeMap['invites.store']['response']> => {
        return fetchApi('invites.store', {
            path: null,
            config: {
                body: params.body,
            },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['invites.store']['response']>;
    },

};

/** Auth API endpoints */
export const auth = {
    /**
     * Index - GET /login
     */
    index: (config?: ApiClientConfig): Promise<RouteTypeMap['login']['response']> => {
        return fetchApi('login', {
            path: null,
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['login']['response']>;
    },

    /**
     * Store - POST /login
     */
    store: (params: { body: RouteTypeMap['login.store']['request'] }, config?: ApiClientConfig): Promise<RouteTypeMap['login.store']['response']> => {
        return fetchApi('login.store', {
            path: null,
            config: {
                body: params.body,
            },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['login.store']['response']>;
    },

    /**
     * Index - POST /logout
     */
    index: (config?: ApiClientConfig): Promise<RouteTypeMap['logout']['response']> => {
        return fetchApi('logout', {
            path: null,
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['logout']['response']>;
    },

    /**
     * Email - POST /forgot-password
     */
    email: (params: { body: RouteTypeMap['password.email']['request'] }, config?: ApiClientConfig): Promise<RouteTypeMap['password.email']['response']> => {
        return fetchApi('password.email', {
            path: null,
            config: {
                body: params.body,
            },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['password.email']['response']>;
    },

    /**
     * Request - GET /forgot-password
     */
    request: (config?: ApiClientConfig): Promise<RouteTypeMap['password.request']['response']> => {
        return fetchApi('password.request', {
            path: null,
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['password.request']['response']>;
    },

    /**
     * Reset - GET /reset-password/{token}
     */
    reset: (params: { token: string | number }, config?: ApiClientConfig): Promise<RouteTypeMap['password.reset']['response']> => {
        return fetchApi('password.reset', {
            path: { token: params.token },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['password.reset']['response']>;
    },

    /**
     * Update - POST /reset-password
     */
    update: (params: { body: RouteTypeMap['password.update']['request'] }, config?: ApiClientConfig): Promise<RouteTypeMap['password.update']['response']> => {
        return fetchApi('password.update', {
            path: null,
            config: {
                body: params.body,
            },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['password.update']['response']>;
    },

    /**
     * Index - GET /register
     */
    index: (config?: ApiClientConfig): Promise<RouteTypeMap['register']['response']> => {
        return fetchApi('register', {
            path: null,
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['register']['response']>;
    },

    /**
     * Store - POST /register
     */
    store: (params: { body: RouteTypeMap['register.store']['request'] }, config?: ApiClientConfig): Promise<RouteTypeMap['register.store']['response']> => {
        return fetchApi('register.store', {
            path: null,
            config: {
                body: params.body,
            },
            clientConfig: config ?? {},
        }) as Promise<RouteTypeMap['register.store']['response']>;
    },

};

/** Combined API object with all resource groups */
export const api = {
    default,
    dashboard,
    invites,
    auth,
};

export type Api = typeof api;

/**
 * Create a configured API client with custom base URL, headers, etc.
 *
 * Use this to configure the API client for different environments:
 * - **Client-side**: Point to staging/production APIs
 * - **Server-side**: Use in Next.js Server Components with absolute URLs
 *
 * @example
 * ```typescript
 * // Client-side: Configure for different environments
 * import { createApi } from '@/api';
 *
 * const api = createApi({
 *     baseUrl: import.meta.env.VITE_API_URL, // or process.env.NEXT_PUBLIC_API_URL
 *     headers: { Authorization: `Bearer ${token}` },
 * });
 *
 * const users = await api.users.index();
 * ```
 *
 * @example
 * ```typescript
 * // Server-side: Next.js Server Components
 * import { createApi } from '@/api';
 *
 * export const serverApi = createApi({
 *     baseUrl: process.env.API_URL!,
 *     headers: { Authorization: `Bearer ${process.env.API_TOKEN}` },
 * });
 *
 * // In a Server Component
 * const user = await serverApi.users.show({ user: 1 });
 * ```
 */
export function createApi(defaultConfig: ApiClientConfig): Api {
    return {
        default: {
            index: (config) => default.index({ ...defaultConfig, ...config }),
        },
        dashboard: {
            index: (config) => dashboard.index({ ...defaultConfig, ...config }),
        },
        invites: {
            accept: (params, config) => invites.accept(params, { ...defaultConfig, ...config }),
            acceptStore: (params, config) => invites.acceptStore(params, { ...defaultConfig, ...config }),
            destroy: (params, config) => invites.destroy(params, { ...defaultConfig, ...config }),
            index: (config) => invites.index({ ...defaultConfig, ...config }),
            resend: (params, config) => invites.resend(params, { ...defaultConfig, ...config }),
            store: (params, config) => invites.store(params, { ...defaultConfig, ...config }),
        },
        auth: {
            index: (config) => auth.index({ ...defaultConfig, ...config }),
            store: (params, config) => auth.store(params, { ...defaultConfig, ...config }),
            index: (config) => auth.index({ ...defaultConfig, ...config }),
            email: (params, config) => auth.email(params, { ...defaultConfig, ...config }),
            request: (config) => auth.request({ ...defaultConfig, ...config }),
            reset: (params, config) => auth.reset(params, { ...defaultConfig, ...config }),
            update: (params, config) => auth.update(params, { ...defaultConfig, ...config }),
            index: (config) => auth.index({ ...defaultConfig, ...config }),
            store: (params, config) => auth.store(params, { ...defaultConfig, ...config }),
        },
    };
}

/** @deprecated Use createApi instead */
export const createServerApi = createApi;
