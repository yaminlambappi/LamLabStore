<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return DataTables::eloquent(Service::query()->with('category:id,name'))
                ->addColumn('service', fn (Service $service) => '<a href="' . route('services.edit', $service) . '" class="fw-bold text-gray-900 text-hover-primary">' . e($service->name) . '</a><div class="text-muted fs-7">' . e($service->category?->name) . '</div>')
                ->addColumn('status', fn (Service $service) => $service->is_published ? '<span class="badge badge-light-success">Published</span>' : '<span class="badge badge-light-secondary">Draft</span>')
                ->addColumn('action', fn (Service $service) => '<a href="' . route('services.edit', $service) . '" class="btn btn-light-primary btn-icon btn-sm"><i class="fas fa-edit"></i></a>')
                ->filterColumn('service', fn ($query, $keyword) => $query->where('name', 'like', "%{$keyword}%"))
                ->orderColumn('service', 'name $1')
                ->rawColumns(['service', 'status', 'action'])
                ->make(true);
        }

        return view('agency.admin.services.index');
    }

    public function create()
    {
        return view('agency.admin.services.form', [
            'service' => new Service(['is_published' => true, 'features' => [], 'faqs' => [], 'pricing_note' => 'Each engagement is scoped and quoted in writing.']),
            'categories' => ServiceCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = Service::create($request->payload() + [
            'image_path' => PublicUpload::store($request->file('image'), 'services'),
        ]);
        flash()->success('Service created.');

        return redirect()->route('services.edit', $service);
    }

    public function edit(Service $service)
    {
        return view('agency.admin.services.form', [
            'service' => $service,
            'categories' => ServiceCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($request->payload() + [
            'image_path' => PublicUpload::store($request->file('image'), 'services', $service->image_path),
        ]);
        flash()->success('Service updated.');

        return back();
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        flash()->success('Service deleted.');

        return redirect()->route('services.index');
    }
}
