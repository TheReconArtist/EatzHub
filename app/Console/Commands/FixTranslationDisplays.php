<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Lang;

class FixTranslationDisplays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:translation-displays {module? : Specific module to fix (commissions, categories, etc.)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix translation displays by replacing __("admin.key") with actual English text';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $module = $this->argument('module');
        
        if ($module) {
            $this->info("Fixing translation displays for module: $module");
            $this->processDirectory("resources/views/admin/{$module}");
        } else {
            $this->info("Fixing translation displays for all admin modules...");
            $this->processDirectory("resources/views/admin");
        }
        
        $this->info("Translation display fix completed.");
        $this->info("Don't forget to clear view cache with 'php artisan view:clear'");
    }
    
    /**
     * Process all blade files in a directory
     */
    protected function processDirectory($directory)
    {
        if (!File::isDirectory(base_path($directory))) {
            $this->error("Directory not found: $directory");
            return;
        }
        
        $files = File::glob(base_path("$directory/*.blade.php"));
        
        foreach ($files as $file) {
            $this->processFile($file);
        }
        
        // Process subdirectories
        $directories = File::directories(base_path($directory));
        foreach ($directories as $subdir) {
            $this->processDirectory(Str::replaceFirst(base_path() . '/', '', $subdir));
        }
    }
    
    /**
     * Process a single blade file
     */
    protected function processFile($file)
    {
        $this->info("Processing file: " . basename($file));
        
        $content = File::get($file);
        $modified = false;
        
        // Load admin translations
        $translations = Lang::get('admin');
        
        // Replace {{ __('admin.key') }} patterns
        $content = preg_replace_callback('/\{\{\s*__\([\'\"]admin\.([\w_]+)[\'\"]\)\s*\}\}/', function($matches) use ($translations, &$modified) {
            $key = $matches[1];
            if (isset($translations[$key])) {
                $modified = true;
                return '{{ "' . addslashes($translations[$key]) . '" }}';
            }
            return $matches[0];
        }, $content);
        
        // Replace {{ __("admin.key") }} patterns (double quotes)
        $content = preg_replace_callback('/\{\{\s*__\("admin\.([\w_]+)"\)\s*\}\}/', function($matches) use ($translations, &$modified) {
            $key = $matches[1];
            if (isset($translations[$key])) {
                $modified = true;
                return '{{ "' . addslashes($translations[$key]) . '" }}';
            }
            return $matches[0];
        }, $content);
        
        // Replace other patterns: {{ __('admin.key', [], 'en') }} 
        $content = preg_replace_callback('/\{\{\s*__\([\'"]admin\.([\w_]+)[\'"](?:,\s*\[\](?:,\s*[\'"]en[\'"])?)?\)\s*\}\}/', function($matches) use ($translations, &$modified) {
            $key = $matches[1];
            if (isset($translations[$key])) {
                $modified = true;
                return '{{ "' . addslashes($translations[$key]) . '" }}';
            }
            return $matches[0];
        }, $content);
        
        // Inside attributes like :title="{{ __('admin.key') }}"
        $content = preg_replace_callback('/:[\w-]+\s*=\s*[\'"]?\{\{\s*__\([\'"]admin\.([\w_]+)[\'"](?:,\s*\[\])?\)\s*\}\}[\'"]?/', function($matches) use ($translations, &$modified) {
            $key = $matches[1];
            if (isset($translations[$key])) {
                $modified = true;
                $attr = substr($matches[0], 0, strpos($matches[0], '=') + 1);
                return $attr . '"{{ "' . addslashes($translations[$key]) . '" }}"';
            }
            return $matches[0];
        }, $content);
        
        // Direct in HTML: __('admin.key')
        $content = preg_replace_callback('/(\s+|>)__\([\'"]admin\.([\w_]+)[\'"]\)/', function($matches) use ($translations, &$modified) {
            $key = $matches[2];
            if (isset($translations[$key])) {
                $modified = true;
                return $matches[1] . $translations[$key];
            }
            return $matches[0];
        }, $content);
        
        // Direct in HTML with escaped quotes: __('admin.key')
        $content = preg_replace_callback('/"__\([\'"]admin\.([\w_]+)[\'"]\)"/', function($matches) use ($translations, &$modified) {
            $key = $matches[1];
            if (isset($translations[$key])) {
                $modified = true;
                return '"' . addslashes($translations[$key]) . '"';
            }
            return $matches[0];
        }, $content);
        
        // In labels, placeholders, etc.: <label>{{ __('admin.key') }}</label>
        $content = preg_replace_callback('/<(label|span|div|p|h[1-6]|th|td|button)[^>]*>\s*\{\{\s*__\([\'"]admin\.([\w_]+)[\'"](?:,\s*\[\])?\)\s*\}\}\s*<\/\1>/', function($matches) use ($translations, &$modified) {
            $tag = $matches[1];
            $key = $matches[2];
            if (isset($translations[$key])) {
                $modified = true;
                // Extract the opening tag
                preg_match('/<' . $tag . '[^>]*>/', $matches[0], $tagMatches);
                return $tagMatches[0] . $translations[$key] . '</' . $tag . '>';
            }
            return $matches[0];
        }, $content);

        // Special case for confirm: onsubmit="return confirm('{{ __('admin.are_you_sure_delete') }}')"
        $content = preg_replace_callback('/confirm\([\'"]?\{\{\s*__\([\'"]admin\.([\w_]+)[\'"](?:,\s*\[\])?\)\s*\}\}[\'"]?\)/', function($matches) use ($translations, &$modified) {
            $key = $matches[1];
            if (isset($translations[$key])) {
                $modified = true;
                return 'confirm(\'' . addslashes($translations[$key]) . '\')';
            }
            return $matches[0];
        }, $content);
        
        if ($modified) {
            File::put($file, $content);
            $this->line("  - Fixed translations in " . basename($file));
        } else {
            $this->line("  - No translation patterns found in " . basename($file));
        }
    }
}
