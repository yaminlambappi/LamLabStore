<x-mail::message>
# New project inquiry

**{{ $lead->name }}** @if ($lead->company) ({{ $lead->company }}) @endif
{{ $lead->email }}

@if ($lead->service_name)
Service: {{ $lead->service_name }}
@endif
@if ($lead->budget)
Budget: {{ \App\Models\ProjectLead::BUDGETS[$lead->budget] ?? $lead->budget }}
@endif
@if ($lead->timeline)
Timeline: {{ \App\Models\ProjectLead::TIMELINES[$lead->timeline] ?? $lead->timeline }}
@endif

{{ $lead->description }}

<x-mail::button :url="route('project-leads.show', $lead)">
Open in admin
</x-mail::button>
</x-mail::message>
