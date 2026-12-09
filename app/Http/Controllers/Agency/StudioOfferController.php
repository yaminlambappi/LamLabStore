<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudioOfferRequest;
use App\Models\StudioOffer;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudioOfferController extends Controller
{
    public function index()
    {
        return view('agency.admin.offers.index', ['offers' => StudioOffer::with('tiers')->orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('agency.admin.offers.form', ['offer' => new StudioOffer(['artwork' => 'offer-system.svg', 'demo_category' => 'Web'])]);
    }

    public function edit(StudioOffer $offer)
    {
        return view('agency.admin.offers.form', compact('offer'));
    }

    public function store(StudioOfferRequest $request)
    {
        return $this->save($request, new StudioOffer);
    }

    public function update(StudioOfferRequest $request, StudioOffer $offer)
    {
        return $this->save($request, $offer);
    }

    public function destroy(StudioOffer $offer)
    {
        $path = DB::transaction(function () use ($offer) {
            $record = StudioOffer::lockForUpdate()->findOrFail($offer->id);
            $record->delete();

            return $record->media_path;
        });
        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('offers.index')->with('status', 'Offer removed.');
    }

    private function save(StudioOfferRequest $request, StudioOffer $offer)
    {
        $data = $request->validated();
        $file = $request->file('media');
        $path = $file?->store('offers', 'public');
        abort_if($file && ! $path, 500, 'The media upload could not be stored.');
        $previous = null;

        try {
            DB::transaction(function () use ($request, &$offer, $data, $file, $path, &$previous) {
                if ($offer->exists) {
                    $offer = StudioOffer::lockForUpdate()->findOrFail($offer->id);
                }
                $offer->fill(Arr::except($data, ['media', 'remove_media', 'tiers']));
                $offer->features = array_values(array_filter(array_map('trim', preg_split('/\R/', $data['features']))));
                $offer->faqs = array_values($data['faqs'] ?? []);
                $offer->steps = array_values($data['steps']);
                $offer->is_published = $request->boolean('is_published');
                if ($path || $request->boolean('remove_media')) {
                    $previous = $offer->media_path;
                    $offer->media_path = $path;
                    $offer->media_type = $file?->getMimeType();
                }
                $offer->show_in_gallery = $request->boolean('show_in_gallery');
                if ($offer->show_in_gallery && $offer->media_type !== 'video/mp4') {
                    throw ValidationException::withMessages(['media' => 'Upload an MP4 clip to list this offer in Sample work.']);
                }
                $offer->save();

                $keep = [];
                foreach (array_values($data['tiers']) as $index => $tier) {
                    $row = empty($tier['id']) ? $offer->tiers()->make(['booking_key' => (string) Str::uuid()]) : $offer->tiers()->findOrFail($tier['id']);
                    $row->fill(Arr::except($tier, 'id') + ['from' => false, 'monthly' => null, 'format' => null]);
                    $row->sort_order = $index;
                    $row->save();
                    $keep[] = $row->id;
                }
                $offer->tiers()->whereNotIn('id', $keep)->delete();
            });
        } catch (\Throwable $error) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $error;
        }
        if ($previous) {
            Storage::disk('public')->delete($previous);
        }

        return redirect()->route('offers.edit', $offer)->with('status', 'Offer saved.');
    }
}
