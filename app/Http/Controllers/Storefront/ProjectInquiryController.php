<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\ProjectInquiryRequest;
use App\Mail\ProjectLeadReceivedMail;
use App\Models\ProjectLead;
use App\Models\Service;
use App\Settings\GeneralSettings;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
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
            'seo' => $seo,
            'services' => Service::published()->orderBy('sort_order')->get(),
            'formToken' => encrypt((string) time()),
        ]);
    }

    public function store(ProjectInquiryRequest $request, GeneralSettings $settings): RedirectResponse
    {
        $success = redirect()->route('storefront.inquiry')->with('status', 'Thank you. Your inquiry has been received, and you will get a reply by email.');

        if ($request->looksAutomated()) {
            return $success;
        }

        $service = Service::published()->find($request->input('service_id'));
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
            'status' => $spam ? 'spam' : 'new',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 490, ''),
        ]);

        if ($spam) {
            return $success;
        }

        try {
            if ($to = $settings->notificationAddress()) {
                Mail::to($to)->queue(new ProjectLeadReceivedMail($lead));
            }
        } catch (\Throwable $e) {
            Log::error('Project lead notification failed', ['lead' => $lead->id, 'error' => $e->getMessage()]);
        }

        return $success;
    }
}
