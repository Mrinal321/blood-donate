<?php

namespace App\Http\Controllers;

use App\Models\Blood;
use Illuminate\Http\Request;

use Carbon\Carbon;

class DonnerController extends Controller
{
    /**
     * Display a listing of the donors.
     */
    public function index(Request $request)
    {
        // Start a query
        $query = Blood::query();

        // 🔍 Filter by blood group
        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        // 🔍 Filter by active status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereDate('donate_date_availabel', '<=', Carbon::today());
            } elseif ($request->status === 'not_active') {
                $query->whereDate('donate_date_availabel', '>', Carbon::today());
            }
        }

        // Get results
        $donors = $query->orderBy('id', 'desc')->get();

        return view('donors.index', compact('donors'));
    }

    /**
     * Show the form for creating a new donor.
     */
    public function create()
    {
        return view('donors.create');
    }

    /**
     * Store a newly created donor in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'blood_group' => 'required|string|max:5',
            'occupation' => 'nullable|string|max:255',
            'phone_number' => 'required|string|max:20',
            'sex' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'donate_date_availabel' => 'nullable|date',
            'email' => 'required|email|unique:bloods,email',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            $validated['picture'] = $request->file('picture')->store('donors', 'public');
        }

        Blood::create($validated);

        return redirect()->route('donors.index')->with('success', 'Donor added successfully!');
    }

    /**
     * Display the specified donor.
     */
    public function show(Blood $donor)
    {
        return view('donors.show', compact('donor'));
    }

    /**
     * Show the form for editing the specified donor.
     */
    public function edit(Blood $donor)
    {
        return view('donors.edit', compact('donor'));
    }

    /**
     * Update the specified donor in storage.
     */
    public function update(Request $request, Blood $donor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'blood_group' => 'required|string|max:5',
            'occupation' => 'nullable|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'donate_date_availabel' => 'nullable|date',
            'email' => 'required|email|unique:bloods,email,' . $donor->id,
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            $validated['picture'] = $request->file('picture')->store('donors', 'public');
        }

        $donor->update($validated);

        return redirect()->route('donors.index')->with('success', 'Donor updated successfully!');
    }

    /**
     * Remove the specified donor from storage.
     */
    public function destroy(Blood $donor)
    {
        $donor->delete();
        return redirect()->route('donors.index')->with('success', 'Donor deleted successfully!');
    }
}
