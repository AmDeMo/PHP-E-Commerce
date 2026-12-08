<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoCodeController extends Controller
{
    public function index(): View
    {
        $promos = PromoCode::latest()->get();

        return view('admin.promos.index', compact('promos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'alpha_dash', 'unique:promo_codes,code'],
            'discount_percent' => ['required', 'integer', 'min:1', 'max:90'],
            'expires_at' => ['nullable', 'date', 'after:today'],
        ]);

        PromoCode::create([
            'code' => strtoupper($data['code']),
            'discount_percent' => (int) $data['discount_percent'],
            'is_active' => true,
            'expires_at' => $data['expires_at'] ?? null,
        ]);

        return back()->with('success', 'Promo code created.');
    }

    public function toggle(PromoCode $promoCode): RedirectResponse
    {
        $promoCode->update(['is_active' => ! $promoCode->is_active]);

        return back()->with('success', "Promo code {$promoCode->code} status updated.");
    }

    public function destroy(PromoCode $promoCode): RedirectResponse
    {
        $promoCode->delete();

        return back()->with('success', 'Promo code deleted.');
    }
}
