import { Head, useForm, router } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { AppLayout } from '@/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Alert, AlertDescription } from '@/components/ui/alert';
import type { PageProps } from '@/types';
import { route, type RequestOf, type ResponseOf } from '@/api';

type Invite = ResponseOf<'invites.index'>;

interface Props extends PageProps {
    invites: Invite[];
}

export default function InvitesIndex({ invites, flash }: Props) {
    const form = useForm<RequestOf<'invites.store'>>({
        email: '',
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        form.post(route('invites.store'), {
            onSuccess: () => form.reset(),
        });
    };

    const handleResend = (inviteId: number) => {
        router.post(route('invites.resend', { invite: inviteId }));
    };

    const handleDelete = (inviteId: number) => {
        if (confirm('Are you sure you want to delete this invite?')) {
            router.delete(route('invites.destroy', { invite: inviteId }));
        }
    };

    const getStatusBadge = (status: string) => {
        const colors: Record<string, string> = {
            pending: 'bg-yellow-100 text-yellow-800',
            accepted: 'bg-green-100 text-green-800',
            expired: 'bg-red-100 text-red-800',
        };
        return colors[status] || 'bg-gray-100 text-gray-800';
    };

    return (
        <AppLayout>
            <Head title="Invites" />

            <div className="space-y-6">
                <div>
                    <h1 className="text-2xl font-bold">User Invites</h1>
                    <p className="text-muted-foreground">
                        Manage user invitations to join the platform
                    </p>
                </div>

                {flash?.success && (
                    <Alert>
                        <AlertDescription>{flash.success}</AlertDescription>
                    </Alert>
                )}

                {flash?.error && (
                    <Alert variant="destructive">
                        <AlertDescription>{flash.error}</AlertDescription>
                    </Alert>
                )}

                <Card>
                    <CardHeader>
                        <CardTitle>Send Invitation</CardTitle>
                        <CardDescription>
                            Invite a new user by entering their email address
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={submit} className="flex gap-4">
                            <div className="flex-1">
                                <Label htmlFor="email" className="sr-only">Email</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    value={form.data.email}
                                    onChange={(e) => form.setData('email', e.target.value)}
                                    placeholder="Enter email address"
                                />
                                {form.errors.email && (
                                    <p className="text-sm text-destructive mt-1">{form.errors.email}</p>
                                )}
                            </div>
                            <Button type="submit" disabled={form.processing}>
                                {form.processing ? 'Sending...' : 'Send Invite'}
                            </Button>
                        </form>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Invitations</CardTitle>
                        <CardDescription>
                            List of all sent invitations
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {invites.length === 0 ? (
                            <p className="text-muted-foreground text-center py-8">
                                No invitations sent yet
                            </p>
                        ) : (
                            <div className="divide-y">
                                {invites.map((invite) => (
                                    <div key={invite.id} className="py-4 flex items-center justify-between">
                                        <div>
                                            <p className="font-medium">{invite.email}</p>
                                            <p className="text-sm text-muted-foreground">
                                                Invited by {invite.inviter?.name ?? 'Unknown'} on{' '}
                                                {new Date(invite.created_at).toLocaleDateString()}
                                            </p>
                                        </div>
                                        <div className="flex items-center gap-4">
                                            <span className={`px-2 py-1 rounded-full text-xs font-medium ${getStatusBadge(invite.status)}`}>
                                                {invite.status}
                                            </span>
                                            {invite.status === 'pending' && (
                                                <div className="flex gap-2">
                                                    <Button
                                                        variant="outline"
                                                        size="sm"
                                                        onClick={() => handleResend(invite.id)}
                                                    >
                                                        Resend
                                                    </Button>
                                                    <Button
                                                        variant="destructive"
                                                        size="sm"
                                                        onClick={() => handleDelete(invite.id)}
                                                    >
                                                        Delete
                                                    </Button>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
