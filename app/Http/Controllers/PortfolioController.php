<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Moment;
use App\Models\Certificate;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $moments = Moment::orderByDesc('is_featured')->latest()->get();
        $certificates = Certificate::orderBy('sort_order')->get();

        return view('portfolio.index', compact('profile', 'moments', 'certificates'));
    }

    public function edit()
    {
        $profile = Profile::firstOrFail();
        $moments = Moment::orderByDesc('is_featured')->latest()->get();
        $certificates = Certificate::orderBy('sort_order')->get();

        return view('profile.edit', compact('profile', 'moments', 'certificates'));
    }

    public function updateProfile(Request $request)
    {
        $profile = Profile::firstOrFail();

        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'tagline' => 'required|string|max:255',
            'bio' => 'required|string',
            'hero_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('hero_photo')) {
            $file = $request->file('hero_photo');
            $filename = 'hero-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/profile'), $filename);
            $validated['hero_photo'] = 'images/profile/' . $filename;
        }

        $profile->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Profil & VIP Pass berhasil diperbarui!');
    }

    public function storeMoment(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'event_name' => 'required|string|max:150',
            'location' => 'nullable|string|max:120',
            'event_date' => 'nullable|string|max:60',
            'category' => 'required|string|max:80',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('image');
        $filename = 'moment-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/moments'), $filename);

        Moment::create([
            'title' => $validated['title'],
            'event_name' => $validated['event_name'],
            'location' => $validated['location'] ?? 'Indonesia',
            'event_date' => $validated['event_date'] ?? '2026',
            'category' => $validated['category'],
            'image_path' => 'images/moments/' . $filename,
            'is_featured' => false,
        ]);

        return redirect()->route('profile.edit')->with('success', 'Foto momen baru berhasil ditambahkan ke galeri!');
    }

    public function storeCertificate(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'role_badge' => 'required|string|max:100',
            'organizer' => 'required|string|max:150',
            'category' => 'required|string|max:80',
            'date_label' => 'required|string|max:80',
            'location' => 'nullable|string|max:120',
            'credential_number' => 'nullable|string|max:100',
            'signatories' => 'nullable|string|max:200',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'cert-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/certificates'), $filename);
            $imagePath = 'images/certificates/' . $filename;
        }

        $nextOrder = (Certificate::max('sort_order') ?? 0) + 1;

        Certificate::create([
            'sort_order' => $nextOrder,
            'title' => $validated['title'],
            'role_badge' => $validated['role_badge'],
            'organizer' => $validated['organizer'],
            'category' => $validated['category'],
            'date_label' => $validated['date_label'],
            'location' => $validated['location'],
            'credential_number' => $validated['credential_number'],
            'signatories' => $validated['signatories'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'is_highlight' => false,
        ]);

        return redirect()->route('profile.edit')->with('success', 'Sertifikat baru berhasil diarsipkan!');
    }
}