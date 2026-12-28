<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\Api\V1\Rewards\PlatinumGiftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Website claim button for the free Platinum package. */
class PlatinumGiftController extends Controller
{
    public function claim(Request $request, PlatinumGiftService $gift): RedirectResponse
    {
        $back = redirect()->to(route('dashboard') . '#platinum-gift');

        try {
            $gift->claim($request->user());
        } catch (ApiException $e) {
            return $back->withErrors(['platinum_gift' => $e->getMessage()]);
        }

        return $back->with('success', translate('Congratulations! Your free Platinum package is now active.'));
    }
}
