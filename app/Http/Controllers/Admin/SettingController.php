<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::allCached();
        $bankAccounts = Setting::bankAccounts();

        return view('admin.settings.edit', compact('settings', 'bankAccounts'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:200'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'contact_whatsapp' => ['required', 'string', 'max:50'],
            'contact_address' => ['required', 'string', 'max:500'],
            'payment_instructions' => ['required', 'string', 'max:2000'],
            'ticket_terms' => ['required', 'string', 'max:2000'],
            'banks' => ['required', 'array', 'min:1'],
            'banks.*.bank_name' => ['required', 'string', 'max:100'],
            'banks.*.account_number' => ['required', 'string', 'max:60'],
            'banks.*.account_holder' => ['required', 'string', 'max:150'],
            'banks.*.is_active' => ['nullable', 'boolean'],
        ], [
            'banks.required' => 'Minimal harus ada 1 rekening bank pembayaran.',
        ]);

        foreach (['site_name', 'site_tagline', 'ticket_terms'] as $key) {
            Setting::setValue($key, $validated[$key], 'general');
        }

        foreach (['contact_email', 'contact_phone', 'contact_whatsapp', 'contact_address'] as $key) {
            Setting::setValue($key, $validated[$key], 'contact');
        }

        Setting::setValue('payment_instructions', $validated['payment_instructions'], 'payment', null, 'textarea');

        $normalizedBanks = [];
        foreach ($validated['banks'] as $bank) {
            $normalizedBanks[] = [
                'bank_name' => trim($bank['bank_name']),
                'account_number' => trim($bank['account_number']),
                'account_holder' => trim($bank['account_holder']),
                'is_active' => (bool) ($bank['is_active'] ?? false),
            ];
        }

        // Ensure at least one bank remains active
        if (collect($normalizedBanks)->where('is_active', true)->isEmpty()) {
            $normalizedBanks[0]['is_active'] = true;
        }

        Setting::setValue('payment_bank_accounts', $normalizedBanks, 'payment', 'Daftar Rekening Pembayaran', 'json');

        return back()->with('success', 'Pengaturan website dan rekening pembayaran berhasil disimpan.');
    }
}
