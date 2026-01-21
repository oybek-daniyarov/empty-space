import type { PropsWithChildren } from 'react';
import { Link, usePage, router } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import type { PageProps } from '@/types';

export function AppLayout({ children }: PropsWithChildren) {
    const { auth } = usePage<PageProps>().props;

    const handleLogout = () => {
        router.post('/logout');
    };

    return (
        <div className="min-h-screen bg-background">
            <nav className="border-b border-border bg-card">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="flex h-16 items-center justify-between">
                        <div className="flex items-center gap-8">
                            <Link
                                href="/dashboard"
                                className="text-xl font-bold text-foreground"
                            >
                                Laravel
                            </Link>
                            <div className="flex items-center gap-4">
                                <Link
                                    href="/dashboard"
                                    className="text-sm text-muted-foreground hover:text-foreground"
                                >
                                    Dashboard
                                </Link>
                                {auth.user?.is_admin && (
                                    <Link
                                        href="/invites"
                                        className="text-sm text-muted-foreground hover:text-foreground"
                                    >
                                        Invites
                                    </Link>
                                )}
                            </div>
                        </div>
                        <div className="flex items-center gap-4">
                            <span className="text-sm text-muted-foreground">
                                {auth.user?.name}
                            </span>
                            <Button variant="outline" size="sm" onClick={handleLogout}>
                                Logout
                            </Button>
                        </div>
                    </div>
                </div>
            </nav>
            <main className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                {children}
            </main>
        </div>
    );
}
