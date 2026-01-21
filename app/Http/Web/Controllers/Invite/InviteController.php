<?php

declare(strict_types=1);

namespace App\Http\Web\Controllers\Invite;

use App\Actions\Invite\AcceptInviteAction;
use App\Actions\Invite\CreateInviteAction;
use App\Actions\Invite\DeleteInviteAction;
use App\Actions\Invite\ResendInviteAction;
use App\Data\Invite\AcceptInviteData;
use App\Data\Invite\CreateInviteData;
use App\Data\Invite\InviteData;
use App\Data\UserData;
use App\Http\Web\Requests\Invite\AcceptInviteRequest;
use App\Http\Web\Requests\Invite\CreateInviteRequest;
use App\Models\UserInvite;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use OybekDaniyarov\LaravelTrpc\Attributes\TypedRoute;

class InviteController
{
    #[TypedRoute(response: InviteData::class)]
    public function index(): Response
    {
        $invites = UserInvite::query()
            ->with('inviter')
            ->latest()
            ->get()
            ->map(fn (UserInvite $invite) => InviteData::fromModel($invite));

        return Inertia::render('invites/index', [
            'invites' => $invites,
        ]);
    }

    #[TypedRoute(request: CreateInviteData::class)]
    public function store(CreateInviteRequest $request, CreateInviteAction $action): RedirectResponse
    {
        $action(CreateInviteData::from($request->validated()), $request->user());

        return back()->with('success', 'Invite sent successfully.');
    }

    #[TypedRoute(response: InviteData::class)]
    public function show(string $token): Response|RedirectResponse
    {
        $invite = UserInvite::where('token', $token)->first();

        if (! $invite || ! $invite->isValid()) {
            return redirect()->route('login')->with('error', 'This invite link is invalid or has expired.');
        }

        return Inertia::render('invites/accept', [
            'invite' => InviteData::fromModel($invite),
            'token' => $token,
        ]);
    }

    #[TypedRoute(request: AcceptInviteData::class, response: UserData::class)]
    public function accept(AcceptInviteRequest $request, AcceptInviteAction $action): RedirectResponse
    {
        $action(AcceptInviteData::from($request->validated()));

        return redirect()->route('dashboard')->with('success', 'Welcome! Your account has been created.');
    }

    public function resend(UserInvite $invite, ResendInviteAction $action): RedirectResponse
    {
        $action($invite);

        return back()->with('success', 'Invite resent successfully.');
    }

    public function destroy(UserInvite $invite, DeleteInviteAction $action): RedirectResponse
    {
        $action($invite);

        return back()->with('success', 'Invite deleted successfully.');
    }
}
