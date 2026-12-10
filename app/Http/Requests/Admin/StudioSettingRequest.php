<?php

namespace App\Http\Requests\Admin;

use App\Models\StudioSetting;
use Illuminate\Foundation\Http\FormRequest;

class StudioSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assistant_knowledge' => ['sometimes', 'array:' . implode(',', array_keys(StudioSetting::KNOWLEDGE_FIELDS))],
            'assistant_knowledge.*' => ['nullable', 'string', 'max:6000'],
            'page_copy' => ['sometimes', 'array:' . implode(',', array_keys(config('studio_stories')))],
            'page_copy.*' => ['required', 'string', 'max:1500'],
            'hero_video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:36864'],
            'reset_hero_video' => ['sometimes', 'boolean'],
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_body' => ['required', 'string', 'max:2000'],
            'intro' => ['required', 'string', 'max:3000'],
            'why_title' => ['nullable', 'array'],
            'why_title.*' => ['nullable', 'string', 'max:120'],
            'why_body' => ['nullable', 'array'],
            'why_body.*' => ['nullable', 'string', 'max:500'],
            'process_title' => ['nullable', 'array'],
            'process_title.*' => ['nullable', 'string', 'max:120'],
            'process_body' => ['nullable', 'array'],
            'process_body.*' => ['nullable', 'string', 'max:500'],
            'cta_title' => ['required', 'string', 'max:180'],
            'cta_body' => ['required', 'string', 'max:1000'],
            'cta_label' => ['required', 'string', 'max:80'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:320'],
        ];
    }

    public function payload(): array
    {
        $pairs = function (string $titles, string $bodies): array {
            $items = [];
            foreach ($this->input($titles, []) as $i => $title) {
                $title = trim((string) $title);
                $body = trim((string) ($this->input($bodies)[$i] ?? ''));
                if ($title !== '' && $body !== '') {
                    $items[] = ['title' => $title, 'body' => $body];
                }
            }

            return $items;
        };

        return [
            ...$this->safe()->only(['page_copy', 'assistant_knowledge']),
            'hero_eyebrow' => $this->input('hero_eyebrow'),
            'hero_title' => $this->input('hero_title'),
            'hero_body' => $this->input('hero_body'),
            'intro' => $this->input('intro'),
            'why_items' => $pairs('why_title', 'why_body'),
            'process_steps' => $pairs('process_title', 'process_body'),
            'cta_title' => $this->input('cta_title'),
            'cta_body' => $this->input('cta_body'),
            'cta_label' => $this->input('cta_label'),
            'seo_title' => $this->input('seo_title'),
            'seo_description' => $this->input('seo_description'),
            'show_services' => $this->boolean('show_services'),
            'show_projects' => $this->boolean('show_projects'),
            'show_skills' => $this->boolean('show_skills'),
            'show_founder' => $this->boolean('show_founder'),
            'show_insights' => $this->boolean('show_insights'),
            'show_products' => $this->boolean('show_products'),
            'show_testimonials' => $this->boolean('show_testimonials'),
        ];
    }
}
