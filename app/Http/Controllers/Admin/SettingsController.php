<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Activity;
use App\Support\SettingsSchema;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $values = [];
        foreach (SettingsSchema::groups() as $group) {
            foreach (array_keys($group['fields']) as $key) {
                $values[$key] = Setting::get($key);
            }
        }

        return view('admin.settings', [
            'groups' => SettingsSchema::groups(),
            'values' => $values,
        ]);
    }

    public function update(Request $request)
    {
        // validate() returns only the keys that have rules, so nothing outside
        // the schema can be written.
        $data = $request->validate(SettingsSchema::rules());
        $groupOf = SettingsSchema::groupOf();

        $changed = [];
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
