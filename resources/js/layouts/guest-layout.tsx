import type { PropsWithChildren } from 'react';
import { Link } from '@inertiajs/react';

export function GuestLayout({ children }: PropsWithChildren) {
    return (
        <div className="min-h-screen flex flex-col items-center justify-center bg-background p-4">
            <div className="w-full max-w-md">
                <div className="mb-8 flex justify-center">
                    <Link href="/" className="text-2xl font-bold text-foreground">
                        Laravel
                    </Link>
                </div>
                {children}
            </div>
        </div>
    );
}
