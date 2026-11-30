<?php

namespace App\Http\Controllers;

/**
 * Fixed company / policy pages required by the payment gateway (Safepay)
 * website checklist: contact details, complaints handling, and delivery &
 * cancellation terms for HamQadam's digital packages.
 */
class LegalPageController extends Controller
{
    public const COMPANY = [
        'name' => 'Hamqadam App (Private) Limited',
        'brand' => 'HamQadam',
        'cuin' => '0354378',
        'incorporated' => '4 September 2026',
        'secp_verify' => 'https://leap.secp.gov.pk/#/verify-company-info/0354378',
        'address' => 'Office # 2B, Jamshed Market, Pakistani Bazar, Baghbanpura, Lahore, Pakistan',
        'phone' => '+92 307 5298715',
        'phone_local' => '0307-5298715',
        'whatsapp' => '923075298715',
        'email' => 'info@hamqadam.com',
        'hours' => 'Monday – Saturday, 10:00 AM – 6:00 PM (PKT, GMT+5)',
        'map' => 'https://maps.google.com/?q=Jamshed+Market+Pakistani+Bazar+Baghbanpura+Lahore',
    ];

    public function contact()
    {
        return view('frontend.legal.contact', ['c' => self::COMPANY]);
    }

    public function complaints()
    {
        return view('frontend.legal.policy', ['c' => self::COMPANY, 'page' => 'complaints']);
    }

    public function delivery()
    {
        return view('frontend.legal.policy', ['c' => self::COMPANY, 'page' => 'delivery']);
    }
}
