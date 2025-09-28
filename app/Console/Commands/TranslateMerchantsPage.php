<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TranslateMerchantsPage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translate:merchants-page';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Translate merchants page from Spanish to English';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting translation of merchants pages...');

        // Translate index.blade.php
        $this->translateIndexPage();
        
        // Translate create.blade.php
        $this->translateCreatePage();
        
        // Translate show.blade.php
        $this->translateShowPage();
        
        $this->info('All merchant pages have been translated to English!');
    }
    
    private function translateIndexPage()
    {
        $filePath = resource_path('views/admin/merchants/index.blade.php');
        
        if (!File::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return;
        }
        
        $content = File::get($filePath);
        
        // Replace Spanish texts with English translations
        $translations = [
            '__("Gestión de Comercios")' => '__("Merchant Management")',
            '{{ __("Gestión de Comercios") }}' => '{{ __("Merchant Management") }}',
            '{{ __("Restaurantes Disponibles") }}' => '{{ __("Available Restaurants") }}',
            '{{ __("No hay restaurantes registrados en el sistema.") }}' => '{{ __("There are no restaurants registered in the system.") }}',
            '{{ __("Restaurante") }}' => '{{ __("Restaurant") }}',
            '{{ __("Propietario") }}' => '{{ __("Owner") }}',
            '{{ __("Estado de Comercio") }}' => '{{ __("Merchant Status") }}',
            '{{ __("ID de Comercio") }}' => '{{ __("Merchant ID") }}',
            '{{ __("Acciones") }}' => '{{ __("Actions") }}',
            '{{ __("No registrado") }}' => '{{ __("Not registered") }}',
            '{{ __("N/A") }}' => '{{ __("N/A") }}',
            '{{ __("Ver Detalles") }}' => '{{ __("View Details") }}',
            '{{ __("Registrar como Comercio") }}' => '{{ __("Register as Merchant") }}',
            "@section('title', __('Gestión de Comercios'))" => "@section('title', __('Merchant Management'))",
        ];
        
        foreach ($translations as $spanish => $english) {
            $content = str_replace($spanish, $english, $content);
        }
        
        File::put($filePath, $content);
        $this->info("Merchants index page translated successfully.");
    }
    
    private function translateCreatePage()
    {
        $filePath = resource_path('views/admin/merchants/create.blade.php');
        
        if (!File::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return;
        }
        
        $content = File::get($filePath);
        
        // Replace Spanish texts with English translations
        $translations = [
            "@section('title', __('Registrar Comercio'))" => "@section('title', __('Register Merchant'))",
            '{{ __("Registrar Nuevo Comercio") }}' => '{{ __("Register New Merchant") }}',
            '{{ __("Volver") }}' => '{{ __("Back") }}',
            '{{ __("Información del Restaurante") }}' => '{{ __("Restaurant Information") }}',
            '{{ __("Nombre del Restaurante") }}' => '{{ __("Restaurant Name") }}',
            '{{ __("Email") }}' => '{{ __("Email") }}',
            '{{ __("Propietario") }}' => '{{ __("Owner") }}',
            '{{ __("Teléfono") }}' => '{{ __("Phone") }}',
            '{{ __("Dirección") }}' => '{{ __("Address") }}',
            '{{ __("Fecha de Registro") }}' => '{{ __("Registration Date") }}',
            '{{ __("Formulario de Registro de Comercio") }}' => '{{ __("Merchant Registration Form") }}',
            '{{ __("Información Fiscal") }}' => '{{ __("Tax Information") }}',
            '{{ __("Número de Identificación Fiscal (9 dígitos)") }}' => '{{ __("Tax Identification Number (9 digits)") }}',
            '{{ __("Número de Seguro Social (9 dígitos)") }}' => '{{ __("Social Security Number (9 digits)") }}',
            '{{ __("Fecha de Nacimiento") }}' => '{{ __("Date of Birth") }}',
            '{{ __("Número de Licencia de Conducir") }}' => '{{ __("Driver\'s License Number") }}',
            '{{ __("Información Bancaria") }}' => '{{ __("Banking Information") }}',
            '{{ __("Número de Cuenta Bancaria") }}' => '{{ __("Bank Account Number") }}',
            '{{ __("Número de Ruta Bancaria (9 dígitos)") }}' => '{{ __("Bank Routing Number (9 digits)") }}',
            '{{ __("Información de Negocio") }}' => '{{ __("Business Information") }}',
            '{{ __("Ticket Promedio ($)") }}' => '{{ __("Average Ticket ($)") }}',
            '{{ __("Volumen Mensual Estimado ($)") }}' => '{{ __("Estimated Monthly Volume ($)") }}',
            '{{ __("Comisiones del Marketplace") }}' => '{{ __("Marketplace Commissions") }}',
            '{{ __("Porcentaje de Comisión (%)") }}' => '{{ __("Commission Percentage (%)") }}',
            '{{ __("Este es el porcentaje que el marketplace cobrará por cada transacción.") }}' => '{{ __("This is the percentage that the marketplace will charge for each transaction.") }}',
            '{{ __("Términos y Condiciones") }}' => '{{ __("Terms and Conditions") }}',
            '{{ __("Acepto los términos y condiciones") }}' => '{{ __("I accept the terms and conditions") }}',
            '{{ __("Al registrar este comercio, confirmo que toda la información proporcionada es correcta y que el propietario del restaurante ha autorizado este proceso.") }}' => '{{ __("By registering this merchant, I confirm that all provided information is correct and that the restaurant owner has authorized this process.") }}',
            '{{ __("Registrar Comercio") }}' => '{{ __("Register Merchant") }}',
        ];
        
        foreach ($translations as $spanish => $english) {
            $content = str_replace($spanish, $english, $content);
        }
        
        File::put($filePath, $content);
        $this->info("Merchants create page translated successfully.");
    }
    
    private function translateShowPage()
    {
        $filePath = resource_path('views/admin/merchants/show.blade.php');
        
        if (!File::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return;
        }
        
        $content = File::get($filePath);
        
        // Replace Spanish texts with English translations
        $translations = [
            "@section('title', __('Detalles del Comercio'))" => "@section('title', __('Merchant Details'))",
            '{{ __("Detalles del Comercio") }}' => '{{ __("Merchant Details") }}',
            '{{ __("Volver") }}' => '{{ __("Back") }}',
            '{{ __("Información del Comercio") }}' => '{{ __("Merchant Information") }}',
            '{{ __("ID de Comercio") }}' => '{{ __("Merchant ID") }}',
            '{{ __("Estado") }}' => '{{ __("Status") }}',
            '{{ __("Restaurante") }}' => '{{ __("Restaurant") }}',
            '{{ __("Propietario") }}' => '{{ __("Owner") }}',
            '{{ __("Fecha de Registro") }}' => '{{ __("Registration Date") }}',
            '{{ __("Última Actualización") }}' => '{{ __("Last Update") }}',
            '{{ __("Acciones Disponibles") }}' => '{{ __("Available Actions") }}',
            '{{ __("Solicitar Revisión") }}' => '{{ __("Request Review") }}',
            '{{ __("Generar PDF") }}' => '{{ __("Generate PDF") }}',
            '{{ __("Solicitar Firma") }}' => '{{ __("Request Signature") }}',
            '{{ __("Verificar Estado de Firma") }}' => '{{ __("Verify Signature Status") }}',
            '{{ __("Subir Documentos") }}' => '{{ __("Upload Documents") }}',
            '{{ __("Tipo de Documento") }}' => '{{ __("Document Type") }}',
            '{{ __("Seleccionar...") }}' => '{{ __("Select...") }}',
            '{{ __("Cheque Anulado") }}' => '{{ __("Voided Check") }}',
            '{{ __("Licencia de Negocio") }}' => '{{ __("Business License") }}',
            '{{ __("Licencia de Conducir") }}' => '{{ __("Driver\'s License") }}',
            '{{ __("Estado de Cuenta Bancario") }}' => '{{ __("Bank Statement") }}',
            '{{ __("Documento Fiscal") }}' => '{{ __("Tax Document") }}',
            '{{ __("Factura de Servicios") }}' => '{{ __("Utility Bill") }}',
            '{{ __("Otro") }}' => '{{ __("Other") }}',
            '{{ __("Documento") }}' => '{{ __("Document") }}',
            '{{ __("Formatos aceptados: PDF, JPG, JPEG, PNG. Tamaño máximo: 5MB.") }}' => '{{ __("Accepted formats: PDF, JPG, JPEG, PNG. Maximum size: 5MB.") }}',
            '{{ __("Subir Documento") }}' => '{{ __("Upload Document") }}',
            '{{ __("Notas del Comercio") }}' => '{{ __("Merchant Notes") }}',
            '{{ __("Nueva Nota") }}' => '{{ __("New Note") }}',
            '{{ __("Agregar Nota") }}' => '{{ __("Add Note") }}',
            '{{ __("No hay notas registradas para este comercio.") }}' => '{{ __("There are no notes registered for this merchant.") }}',
            '{{ __("Historial de Notas") }}' => '{{ __("Notes History") }}',
            'Desconocido' => 'Unknown',
        ];
        
        foreach ($translations as $spanish => $english) {
            $content = str_replace($spanish, $english, $content);
        }
        
        File::put($filePath, $content);
        $this->info("Merchants show page translated successfully.");
    }
} 