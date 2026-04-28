<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all_settings();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'site_name'           => 'required|string|max:100',
            'tagline'             => 'nullable|string|max:200',
            'slot_price'          => 'required|integer|min:0',
            'slot_duration'       => 'required|integer|min:1|max:6',
            'phone'               => 'nullable|string|max:30',
            'email'               => 'nullable|email|max:100',
            'address'             => 'nullable|string|max:300',
            'working_hours'       => 'nullable|string|max:100',
            'whatsapp'            => 'nullable|string|max:200',
            'instagram'           => 'nullable|string|max:200',
            'facebook'            => 'nullable|string|max:200',
            'about_text'          => 'nullable|string|max:1000',
            'hero_title'          => 'nullable|string|max:150',
            'hero_subtitle'       => 'nullable|string|max:200',
            'notification_email'  => 'nullable|email|max:100',
        ]);

        if ($validated->fails()) {
            return back()->withInput()->withErrors($validated->errors());
        }

        try{
            $keys = [
                'site_name', 'tagline', 'slot_price', 'slot_duration',
                'open_time', 'close_time', 'phone', 'email', 'address',
                'working_hours', 'whatsapp', 'instagram', 'facebook',
                'about_text', 'hero_title', 'hero_subtitle', 'notification_email',
            ];

            foreach ($keys as $key) {
                $setting = Setting::set($key, $request->input($key));
            }

            return back()->with('success', 'Settings updated successfully.');
        }catch(\Exception $e){
            return back()->withInput()->withErrors(['error' => 'An error occurred while saving settings: ' . $e->getMessage()]);
        }
    }
}
