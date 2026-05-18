<?php

namespace App\Http\Controllers;

use App\Models\AccessLink;
use App\Services\AccessLinkService;
use App\Services\LuckyService;
use Inertia\Inertia;

class PageController extends Controller
{
    public function show(AccessLink $accessLink)
    {
        abort_unless($accessLink->isValid(), 403);

        return Inertia::render(
            'LuckyPage',
            [
                'token' => $accessLink->token,
                'result' => session('result'),
                'history' => $accessLink
                    ->results()
                    ->latest()
                    ->limit(3)
                    ->get(),
            ]
        );
    }

    public function play(AccessLink $accessLink, LuckyService $service)
    {
        abort_unless($accessLink->isValid(), 403);

        $result = $service->play();

        $accessLink->results()->create($result);

        return redirect()
            ->route('page.show', $accessLink)
            ->with('result',$result);
    }

    public function history(AccessLink $accessLink)
    {
        return Inertia::render(
            'LuckyPage',
            [
                'token' => $accessLink->token,

                'history' => $accessLink
                    ->results()
                    ->latest()
                    ->limit(3)
                    ->get(),
            ]
        );
    }

    public function generate(AccessLinkService $accessLinkService)
    {
        $accessLink = $accessLinkService->create(auth('web')->user());

        return redirect()->route('page.show', $accessLink);
    }

    public function regenerate(AccessLink $accessLink, AccessLinkService $accessLinkService)
    {
        abort_unless($accessLink->isValid(), 403);

        $regeneratedLink = $accessLinkService->regenerate($accessLink);

        return redirect()->route('page.show', $regeneratedLink);
    }

    public function deactivate(AccessLink $accessLink)
    {
        $accessLink->update([
            'is_active' => false,
        ]);

        return redirect()->route('dashboard');
    }
}
