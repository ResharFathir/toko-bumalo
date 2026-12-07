<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($data['email']))],
            ['name' => $data['name'] ?? null],
        );

        return back()->with('status', 'Berhasil berlangganan! Gunakan kode promo BUMALO10 saat checkout untuk diskon 10%.');
    }
}
