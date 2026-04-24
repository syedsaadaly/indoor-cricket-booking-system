<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name'        => 'Indoor Cricket',
            'tagline'          => 'Book Your Slot. Play Your Game.',
            'phone'            => '+92 300 0000000',
            'email'            => 'info@indoorcricket.com',
            'address'          => 'Indoor Cricket Arena, Karachi, Pakistan',
            'whatsapp'         => 'https://wa.me/923000000000',
            'instagram'        => 'https://instagram.com/indoorcricket',
            'facebook'         => 'https://facebook.com/indoorcricket',
            'google_maps_url'  => 'https://maps.google.com/?q=Karachi+Pakistan',
            'google_maps_embed'=> '<iframe src="https://maps.google.com/maps?q=Karachi,Pakistan&output=embed" width="100%" height="400" style="border:0;" allowfullscreen loading="lazy"></iframe>',
            'slot_price'       => '6000',
            'slot_duration'    => '2',
            'about_text'       => 'Welcome to Indoor Cricket – the premier indoor cricket facility in Karachi. We offer state-of-the-art playing pitches, professional equipment, and flexible booking options for teams and individuals.',
            'hero_title'       => 'Play Indoor Cricket Like a Pro',
            'hero_subtitle'    => 'Book your 2-hour slot for just PKR 6,000',
            'working_hours'    => '9:00 AM – 11:00 PM (All Days)',
            'notification_email' => 'admin@indoorcricket.com',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
