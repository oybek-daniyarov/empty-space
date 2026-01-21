/// <reference types="vite/client" />
/// <reference path="../api/laravel.d.ts" />

export type User = App.Data.UserData;

export interface PageProps {
    auth: {
        user: User | null;
    };
    flash: {
        success?: string;
        error?: string;
    };
    [key: string]: unknown;
}
