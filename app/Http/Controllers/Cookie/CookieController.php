<?php

namespace App\Http\Controllers\Cookie;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CookieController extends Controller
{
    public function setuju(Request $request)
    {
        $action = $request->input('action');

        if ($action === 'accept') {
            $preferences = [
                'essential' => true,
                'functional' => true,
                'performance' => true,
            ];
        } elseif ($action === 'reject') {
            $preferences = [
                'essential' => true,
                'functional' => false,
                'performance' => false,
            ];
        } elseif ($action === 'save') {
            $preferences = [
                'essential' => true,
                'functional' => $request->boolean('functional'),
                'performance' => $request->boolean('performance'),
            ];
        } else {
            return redirect()->back();
        }

        return redirect()->back()->withCookie(
            cookie(
                'astera_cookie_notice',
                json_encode($preferences),
                60 * 24 * 365
            )
        );
    }
}