<?php

declare(strict_types=1);

namespace Modules\Conversations\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Conversations\Requests\AuthorizeBroadcastChannelRequest;
use Modules\Conversations\Services\PrivateChannelAuthorizationService;

final class BroadcastAuthorizationController extends Controller
{
    public function __invoke(
        AuthorizeBroadcastChannelRequest $request,
        PrivateChannelAuthorizationService $service,
    ): JsonResponse {
        /** @var \App\Models\User $user */
        $user = $request->user();

        return response()->json($service->authorize(
            $user,
            (string) $request->validated('socket_id'),
            (string) $request->validated('channel_name'),
        ));
    }
}
