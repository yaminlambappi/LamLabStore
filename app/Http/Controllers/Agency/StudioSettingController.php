<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudioSettingRequest;
use App\Models\StudioSetting;
use Illuminate\Http\RedirectResponse;

class StudioSettingController extends Controller
{
    public function edit()
    {
        return view('agency.admin.settings', ['studio' => StudioSetting::current()]);
    }

    public function update(StudioSettingRequest $request): RedirectResponse
    {
        StudioSetting::current()->update($request->payload());
        flash()->success('Homepage settings saved.');

        return back();
    }
}
