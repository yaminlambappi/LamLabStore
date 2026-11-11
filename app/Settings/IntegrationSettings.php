<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Public integration identifiers only. API tokens and secrets are read from .env.
 */
class IntegrationSettings extends Settings
{
    public ?string $ga4_measurement_id;

    public ?string $plausible_domain;

    /** Public Gumroad storefront URL, e.g. https://lamlab.gumroad.com */
    public ?string $gumroad_store_url;

    public bool $newsletter_enabled;

    public string $newsletter_title;

    public string $newsletter_body;

    public static function group(): string
    {
        return 'integrations';
    }
}
