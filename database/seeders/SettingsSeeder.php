<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // General settings
        $this->createSetting('site_name', 'EatzHub', 'general');
        $this->createSetting('timezone', 'UTC', 'general');
        $this->createSetting('currency', 'USD', 'general');
        $this->createSetting('date_format', 'Y-m-d', 'general');
        
        // Email settings
        $this->createSetting('mail_driver', 'smtp', 'email');
        $this->createSetting('mail_host', 'smtp.mailtrap.io', 'email');
        $this->createSetting('mail_port', '2525', 'email');
        $this->createSetting('mail_username', '', 'email');
        $this->createSetting('mail_password', '', 'email');
        $this->createSetting('mail_encryption', 'tls', 'email');
        $this->createSetting('mail_from_address', 'hello@eatzhub.com', 'email');
        $this->createSetting('mail_from_name', 'EatzHub', 'email');
        
        // Notification settings (Pusher)
        $this->createSetting('pusher_app_id', '', 'notifications');
        $this->createSetting('pusher_app_key', '', 'notifications');
        $this->createSetting('pusher_app_secret', '', 'notifications');
        $this->createSetting('pusher_app_cluster', 'mt1', 'notifications');
        $this->createSetting('notification_sound', 'notification.mp3', 'notifications');
        $this->createSetting('notification_timeout', '5', 'notifications');
        
        // Payment settings (Stripe only)
        $this->createSetting('stripe_commission_rate', '10', 'payment');
        $this->createSetting('stripe_publishable_key', '', 'payment');
        $this->createSetting('stripe_secret_key', '', 'payment');
        $this->createSetting('payment_currency', 'usd', 'payment');
        
        // Agregar configuración de Service Fee Rate
        Setting::firstOrCreate(
            ['key' => 'service_fee_rate'],
            [
                'value' => '15.00',
                'group' => 'general',
                'type' => 'number',
                'name' => 'Service Fee Rate (%)',
                'description' => 'Percentage charged to customers for platform usage (your earnings)',
                'order' => 7,
                'is_public' => false
            ]
        );
        
        $this->command->info('Settings initialized successfully.');
    }
    
    /**
     * Create or update a setting
     */
    private function createSetting($key, $value, $group)
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }
} 