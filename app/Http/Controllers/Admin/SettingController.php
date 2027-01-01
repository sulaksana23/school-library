<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\LibrarySettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        LibrarySettings::save($request->validate([
            'name' => ['required', 'string', 'max:60'],
            'loan_days' => ['required', 'integer', 'between:1,365'],
            'max_books' => ['required', 'integer', 'between:1,50'],
            'renewal_days' => ['required', 'integer', 'between:1,365'],
            'max_renewals' => ['required', 'integer', 'between:0,20'],
            'fine_per_day' => ['required', 'integer', 'between:0,1000000'],
        ]));

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
