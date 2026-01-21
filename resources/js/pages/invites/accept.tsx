import { Head, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { GuestLayout } from '@/layouts/guest-layout';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { route, type RequestOf, type ResponseOf } from '@/api';

type Invite = ResponseOf<'invites.accept'>;

interface Props {
    invite: Invite;
    token: string;
}

type AcceptInviteForm = RequestOf<'invites.accept.store'> & { password_confirmation: string };

export default function AcceptInvite({ invite, token }: Props) {
    const form = useForm<AcceptInviteForm>({
        token,
        name: '',
        password: '',
        password_confirmation: '',
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post(route('invites.accept.store'));
    };

    return (
        <GuestLayout>
            <Head title="Accept Invitation" />

            <Card>
                <CardHeader>
                    <CardTitle className="text-2xl">Accept Invitation</CardTitle>
                    <CardDescription>
                        You&apos;ve been invited to join. Create your account below.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div className="mb-4 p-3 bg-muted rounded-md">
                        <p className="text-sm">
                            <span className="text-muted-foreground">Email:</span>{' '}
                            <span className="font-medium">{invite.email}</span>
                        </p>
                    </div>

                    <form onSubmit={submit} className="space-y-4">
                        <div className="space-y-2">
                            <Label htmlFor="name">Name</Label>
                            <Input
                                id="name"
                                type="text"
                                value={form.data.name}
                                onChange={(e) => form.setData('name', e.target.value)}
                                placeholder="John Doe"
                                autoComplete="name"
                                autoFocus
                            />
                            {form.errors.name && (
                                <p className="text-sm text-destructive">{form.errors.name}</p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="password">Password</Label>
                            <Input
                                id="password"
                                type="password"
                                value={form.data.password}
                                onChange={(e) => form.setData('password', e.target.value)}
                                autoComplete="new-password"
                            />
                            {form.errors.password && (
                                <p className="text-sm text-destructive">{form.errors.password}</p>
                            )}
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="password_confirmation">Confirm Password</Label>
                            <Input
                                id="password_confirmation"
                                type="password"
                                value={form.data.password_confirmation}
                                onChange={(e) => form.setData('password_confirmation', e.target.value)}
                                autoComplete="new-password"
                            />
                            {form.errors.password_confirmation && (
                                <p className="text-sm text-destructive">{form.errors.password_confirmation}</p>
                            )}
                        </div>

                        {form.errors.token && (
                            <p className="text-sm text-destructive">{form.errors.token}</p>
                        )}

                        <Button type="submit" className="w-full" disabled={form.processing}>
                            {form.processing ? 'Creating account...' : 'Create account'}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </GuestLayout>
    );
}
