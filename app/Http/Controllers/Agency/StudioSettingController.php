<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudioSettingRequest;
use App\Models\StudioSetting;
use App\Services\Content\StorefrontContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class StudioSettingController extends Controller
{
    public function edit()
    {
        return view('agency.admin.settings', [
            'studio' => StudioSetting::current(),
            'copyFields' => StorefrontContent::launchDefaults()['studio']['page_copy'],
        ]);
    }

    public function update(StudioSettingRequest $request): RedirectResponse
    {
        $data = $request->payload();
        $upload = $request->file('hero_video');
        if ($upload) {
            $data['hero_video_path'] = $upload->store('studio/hero', 'public');
            if (! $data['hero_video_path']) {
                throw ValidationException::withMessages(['hero_video' => 'The video could not be saved. Please try again.']);
            }
        } elseif ($request->boolean('reset_hero_video')) {
            $data['hero_video_path'] = null;
        }

        try {
            $previous = DB::transaction(function () use ($data) {
                $studio = StudioSetting::query()->lockForUpdate()->firstOrFail();
                $previous = $studio->hero_video_path;
                foreach (['page_copy', 'page_sections'] as $field) {
                    if (array_key_exists($field, $data)) {
                        $data[$field] = array_replace($studio->$field ?? [], $data[$field]);
                    }
                }
                $studio->update($data);

                return $previous;
            });
        } catch (Throwable $exception) {
            if ($upload) {
                Storage::disk('public')->delete($data['hero_video_path']);
            }
            throw $exception;
        }

        if ($previous && array_key_exists('hero_video_path', $data)) {
            Storage::disk('public')->delete($previous);
        }

        flash()->success('Homepage settings saved.');

        return back();
    }
}
