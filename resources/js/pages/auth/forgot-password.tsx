import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { GuestLayout } from '@/layouts/guest-layout';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { route, type RequestOf } from '@/api';

interface Props {
    status?: string;
}

export default function ForgotPassword({ status }: Props) {
    const form = useForm<RequestOf<'password.email'>>({
        email: '',
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post(route('password.email'));
    };

    return (
        <GuestLayout>
            <Head title="Forgot Password" />

            <Card>
                <CardHeader>
                    <CardTitle className="text-2xl">Forgot password</CardTitle>
                    <CardDescription>
                        Enter your email address and we will send you a password reset link
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    {status && (
                        <Alert className="mb-4">
                            <AlertDescription>{status}</AlertDescription>
                        </Alert>
                    )}

                    <form onSubmit={submit} className="space-y-4">
                        <div className="space-y-2">
                            <Label htmlFor="email">Email</Label>
                            <Input
                                id="email"
                                type="email"
                                value={form.data.email}
                                onChange={(e) => form.setData('email', e.target.value)}
                                placeholder="m@example.com"
                                autoComplete="email"
                                autoFocus
                            />
                            {form.errors.email && (
                                <p className="text-sm text-destructive">{form.errors.email}</p>
                            )}
                        </div>

                        <Button type="submit" className="w-full" disabled={form.processing}>
                            {form.processing ? 'Sending...' : 'Send reset link'}
                        </Button>
                    </form>

                    <div className="mt-4 text-center text-sm">
                        <Link
                            href={route('login')}
                            className="text-primary underline"
                        >
                            Back to login
                        </Link>
                    </div>
                </CardContent>
            </Card>
        </GuestLayout>
    );
}
