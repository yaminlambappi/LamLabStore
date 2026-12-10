<?php

use App\Models\ProjectLead;
use App\Models\Service;
use App\Models\StudioOffer;
use App\Models\StudioSetting;
use App\Models\User;
use App\Services\Content\LamlabContentSeeder;
use App\Support\OfferCatalog;
use Illuminate\Support\Facades\File;

function contentSeeder(): LamlabContentSeeder
{
    return app(LamlabContentSeeder::class);
}

it('does not write on a dry run and is idempotent after a real run', function () {
    $before = StudioSetting::query()->firstOrFail()->hero_title;
    $user = User::factory()->create(['email' => 'keep-lead@example.com']);
    $lead = ProjectLead::query()->create([
        'name' => 'Keep Me',
        'email' => 'keep-lead@example.com',
        'description' => 'This operational lead must survive content seeding unchanged.',
    ]);

    $dry = contentSeeder()->run(['dry_run' => true]);
    expect($dry->changes())->toBeGreaterThan(0)
        ->and(StudioSetting::query()->firstOrFail()->hero_title)->toBe($before)
        ->and(Service::query()->where('slug', 'ai-chat-agent')->exists())->toBeFalse();

    $first = contentSeeder()->run();
    expect($first->changes())->toBeGreaterThan(0)
        ->and(StudioSetting::query()->firstOrFail()->hero_title)->toBe('Customers get an answer, even when you are closed.')
        ->and((int) Service::query()->where('slug', 'ai-chat-agent')->value('starting_price'))->toBe(299)
        ->and(Service::query()->where('slug', 'full-stack-web-development')->value('redirect_to'))->toBe('/services/web-applications')
        ->and(StudioOffer::query()->where('slug', 'landing-pages')->value('is_published'))->toBeFalse()
        ->and(OfferCatalog::price(OfferCatalog::packages()['starter-stack']))->toBe('$549')
        ->and(OfferCatalog::price(OfferCatalog::packages()['discovery-call']))->toBe('Free');

    $second = contentSeeder()->run();
    expect($second->changes())->toBe(0);

    expect(User::query()->whereKey($user->id)->value('email'))->toBe('keep-lead@example.com')
        ->and(ProjectLead::query()->count())->toBe(1)
        ->and($lead->fresh()->description)->toBe('This operational lead must survive content seeding unchanged.');
});

it('fails strict mode when a public field still has an owner placeholder', function () {
    $before = StudioSetting::query()->firstOrFail()->hero_title;
    $path = storage_path('framework/testing/lamlab-placeholder.json');
    File::ensureDirectoryExists(dirname($path));
    $raw = str_replace(
        'AI Chat Agent for your Website',
        'AI Chat Agent [[OWNER: confirm the name]]',
        File::get(database_path('content/lamlab.content.json')),
    );
    File::put($path, $raw);

    expect(fn () => contentSeeder()->run(['path' => $path, 'strict' => true]))
        ->toThrow(RuntimeException::class);

    expect(StudioSetting::query()->firstOrFail()->hero_title)->toBe($before)
        ->and(Service::query()->where('slug', 'ai-chat-agent')->exists())->toBeFalse();
});

it('rolls a snapshot back and deactivates a seeder row removed from the file', function () {
    $before = StudioSetting::query()->firstOrFail()->hero_title;
    $directory = storage_path('framework/testing/seed-backups');
    File::deleteDirectory($directory);

    $seeded = contentSeeder()->run(['snapshot' => true, 'backup_dir' => $directory]);
    expect($seeded->snapshotPath)->not->toBeNull()
        ->and(Service::query()->where('slug', 'ai-promo-video')->exists())->toBeTrue();

    contentSeeder()->rollback($seeded->snapshotPath);
    expect(StudioSetting::query()->firstOrFail()->hero_title)->toBe($before)
        ->and(Service::query()->where('slug', 'ai-promo-video')->exists())->toBeFalse();

    contentSeeder()->run();
    $document = json_decode(File::get(database_path('content/lamlab.content.json')), true, 512, JSON_THROW_ON_ERROR);
    $document['services'] = array_values(array_filter(
        $document['services'],
        fn (array $service) => $service['slug'] !== 'ai-promo-video',
    ));
    $path = storage_path('framework/testing/lamlab-without-video.json');
    File::put($path, json_encode($document));

    $trimmed = contentSeeder()->run(['path' => $path]);
    expect($trimmed->changes())->toBeGreaterThan(0)
        ->and(Service::query()->where('slug', 'ai-promo-video')->value('is_published'))->toBeFalse()
        ->and(Service::query()->where('slug', 'ai-chat-agent')->value('is_published'))->toBeTrue();
});
