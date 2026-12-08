<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Activity;
use App\Support\SettingsSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function edit()
    {
        $values = [];
        foreach (SettingsSchema::groups() as $group) {
            foreach (array_keys($group['fields']) as $key) {
                $values[$key] = Setting::get($key, SettingsSchema::defaults()[$key] ?? null);
            }
        }

        return view('admin.settings', [
            'groups' => SettingsSchema::groups(),
            'values' => $values,
        ]);
    }

    public function update(Request $request)
    {
        // Validate editable text settings and uploaded branding assets separately.
        $data = $request->validate(SettingsSchema::rules());
        $uploads = $request->validate([
            'header_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'footer_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico', 'max:1024'],
            'footer_signature' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'about_story_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'workshop_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'training_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'homepage_hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $groupOf = SettingsSchema::groupOf();
        $changed = [];

        // Allow the owner to remove the optional footer signature without uploading a replacement.
        if ($request->boolean('remove_footer_signature')) {
            $oldSignature = Setting::get('footer_signature');
            if ($oldSignature) {
                Storage::disk('public')->delete($oldSignature);
                Setting::put('footer_signature', '', 'branding');
                $changed[] = 'footer_signature';
            }
        }

        foreach ($uploads as $key => $file) {
            if (! $file) {
                continue;
            }

            $oldPath = Setting::get($key);
            $path = $file->store('branding', 'public');
            Setting::put($key, $path, 'branding');

            if ($oldPath && $oldPath !== $path) {
                Storage::disk('public')->delete($oldPath);
            }
            $changed[] = $key;
        }

        foreach ($data as $key => $value) {
            $value = trim((string) $value);

            // Treat null and '' as the same "empty" value.
            if ((string) Setting::get($key) !== $value) {
                Setting::put($key, $value, $groupOf[$key]);
                $changed[] = $key;
            }
        }

        // Log which settings changed, not their values.
        if ($changed) {
            Activity::log('settings.updated', null, ['keys' => $changed]);
        }

        return back()->with('status', $changed ? 'Settings saved.' : 'No changes to save.');
    }
}
