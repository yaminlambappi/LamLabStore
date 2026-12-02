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

    public bool $newsletter_enabled;

    public string $newsletter_title;

    public string $newsletter_body;

    public static function group(): string
    {
        return 'integrations';
    }
}
