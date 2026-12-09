<?php

use App\Mail\ProjectLeadAcknowledgementMail;
use App\Mail\ProjectLeadReceivedMail;
use App\Models\PortfolioProfile;
use App\Models\Post;
use App\Models\ProjectLead;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

it('lists offers after services with booking and detail links', function () {
    $this->get('/')->assertOk()
        ->assertSeeInOrder(['id="services-heading"', 'id="offers-heading"', 'AI sci-fi teaser, 15s', '$149', '$249', '$450 setup + $49/month', '$400', 'from $1,500'], false)
        ->assertSee(route('storefront.inquiry', ['offer' => 'sci-fi-teaser']), false)
        ->assertSee(route('storefront.inquiry', ['offer' => 'custom-system']), false)
        ->assertSee(route('storefront.offers.show', 'ai-video-trailers'), false);
});

it('publishes each offer detail with metadata, five FAQs, payment terms and booking links', function (string $slug, string $title, string $package) {
    $response = $this->get('/offers/' . $slug)->assertOk()
        ->assertSee($title)
        ->assertSee('property="og:title"', false)
        ->assertSee('<meta name="description"', false)
        ->assertSee('"@type":"Service"', false)
        ->assertSee('Two revision rounds')
        ->assertSee('A 50% deposit starts the work.')
        ->assertSee('Payment details are sent with your written scope.')
        ->assertSee(route('storefront.inquiry', ['offer' => $package]), false);

    expect(substr_count($response->getContent(), '<details'))->toBe(5);
    $this->get('/sitemap.xml')->assertSee(route('storefront.offers.show', $slug), false);
})->with([
    ['ai-video-trailers', 'AI sci-fi teasers and trailers', 'sci-fi-teaser'],
    ['website-chatbots', 'Website AI chatbots', 'website-chatbot'],
    ['landing-pages', 'Landing pages', 'landing-page'],
]);

it('links to configured payment instructions and rejects unknown offer pages', function () {
    config(['offers.payment_instructions_url' => 'https://example.com/instructions']);
    $this->get('/offers/landing-pages')->assertOk()
        ->assertSee('https://example.com/instructions')
        ->assertDontSee('Payment details are sent with your written scope.');
    $this->get('/offers/unknown')->assertNotFound();
});

it('keeps the video gallery hidden until the video and poster are present', function () {
    $basename = 'gallery-test-' . Str::uuid();
    $video = $basename . '.mp4';
    $poster = $basename . '.webp';
    config(['demos' => [[
        'title' => 'Fixture clip',
        'description' => 'A short video used in the gallery test.',
        'duration' => '15s',
        'video' => $video,
        'poster' => $poster,
    ]]]);

    $this->get('/demos')->assertOk()->assertSee('noindex, nofollow')->assertDontSee('<video', false);
    $this->get('/')->assertDontSee(route('storefront.demos'));
    $this->get('/sitemap.xml')->assertDontSee(route('storefront.demos'));

    try {
        File::put(public_path('demos/' . $video), 'test video');
        $this->get('/demos')->assertDontSee('<video', false);

        File::put(public_path('demos/' . $poster), 'test poster');
        $this->get('/demos')->assertOk()
            ->assertSee('Sample work')
            ->assertSee('Fixture clip')
            ->assertSee('loading="lazy" preload="none" playsinline', false)
            ->assertSee('poster="' . asset('demos/' . $poster) . '"', false);
        $this->get('/')->assertSee(route('storefront.demos'));
        $this->get('/sitemap.xml')->assertSee(route('storefront.demos'));
    } finally {
        File::delete(public_path('demos/' . $video), public_path('demos/' . $poster));
    }
});

it('gates the main Insights link and homepage writing on the flag and published posts', function () {
    $navLink = '/<nav class="studio-nav"[^>]*>(?:(?!<\/nav>).)*>Insights<\/a>/s';
    config(['storefront_launch.insights_enabled' => true]);
    $empty = $this->get('/')->assertDontSee('Latest writing');
    expect($empty->getContent())->not->toMatch($navLink);

    $post = Post::factory()->create();
    app()->forgetScopedInstances();
    config(['storefront_launch.insights_enabled' => false]);
    $hidden = $this->get('/')->assertDontSee('Latest writing');
    expect($hidden->getContent())->not->toMatch($navLink);
    $this->get($post->url())->assertOk();

    config(['storefront_launch.insights_enabled' => true]);
    $visible = $this->get('/')->assertSee('Latest writing');
    expect($visible->getContent())->toMatch($navLink);
});

it('uses the configured engineer line on the homepage and portfolio', function () {
    $profile = PortfolioProfile::current();
    $this->get('/')->assertSee($profile->introduction);
    config(['storefront_launch.engineer_availability_line' => 'New project availability is confirmed by email.']);

    foreach (['/', '/portfolio'] as $url) {
        $this->get($url)->assertSee('New project availability is confirmed by email.')
            ->assertDontSee('only when they are ready to be published');
    }
});

it('prefills the offer, saves the booking and queues both emails', function () {
    Mail::fake();
    $this->get('/start?offer=website-chatbot')->assertOk()
        ->assertSee('<option value="website-chatbot" selected>', false);
    $this->get('/start?offer%5B%5D=website-chatbot')->assertOk()
        ->assertDontSee('<option value="website-chatbot" selected>', false);

    $deadline = today()->addWeek()->toDateString();
    $this->post('/start', bookingInquiry([
        'offer' => 'website-chatbot',
        'budget' => '250_499',
        'deadline' => $deadline,
        'reference_url' => 'https://example.com/brief',
    ]))->assertRedirect('/start')->assertSessionHas('status');

    $this->get('/start')->assertSee('Inquiry received');
    $lead = ProjectLead::sole();
    expect($lead->offer_slug)->toBe('website-chatbot')
        ->and($lead->offer_name)->toBe('Website AI chatbot')
        ->and($lead->budget)->toBe('250_499')
        ->and($lead->deadline)->toBe($deadline)
        ->and($lead->reference_url)->toBe('https://example.com/brief');

    Mail::assertQueued(ProjectLeadReceivedMail::class, fn ($mail) => $mail->hasTo('hello@lamlab.me') && $mail->lead->is($lead));
    Mail::assertQueued(ProjectLeadAcknowledgementMail::class, fn ($mail) => $mail->hasTo($lead->email));
    (new ProjectLeadAcknowledgementMail)->assertSeeInText('reply within 24 hours');
});

it('validates booking fields and retains the inquiry spam controls', function () {
    Mail::fake();
    $this->postJson('/start', bookingInquiry([
        'offer' => 'unknown',
        'deadline' => today()->subDay()->toDateString(),
        'reference_url' => 'ftp://example.com/brief',
    ]))->assertUnprocessable()->assertJsonValidationErrors(['offer', 'deadline', 'reference_url']);

    $this->postJson('/start', bookingInquiry(['website' => 'filled by a bot']))
        ->assertUnprocessable()->assertJsonValidationErrors('website');
    $this->post('/start', bookingInquiry(['form_token' => encrypt((string) time())]))
        ->assertRedirect('/start');

    expect(ProjectLead::count())->toBe(0);
    Mail::assertNothingQueued();
});

it('keeps the intake submission rate limit', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->postJson('/start')->assertUnprocessable();
    }

    $this->postJson('/start')->assertTooManyRequests();
});

function bookingInquiry(array $overrides = []): array
{
    return $overrides + [
        'name' => 'Sample Inquiry',
        'email' => 'inquiry@example.com',
        'description' => 'I need an inquiry form for a website launch.',
        'form_token' => encrypt((string) (time() - 10)),
    ];
}
