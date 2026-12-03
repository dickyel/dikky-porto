<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.edit', [
            'profile' => SiteProfile::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'greeting' => ['required', 'string', 'max:255'],
            'headline' => ['required', 'string', 'max:255'],
            'hire_label' => ['required', 'string', 'max:100'],
            'hire_url' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $value = trim((string) $value);

                    if (str_starts_with($value, '#') || str_starts_with($value, '/')) {
                        return;
                    }

                    if (! filter_var($value, FILTER_VALIDATE_URL)) {
                        $fail('URL hire harus berupa link http(s), path, atau anchor (#).');

                        return;
                    }

                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

                    if (! in_array($scheme, ['http', 'https'], true)) {
                        $fail('URL hire hanya boleh memakai skema http atau https.');
                    }
                },
            ],
            'bio' => ['required', 'string'],
            'photo_file' => ['nullable', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'availability' => ['required', 'string', 'max:255'],
            'about_dark_1' => ['nullable', 'string'],
            'about_mute_1' => ['nullable', 'string'],
            'about_dark_2' => ['nullable', 'string'],
            'about_mute_2' => ['nullable', 'string'],
            'about_cta_label' => ['required', 'string', 'max:255'],
            'services_heading' => ['required', 'string', 'max:255'],
            'services_subtext' => ['nullable', 'string'],
            'services_button_label' => ['required', 'string', 'max:100'],
            'showcase_heading' => ['required', 'string', 'max:255'],
            'contact_eyebrow' => ['required', 'string', 'max:255'],
            'contact_heading' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
        ]);

        $profile = SiteProfile::current();

        if ($request->hasFile('photo_file')) {
            if (
                $profile->photo
                && ! str_starts_with($profile->photo, 'http')
                && str_starts_with($profile->photo, 'profiles/')
                && Storage::disk('public')->exists($profile->photo)
            ) {
                Storage::disk('public')->delete($profile->photo);
            }

            $data['photo'] = $request->file('photo_file')->store('profiles', 'public');
        }

        unset($data['photo_file']);

        $profile->update($data);

        return back()->with('success', 'Profil homepage berhasil diperbarui.');
    }
}
