<?php

use App\Models\StudioSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('publishes, retains, replaces and resets the homepage background video', function () {
    seedEmptyStorefront();
    Storage::fake('public');
    $this->actingAs(superAdmin());
    $studio = StudioSetting::current();
    $form = $studio->only(['hero_eyebrow', 'hero_title', 'hero_body', 'intro', 'cta_title', 'cta_body', 'cta_label']);
    $update = fn (array $changes) => $this->put(route('studio-settings.update'), $form + $changes);
    $upload = fn () => UploadedFile::fake()->create('clip.mp4', 1024, 'video/mp4');

    $update(['hero_video' => $upload()])->assertSessionHasNoErrors();
    $first = $studio->refresh()->hero_video_path;
    Storage::disk('public')->assertExists($first);
    $this->get('/')->assertOk()->assertSee($studio->heroVideoUrl());

    $update([])->assertSessionHasNoErrors();
    $update(['hero_video' => UploadedFile::fake()->create('bad.txt', 1, 'text/plain')])->assertSessionHasErrors('hero_video');
    expect($studio->refresh()->hero_video_path)->toBe($first);

    $update(['hero_video' => $upload()])->assertSessionHasNoErrors();
    $second = $studio->refresh()->hero_video_path;
    Storage::disk('public')->assertMissing($first)->assertExists($second);

    $update(['reset_hero_video' => 1])->assertSessionHasNoErrors();
    Storage::disk('public')->assertMissing($second);
    expect($studio->refresh()->hero_video_path)->toBeNull();
    $this->get('/')->assertOk()->assertDontSee('data-hero-video', false);
});
