<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\ProjectInquiryRequest;
use App\Mail\ProjectLeadAcknowledgementMail;
use App\Mail\ProjectLeadReceivedMail;
use App\Models\ProjectLead;
use App\Models\Service;
use App\Support\OfferCatalog;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ProjectInquiryController extends Controller
{
    public function show()
    {
        $seo = Seo::make('Start a project', 'Tell LamLab what you need built. Engagements are scoped and quoted in writing.')
            ->canonical(route('storefront.inquiry'))
            ->breadcrumbs([['Home', route('storefront.home')], ['Start a project', route('storefront.inquiry')]]);

        return view('storefront.inquiry', [
            'assistantBrief' => Str::isUuid(request()->query('assistant')) ? Cache::get('assistant:draft:' . session()->getId() . ':' . request()->query('assistant'), '') : '',
            'seo' => $seo,
            'services' => Service::published()->orderBy('sort_order')->get(),
            'packages' => OfferCatalog::packages(),
            'formToken' => encrypt((string) time()),
        ]);
    }

    public function store(ProjectInquiryRequest $request): RedirectResponse
    {
        $success = redirect()->route('storefront.inquiry')->with('status', 'Thank you. Your inquiry has been received, and you will get a reply by email.');

        if ($request->looksAutomated()) {
            return $success;
        }

        $service = Service::published()->find($request->input('service_id'));
        $offerSlug = $request->validated('offer');
        $package = OfferCatalog::packages()[$offerSlug] ?? null;
        $spam = $request->looksLikeSpam();

        $lead = ProjectLead::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'company' => $request->input('company'),
            'service_id' => $service?->id,
            'service_name' => $service?->name,
            'description' => $request->input('description'),
            'budget' => $request->input('budget'),
            'timeline' => $request->input('timeline'),
            'offer_slug' => $offerSlug,
            'offer_name' => $package ? OfferCatalog::name($package) : null,
            'deadline' => $request->validated('deadline'),
            'reference_url' => $request->validated('reference_url'),
            'status' => $spam ? 'spam' : 'new',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 490, ''),
        ]);

        if ($spam) {
            return $success;
        }

        $messages = [
            [config('storefront_launch.project_inquiries_to'), new ProjectLeadReceivedMail($lead)],
            [$lead->email, new ProjectLeadAcknowledgementMail],
        ];

        foreach ($messages as [$recipient, $message]) {
            try {
                Mail::to($recipient)->queue($message);
            } catch (\Throwable $e) {
                Log::error('Project inquiry email could not be queued', [
                    'lead' => $lead->id,
                    'mailable' => $message::class,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $success;
    }
}
