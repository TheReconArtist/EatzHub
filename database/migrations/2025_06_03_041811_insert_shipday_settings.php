<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('settings')->insert([
            [
                'key' => 'shipday_api_key',
                'value' => '',
                'group' => 'shipday',
                'type' => 'text',
                'label' => 'Shipday API Key',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'shipday_enabled',
                'value' => '0',
                'group' => 'shipday',
                'type' => 'boolean',
                'label' => 'Enable Shipday Integration',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'shipday_auto_dispatch',
                'value' => '0',
                'group' => 'shipday',
                'type' => 'boolean',
                'label' => 'Auto-dispatch Orders to Shipday',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'shipday_webhook_url',
                'value' => '',
                'group' => 'shipday',
                'type' => 'text',
                'label' => 'Shipday Webhook URL',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')
            ->whereIn('key', [
                'shipday_api_key',
                'shipday_enabled',
                'shipday_auto_dispatch',
                'shipday_webhook_url'
            ])
            ->delete();
    }
};
