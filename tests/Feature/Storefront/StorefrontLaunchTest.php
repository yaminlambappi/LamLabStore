<?php

use App\Mail\ProjectLeadAcknowledgementMail;
use App\Mail\ProjectLeadReceivedMail;
use App\Models\Post;
use App\Models\ProjectLead;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

it('lists offers immediately after the hero with booking and detail links', function () {
    $response = $this->get('/')->assertOk()
        ->assertSeeInOrder(['id="studio-title"', 'id="offers-heading"', 'AI promo video, 15s', '$149', '$249', '$450 setup + $49/month', '$400', 'from $1,500'], false)
        ->assertSee(route('storefront.inquiry', ['offer' => 'sci-fi-teaser']), false)
        ->assertSee(route('storefront.inquiry', ['offer' => 'custom-system']), false)
        ->assertSee(route('storefront.offers.show', 'ai-video-trailers'), false)
        ->assertSee('data-offer-carousel', false)
        ->assertSee('class="offer-object offer-slide is-active"', false)
        ->assertSee('data-service-slider', false)
        ->assertSee('data-service-filter="all"', false)
        ->assertSeeInOrder(['id="services"', 'class="service-panel is-active" data-service-panel', 'Backend and API engineering'], false)
        ->assertSeeInOrder(['id="process-heading"', 'id="services"', 'Custom software development'], false);

    preg_match('/<article class="offer-object offer-slide is-active"[^>]*>(.*?)<\/article>/s', $response->getContent(), $activeOffer);
    expect($activeOffer[1] ?? '')->toContain('Launch a landing page in 5 days');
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

    expect(substr_count($response->getContent(), 'class="disclosure-q"'))->toBe(5);
    $this->get('/sitemap.xml')->assertSee(route('storefront.offers.show', $slug), false);
})->with([
    ['ai-video-trailers', 'AI promo video for your launch', 'sci-fi-teaser'],
    ['website-chatbots', 'Answer questions with a website AI chatbot', 'website-chatbot'],
    ['landing-pages', 'Launch a landing page in 5 days', 'landing-page'],
    ['custom-systems', 'Build a system for your workflow', 'custom-system'],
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
        'category' => 'Promo video',
        'orientation' => 'portrait',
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
        $this->get('/demos?category=Chatbot')->assertDontSee('Fixture clip');
        $this->get('/demos?category=Promo%20video')->assertSee('width="720" height="1280"', false);
        $this->get('/offers/ai-video-trailers')->assertSee('Fixture clip')->assertDontSee('Free 10-second sample');
        $this->get('/offers/website-chatbots')->assertDontSee('Fixture clip');
        $this->get('/')->assertSee(route('storefront.demos'))->assertSee('Fixture clip');
        $this->get('/sitemap.xml')->assertSee(route('storefront.demos'));
    } finally {
        File::delete(public_path('demos/' . $video), public_path('demos/' . $poster));
    }
});

it('applies the Insights flag to links, the index, articles and the sitemap', function () {
    $post = Post::factory()->create();
    config(['storefront_launch.insights_enabled' => false]);
    $this->get('/')->assertDontSee('href="' . url('/blog') . '"', false);
    $this->get('/blog')->assertNotFound();
    $this->get($post->url())->assertNotFound();
    $this->get('/sitemap.xml')->assertDontSee('/blog');

    config(['storefront_launch.insights_enabled' => true]);
    app()->forgetScopedInstances();
    $this->get('/')->assertSee('href="' . url('/blog') . '"', false);
    $this->get('/blog')->assertOk();
    $this->get($post->url())->assertOk();
    $this->get('/sitemap.xml')->assertSee($post->url());
});

it('keeps the configured engineer line on the portfolio', function () {
    config(['storefront_launch.engineer_availability_line' => 'New project availability is confirmed by email.']);
    $this->get('/portfolio')->assertSee('New project availability is confirmed by email.')
        ->assertDontSee('only when they are ready to be published');
});

it('offers a comparison index and routes old library links to support', function () {
    $this->get('/offers')->assertOk()
        ->assertSeeInOrder(['$450', '$400', '$1,500', '$149', '$249'])
        ->assertDontSee('data-offer-carousel', false);
    $this->get('/account')->assertRedirect('/contact?type=support');
    $this->get('/account/library')->assertRedirect('/contact?type=support');
    $this->get('/offers/custom-systems')->assertSee('Free 10-second workflow walkthrough on request');
    $this->get('/start?offer=custom-system&sample=1')->assertSee('I would like a free 10-second sample.');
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
