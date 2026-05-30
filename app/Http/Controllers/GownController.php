<?php

namespace App\Http\Controllers;

use App\Models\Gown;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GownController extends Controller
{
    public function __construct(
        private SupabaseStorageService $supabaseStorage
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gowns = Gown::paginate(10);

        return view('gowns.index', compact('gowns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gowns.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gown_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'size' => 'required|string|in:S,M,L,XL',
            'color' => 'required|string|max:255',
            'rental_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|string|in:Available,Rented,Maintenance',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image_path')) {
            try {
                $validated['image_path'] = $this->supabaseStorage->uploadGownImage(
                    $request->file('image_path')
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors([
                    'image_path' => $e->getMessage(),
                ]);
            }
        }

        Gown::create($validated);

        return redirect()->route('gowns.index')
            ->with('success', 'Gown created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gown $gown)
    {
        return view('gowns.show', compact('gown'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gown $gown)
    {
        return view('gowns.edit', compact('gown'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gown $gown)
    {
        $validated = $request->validate([
            'gown_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'size' => 'required|string|in:S,M,L,XL',
            'color' => 'required|string|max:255',
            'rental_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|string|in:Available,Rented,Maintenance',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image_path')) {
            try {
                $this->deleteStoredImage($gown->image_path);

                $validated['image_path'] = $this->supabaseStorage->uploadGownImage(
                    $request->file('image_path')
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors([
                    'image_path' => $e->getMessage(),
                ]);
            }
        }

        $gown->update($validated);

        return redirect()->route('gowns.index')
            ->with('success', 'Gown updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gown $gown)
    {
        $this->deleteStoredImage($gown->image_path);
        $gown->delete();

        return redirect()->route('gowns.index')
            ->with('success', 'Gown deleted successfully!');
    }

    private function deleteStoredImage(?string $imagePath): void
    {
        if (! $imagePath) {
            return;
        }

        if ($this->supabaseStorage->isSupabaseUrl($imagePath)) {
            $this->supabaseStorage->deleteByPublicUrl($imagePath);

            return;
        }

        Storage::disk('public')->delete($imagePath);
    }
}
