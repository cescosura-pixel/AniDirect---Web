<?php

namespace App\Http\Controllers\Coop;

use App\Http\Controllers\Controller;
use App\Models\ProduceListing;
use App\Services\ProduceListingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProduceListingController extends Controller
{
    public function __construct(
        private readonly ProduceListingService $listings
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('coop.inventory', [
            'listings'   => $this->listings->forOwner($user),
            'stats'      => $this->listings->statsForOwner($user),
            'categories' => ProduceListing::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'category'     => ['required', 'string', Rule::in(ProduceListing::CATEGORIES)],
            'stock_kg'     => ['required', 'integer', 'min:0'],
            'price_per_kg' => ['required', 'numeric', 'min:0.01'],
            'harvest_date' => ['nullable', 'date'],
            'notes'        => ['nullable', 'string', 'max:500'],
            'photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('produce-uploads', 'public');
        }

        unset($validated['photo']);

        $listing = $this->listings->create($request->user(), $validated);

        return redirect()
            ->route('coop.inventory')
            ->with('status', "Added “{$listing->name}” to your produce inventory.");
    }

    public function update(Request $request, ProduceListing $listing): RedirectResponse
    {
        $this->authorizeOwner($request, $listing);

        $isLocked = $this->listings->hasActiveOrders($listing);

        $rules = [
            'stock_kg'     => ['required', 'integer', 'min:0'],
            'harvest_date' => ['nullable', 'date'],
            'notes'        => ['nullable', 'string', 'max:500'],
            'photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];

        if (! $isLocked) {
            $rules['name']         = ['required', 'string', 'max:100'];
            $rules['category']     = ['required', 'string', Rule::in(ProduceListing::CATEGORIES)];
            $rules['price_per_kg'] = ['required', 'numeric', 'min:0.01'];
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('photo')) {
            if (! empty($listing->photo_path)) {
                Storage::disk('public')->delete($listing->photo_path);
            }

            $validated['photo_path'] = $request->file('photo')->store('produce-uploads', 'public');
        } elseif ($request->boolean('remove_photo') && ! empty($listing->photo_path)) {
            Storage::disk('public')->delete($listing->photo_path);
            $validated['photo_path'] = null;
        }

        unset($validated['photo'], $validated['remove_photo']);

        $updated = $this->listings->update($listing, $validated, $isLocked);

        return redirect()
            ->route('coop.inventory')
            ->with('status', "Updated “{$updated->name}”.");
    }

    public function destroy(Request $request, ProduceListing $listing): RedirectResponse
    {
        $this->authorizeOwner($request, $listing);

        if ($this->listings->hasOrderHistory($listing)) {
            return redirect()
                ->route('coop.inventory')
                ->withErrors(['listing' => 'Listings with order history cannot be deleted. Set stock to 0 to hide them from buyers instead.']);
        }

        if (! empty($listing->photo_path)) {
            Storage::disk('public')->delete($listing->photo_path);
        }

        $name = $listing->name;
        $listing->delete();

        return redirect()
            ->route('coop.inventory')
            ->with('status', "Deleted “{$name}”.");
    }

    private function authorizeOwner(Request $request, ProduceListing $listing): void
    {
        abort_unless((int) $listing->user_id === (int) $request->user()->id, 403);
    }
}