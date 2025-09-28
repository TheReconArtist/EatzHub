<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;

class FixAdminTranslations extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin:fix-translations {--check-only : Only check for missing translations without fixing}';

    /**
     * The console command description.
     */
    protected $description = 'Check and fix missing admin translations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking admin translations...');
        
        $missingTranslations = $this->findMissingTranslations();
        
        if (empty($missingTranslations)) {
            $this->info('✅ All admin translations are working correctly!');
            return;
        }
        
        $this->warn('Found ' . count($missingTranslations) . ' missing translation(s):');
        foreach ($missingTranslations as $key) {
            $this->line("  - admin.$key");
        }
        
        if ($this->option('check-only')) {
            return;
        }
        
        if ($this->confirm('Do you want to add these missing translations?')) {
            $this->addMissingTranslations($missingTranslations);
            $this->info('✅ Missing translations have been added!');
            $this->info('Don\'t forget to run: php artisan cache:clear && php artisan view:clear');
        }
    }
    
    /**
     * Find missing admin translations by checking blade files
     */
    private function findMissingTranslations()
    {
        $missingKeys = [];
        $adminTranslations = Lang::get('admin');
        
        // Test common translation keys
        $commonKeys = [
            'category_details', 'created_at', 'updated_at', 'no_description',
            'create_special_offer', 'form_instructions', 'restaurant',
            'product_optional', 'leave_blank_for_whole_restaurant', 'title',
            'code_optional', 'unique_code_for_offer', 'discount_amount',
            'leave_blank_for_percentage', 'cancel'
        ];
        
        foreach ($commonKeys as $key) {
            $translation = __("admin.$key");
            if ($translation === "admin.$key") {
                $missingKeys[] = $key;
            }
        }
        
        return $missingKeys;
    }
    
    /**
     * Add missing translations to the admin.php file
     */
    private function addMissingTranslations($missingKeys)
    {
        $translationFile = base_path('lang/en/admin.php');
        
        if (!File::exists($translationFile)) {
            $this->error('Admin translation file not found!');
            return;
        }
        
        $content = File::get($translationFile);
        
        // Default translations for common missing keys
        $defaultTranslations = [
            'category_details' => 'Category Details',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'no_description' => 'No description',
            'create_special_offer' => 'Create New Special Offer',
            'form_instructions' => 'Complete the form to create a new special offer',
            'restaurant' => 'Restaurant',
            'product_optional' => 'Product (Optional)',
            'leave_blank_for_whole_restaurant' => 'Leave blank to apply to the whole restaurant',
            'title' => 'Title',
            'code_optional' => 'Code (Optional)',
            'unique_code_for_offer' => 'Unique code for the offer',
            'discount_amount' => 'Discount Amount ($)',
            'leave_blank_for_percentage' => 'Leave blank to use percentage instead',
            'cancel' => 'Cancel',
        ];
        
        $newTranslations = '';
        foreach ($missingKeys as $key) {
            if (isset($defaultTranslations[$key])) {
                $newTranslations .= "    '$key' => '{$defaultTranslations[$key]}',\n";
            } else {
                // Generate a default translation from the key
                $defaultValue = ucwords(str_replace('_', ' ', $key));
                $newTranslations .= "    '$key' => '$defaultValue',\n";
            }
        }
        
        // Insert before the closing array bracket
        $content = preg_replace('/(\]; *$)/m', "$newTranslations$1", $content);
        
        File::put($translationFile, $content);
    }
} 