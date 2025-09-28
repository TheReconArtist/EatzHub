<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = EmailTemplate::query();

        // Filtros
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('language')) {
            $query->byLanguage($request->language);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('key', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $templates = $query->orderBy('category')
                          ->orderBy('sort_order')
                          ->paginate(20);

        $categories = EmailTemplate::CATEGORIES;

        return view('admin.email-templates.index', compact('templates', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = EmailTemplate::CATEGORIES;
        return view('admin.email-templates.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|unique:email_templates,key|max:100',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|in:' . implode(',', array_keys(EmailTemplate::CATEGORIES)),
            'subject' => 'required|string|max:255',
            'html_content' => 'required|string',
            'text_content' => 'nullable|string',
            'variables' => 'nullable|array',
            'default_variables' => 'nullable|array',
            'language' => 'required|string|in:es,en',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['is_system'] = false; // Las creadas por admin no son del sistema
        $data['sort_order'] = $data['sort_order'] ?? 0;

        EmailTemplate::create($data);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Plantilla de email creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmailTemplate $emailTemplate)
    {
        return view('admin.email-templates.show', compact('emailTemplate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmailTemplate $emailTemplate)
    {
        $categories = EmailTemplate::CATEGORIES;
        return view('admin.email-templates.edit', compact('emailTemplate', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:100|unique:email_templates,key,' . $emailTemplate->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|in:' . implode(',', array_keys(EmailTemplate::CATEGORIES)),
            'subject' => 'required|string|max:255',
            'html_content' => 'required|string',
            'text_content' => 'nullable|string',
            'variables' => 'nullable|array',
            'default_variables' => 'nullable|array',
            'language' => 'required|string|in:es,en',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $emailTemplate->update($data);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Plantilla de email actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailTemplate $emailTemplate)
    {
        if ($emailTemplate->is_system) {
            return redirect()->back()
                ->with('error', 'No se pueden eliminar plantillas del sistema.');
        }

        $emailTemplate->delete();

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Plantilla de email eliminada exitosamente.');
    }

    /**
     * Toggle template status
     */
    public function toggleStatus(EmailTemplate $emailTemplate)
    {
        $emailTemplate->update([
            'is_active' => !$emailTemplate->is_active
        ]);

        $status = $emailTemplate->is_active ? 'activada' : 'desactivada';

        return redirect()->back()
            ->with('success', "Plantilla {$status} exitosamente.");
    }

    /**
     * Preview template with sample data
     */
    public function preview(EmailTemplate $emailTemplate, Request $request)
    {
        // Variables de muestra según la categoría
        $sampleData = $this->getSampleData($emailTemplate->category);
        
        // Permitir variables personalizadas desde el request
        if ($request->filled('variables')) {
            $customVars = json_decode($request->variables, true) ?? [];
            $sampleData = array_merge($sampleData, $customVars);
        }

        $rendered = $emailTemplate->render($sampleData);

        if ($request->ajax()) {
            return response()->json([
                'subject' => $rendered['subject'],
                'html_content' => $rendered['html_content'],
                'text_content' => $rendered['text_content'],
                'variables_used' => $sampleData
            ]);
        }

        return view('admin.email-templates.preview', compact('emailTemplate', 'rendered', 'sampleData'));
    }

    /**
     * Simple test method for debugging
     */
    public function testConnection(EmailTemplate $emailTemplate, Request $request)
    {
        Log::info('testConnection called', [
            'template_id' => $emailTemplate->id,
            'method' => $request->method(),
            'all_data' => $request->all(),
            'headers' => $request->headers->all()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Connection test successful',
            'template_id' => $emailTemplate->id,
            'received_data' => $request->all()
        ]);
    }

    /**
     * Send test email directly to MailHog
     */
    public function sendTestDirect(EmailTemplate $emailTemplate, Request $request)
    {
        try {
            Log::info('sendTestDirect iniciado', [
                'template_id' => $emailTemplate->id,
                'test_email' => $request->input('test_email')
            ]);

            $testEmail = $request->input('test_email');
            
            if (!$testEmail || !filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email inválido'
                ], 400);
            }

            // Configurar temporalmente MailHog
            config([
                'mail.default' => 'mailhog',
                'mail.mailers.mailhog' => [
                    'transport' => 'smtp',
                    'host' => 'localhost',
                    'port' => 1025,
                    'encryption' => null,
                    'username' => null,
                    'password' => null,
                    'timeout' => null,
                ],
                'mail.from.address' => 'test@eatzhub.com',
                'mail.from.name' => 'EatzHub Test'
            ]);

            // Obtener datos de muestra
            $testData = $this->getSampleData($emailTemplate->category);
            $rendered = $emailTemplate->render($testData);

            // Enviar email
            Mail::send([], [], function ($message) use ($rendered, $testEmail) {
                $fromAddress = Setting::getValue('mail_from_address', 'noreply@eatzhub.com');
                $fromName = Setting::getValue('mail_from_name', 'EatzHub');
                
                $message->to($testEmail)
                    ->subject('[PRUEBA] ' . $rendered['subject'])
                    ->from($fromAddress, $fromName);
                
                if ($rendered['html_content']) {
                    $message->html($rendered['html_content']);
                }
                
                if ($rendered['text_content']) {
                    $message->text($rendered['text_content']);
                }
            });

            Log::info('Email enviado a MailHog exitosamente');

            return response()->json([
                'success' => true,
                'message' => 'Email enviado exitosamente a MailHog! Revisa http://localhost:8025'
            ]);

        } catch (\Exception $e) {
            Log::error('Error enviando email directo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send test email using configured mail settings
     */
    public function sendTest(EmailTemplate $emailTemplate, Request $request)
    {
        try {
            Log::info('sendTest iniciado', [
                'template_id' => $emailTemplate->id,
                'request_method' => $request->method(),
                'has_test_email' => $request->has('test_email'),
                'test_email_value' => $request->input('test_email'),
                'all_input' => $request->all()
            ]);

            // Validación simple
            if (!$request->has('test_email') || empty($request->input('test_email'))) {
                return response()->json([
                    'success' => false,
                    'message' => 'El campo test_email es requerido'
                ], 400);
            }

            $testEmail = $request->input('test_email');
            
            if (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El email no tiene un formato válido'
                ], 400);
            }

            // Obtener datos de muestra
            $testData = $this->getSampleData($emailTemplate->category);
            
            // Agregar variables personalizadas si existen
            if ($request->filled('variables') && !empty(trim($request->input('variables')))) {
                $customVars = json_decode($request->input('variables'), true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($customVars)) {
                    $testData = array_merge($testData, $customVars);
                }
            }
            
            // Renderizar plantilla
            $rendered = $emailTemplate->render($testData);
            
            Log::info('Plantilla renderizada', [
                'subject' => $rendered['subject'],
                'has_html' => !empty($rendered['html_content']),
                'has_text' => !empty($rendered['text_content'])
            ]);

            // Enviar email usando la configuración actual
            Mail::send([], [], function ($message) use ($rendered, $testEmail) {
                $fromAddress = Setting::getValue('mail_from_address', 'noreply@eatzhub.com');
                $fromName = Setting::getValue('mail_from_name', 'EatzHub');
                
                $message->to($testEmail)
                    ->subject('[PRUEBA] ' . $rendered['subject'])
                    ->from($fromAddress, $fromName);
                
                if ($rendered['html_content']) {
                    $message->html($rendered['html_content']);
                }
                
                if ($rendered['text_content']) {
                    $message->text($rendered['text_content']);
                }
            });

            Log::info('Email enviado exitosamente', [
                'template_id' => $emailTemplate->id,
                'to' => $testEmail
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Email de prueba enviado exitosamente a ' . $testEmail
            ]);

        } catch (\Exception $e) {
            Log::error('Error enviando email de prueba', [
                'template_id' => $emailTemplate->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error enviando email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Install default templates
     */
    public function installDefaults()
    {
        $installed = 0;
        $updated = 0;

        foreach (EmailTemplate::DEFAULT_TEMPLATES as $key => $templateData) {
            $existing = EmailTemplate::where('key', $key)->first();

            if ($existing) {
                // Solo actualizar si es plantilla del sistema
                if ($existing->is_system) {
                    $existing->update([
                        'name' => $templateData['name'],
                        'description' => $templateData['description'],
                        'category' => $templateData['category'],
                        'subject' => $templateData['subject'],
                        'variables' => $templateData['variables'],
                        'sort_order' => $templateData['sort_order']
                    ]);
                    $updated++;
                }
            } else {
                // Crear nueva plantilla
                EmailTemplate::create([
                    'key' => $key,
                    'name' => $templateData['name'],
                    'description' => $templateData['description'],
                    'category' => $templateData['category'],
                    'subject' => $templateData['subject'],
                    'html_content' => $this->getDefaultHtmlContent($key, $templateData),
                    'text_content' => $this->getDefaultTextContent($key, $templateData),
                    'variables' => $templateData['variables'],
                    'is_system' => true,
                    'is_active' => true,
                    'language' => 'es',
                    'sort_order' => $templateData['sort_order']
                ]);
                $installed++;
            }
        }

        $message = "Plantillas instaladas: {$installed}, actualizadas: {$updated}";

        return redirect()->back()->with('success', $message);
    }

    /**
     * Get sample data for preview/testing
     */
    protected function getSampleData($category)
    {
        $baseData = [
            'site_name' => Setting::getValue('site_name', 'EatzHub'),
            'site_url' => url('/'),
            'current_year' => date('Y'),
            'current_date' => now()->format('d/m/Y'),
            'current_time' => now()->format('H:i:s'),
            'contact_email' => Setting::getValue('mail_from_address', 'contacto@eatzhub.com'),
            'support_email' => Setting::getValue('mail_from_address', 'soporte@eatzhub.com')
        ];

        switch ($category) {
            case 'orders':
                return array_merge($baseData, [
                    'order_number' => 'ORD-2025-001',
                    'total_amount' => '$45.99',
                    'customer_name' => 'Juan Pérez',
                    'restaurant_name' => 'Restaurante Demo',
                    'order_items' => 'Pizza Margherita x1, Coca Cola x2',
                    'delivery_address' => 'Calle Falsa 123, Ciudad',
                    'payment_method' => 'Tarjeta de Crédito',
                    'estimated_time' => '30-45 minutos',
                    'status' => 'En preparación',
                    'status_message' => 'Tu pedido está siendo preparado',
                    'cancel_reason' => 'Producto agotado',
                    'refund_info' => 'El reembolso se procesará en 3-5 días hábiles',
                    'delivery_time' => now()->format('H:i'),
                    'rating_link' => url('/orders/rate/1')
                ]);

            case 'users':
                return array_merge($baseData, [
                    'user_name' => 'María García',
                    'user_email' => 'maria@ejemplo.com',
                    'user_role' => 'Cliente',
                    'login_url' => url('/login'),
                    'dashboard_url' => url('/dashboard'),
                    'suspension_reason' => 'Violación de términos de servicio'
                ]);

            case 'restaurants':
                return array_merge($baseData, [
                    'restaurant_name' => 'Pizzería La Italiana',
                    'owner_name' => 'Giuseppe Romano',
                    'dashboard_url' => url('/restaurant/dashboard'),
                    'rejection_reason' => 'Documentación incompleta',
                    'reapply_url' => url('/restaurant/apply'),
                    'suspension_reason' => 'Múltiples quejas de calidad',
                    'appeal_url' => url('/restaurant/appeal')
                ]);

            case 'system':
                return array_merge($baseData, [
                    'admin_name' => 'Administrador',
                    'test_time' => now()->format('H:i:s')
                ]);

            default:
                return $baseData;
        }
    }

    /**
     * Get default HTML content for templates
     */
    protected function getDefaultHtmlContent($key, $templateData)
    {
        $siteName = Setting::getValue('site_name', 'EatzHub');
        
        $baseHtml = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{subject}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4F46E5; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px 20px; background: #f9f9f9; }
        .footer { background: #333; color: white; padding: 20px; text-align: center; font-size: 12px; }
        .button { display: inline-block; padding: 12px 24px; background: #4F46E5; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>' . $siteName . '</h1>
        </div>
        <div class="content">
            {{CONTENT}}
        </div>
        <div class="footer">
            <p>&copy; {current_year} {site_name}. Todos los derechos reservados.</p>
            <p>Si tienes preguntas, contáctanos en {contact_email}</p>
        </div>
    </div>
</body>
</html>';

        $content = $this->getContentByKey($key);
        return str_replace('{{CONTENT}}', $content, $baseHtml);
    }

    /**
     * Get default text content for templates
     */
    protected function getDefaultTextContent($key, $templateData)
    {
        $siteName = Setting::getValue('site_name', 'EatzHub');
        $content = $this->getContentByKey($key, false);
        
        return $content . "\n\n---\n{site_name}\n{contact_email}\n© {current_year} Todos los derechos reservados.";
    }

    /**
     * Get content by template key
     */
    protected function getContentByKey($key, $html = true)
    {
        $contents = [
            'order.new' => [
                'html' => '<h2>¡Nuevo Pedido Recibido!</h2>
                          <p>Hola,</p>
                          <p>Se ha recibido un nuevo pedido con los siguientes detalles:</p>
                          <ul>
                              <li><strong>Número de pedido:</strong> #{order_number}</li>
                              <li><strong>Cliente:</strong> {customer_name}</li>
                              <li><strong>Total:</strong> {total_amount}</li>
                              <li><strong>Productos:</strong> {order_items}</li>
                              <li><strong>Dirección:</strong> {delivery_address}</li>
                          </ul>
                          <p>Por favor, revisa y procesa este pedido lo antes posible.</p>',
                'text' => 'Nuevo Pedido Recibido!

Hola,

Se ha recibido un nuevo pedido con los siguientes detalles:
- Número de pedido: #{order_number}
- Cliente: {customer_name}
- Total: {total_amount}
- Productos: {order_items}
- Dirección: {delivery_address}

Por favor, revisa y procesa este pedido lo antes posible.'
            ],
            
            'order.approved' => [
                'html' => '<h2>¡Tu Pedido ha sido Aprobado!</h2>
                          <p>Hola {customer_name},</p>
                          <p>Nos complace informarte que tu pedido #{order_number} ha sido aprobado y está siendo procesado.</p>
                          <p><strong>Tiempo estimado de entrega:</strong> {estimated_time}</p>
                          <p>Recibirás actualizaciones sobre el estado de tu pedido.</p>',
                'text' => 'Tu Pedido ha sido Aprobado!

Hola {customer_name},

Nos complace informarte que tu pedido #{order_number} ha sido aprobado y está siendo procesado.

Tiempo estimado de entrega: {estimated_time}

Recibirás actualizaciones sobre el estado de tu pedido.'
            ],
            
            'order.status' => [
                'html' => '<h2>Actualización de tu Pedido</h2>
                          <p>Hola {customer_name},</p>
                          <p>Tu pedido #{order_number} ha sido actualizado:</p>
                          <p><strong>Estado actual:</strong> {status}</p>
                          <p>{status_message}</p>',
                'text' => 'Actualización de tu Pedido

Hola {customer_name},

Tu pedido #{order_number} ha sido actualizado:
Estado actual: {status}
{status_message}'
            ],
            
            'order.cancelled' => [
                'html' => '<h2>Pedido Cancelado</h2>
                          <p>Hola {customer_name},</p>
                          <p>Lamentamos informarte que tu pedido #{order_number} ha sido cancelado.</p>
                          <p><strong>Razón:</strong> {cancel_reason}</p>
                          <p>{refund_info}</p>
                          <p>Disculpas por las molestias ocasionadas.</p>',
                'text' => 'Pedido Cancelado

Hola {customer_name},

Lamentamos informarte que tu pedido #{order_number} ha sido cancelado.
Razón: {cancel_reason}
{refund_info}

Disculpas por las molestias ocasionadas.'
            ],
            
            'order.completed' => [
                'html' => '<h2>¡Tu Pedido ha sido Entregado!</h2>
                          <p>Hola {customer_name},</p>
                          <p>¡Excelente! Tu pedido #{order_number} ha sido entregado exitosamente.</p>
                          <p><strong>Hora de entrega:</strong> {delivery_time}</p>
                          <p>¡Esperamos que disfrutes tu comida!</p>
                          <p><a href="{rating_link}" class="button">Calificar Pedido</a></p>',
                'text' => 'Tu Pedido ha sido Entregado!

Hola {customer_name},

¡Excelente! Tu pedido #{order_number} ha sido entregado exitosamente.
Hora de entrega: {delivery_time}

¡Esperamos que disfrutes tu comida!
Califica tu pedido en: {rating_link}'
            ],
            
            'user.registered' => [
                'html' => '<h2>¡Bienvenido a {site_name}!</h2>
                          <p>Hola {user_name},</p>
                          <p>¡Gracias por registrarte en {site_name}! Tu cuenta ha sido creada exitosamente.</p>
                          <p>Ya puedes comenzar a explorar y realizar pedidos en nuestra plataforma.</p>
                          <p><a href="{login_url}" class="button">Iniciar Sesión</a></p>',
                'text' => 'Bienvenido a {site_name}!

Hola {user_name},

¡Gracias por registrarte en {site_name}! Tu cuenta ha sido creada exitosamente.

Ya puedes comenzar a explorar y realizar pedidos en nuestra plataforma.
Inicia sesión en: {login_url}'
            ],
            
            'user.verified' => [
                'html' => '<h2>¡Cuenta Verificada!</h2>
                          <p>Hola {user_name},</p>
                          <p>Tu cuenta en {site_name} ha sido verificada exitosamente.</p>
                          <p>Ahora tienes acceso completo a todas las funcionalidades.</p>
                          <p><a href="{dashboard_url}" class="button">Ir al Panel</a></p>',
                'text' => 'Cuenta Verificada!

Hola {user_name},

Tu cuenta en {site_name} ha sido verificada exitosamente.
Ahora tienes acceso completo a todas las funcionalidades.

Accede a tu panel en: {dashboard_url}'
            ],
            
            'user.suspended' => [
                'html' => '<h2>Cuenta Suspendida</h2>
                          <p>Hola {user_name},</p>
                          <p>Tu cuenta ha sido suspendida temporalmente.</p>
                          <p><strong>Razón:</strong> {suspension_reason}</p>
                          <p>Si crees que esto es un error, contacta con soporte.</p>',
                'text' => 'Cuenta Suspendida

Hola {user_name},

Tu cuenta ha sido suspendida temporalmente.
Razón: {suspension_reason}

Si crees que esto es un error, contacta con soporte.'
            ],
            
            'restaurant.approved' => [
                'html' => '<h2>¡Restaurante Aprobado!</h2>
                          <p>Hola {owner_name},</p>
                          <p>¡Felicitaciones! Tu restaurante "{restaurant_name}" ha sido aprobado.</p>
                          <p>Ya puedes comenzar a recibir pedidos en nuestra plataforma.</p>
                          <p><a href="{dashboard_url}" class="button">Ir al Panel</a></p>',
                'text' => 'Restaurante Aprobado!

Hola {owner_name},

¡Felicitaciones! Tu restaurante "{restaurant_name}" ha sido aprobado.
Ya puedes comenzar a recibir pedidos en nuestra plataforma.

Accede a tu panel en: {dashboard_url}'
            ],
            
            'restaurant.rejected' => [
                'html' => '<h2>Estado de tu Solicitud</h2>
                          <p>Hola {owner_name},</p>
                          <p>Lamentamos informarte que tu solicitud para "{restaurant_name}" no ha sido aprobada.</p>
                          <p><strong>Razón:</strong> {rejection_reason}</p>
                          <p>Puedes corregir los problemas y volver a aplicar.</p>
                          <p><a href="{reapply_url}" class="button">Volver a Aplicar</a></p>',
                'text' => 'Estado de tu Solicitud

Hola {owner_name},

Lamentamos informarte que tu solicitud para "{restaurant_name}" no ha sido aprobada.
Razón: {rejection_reason}

Puedes corregir los problemas y volver a aplicar en: {reapply_url}'
            ],
            
            'restaurant.suspended' => [
                'html' => '<h2>Restaurante Suspendido</h2>
                          <p>Hola {owner_name},</p>
                          <p>Tu restaurante "{restaurant_name}" ha sido suspendido temporalmente.</p>
                          <p><strong>Razón:</strong> {suspension_reason}</p>
                          <p>Si deseas apelar esta decisión, puedes hacerlo desde tu panel.</p>
                          <p><a href="{appeal_url}" class="button">Apelar Suspensión</a></p>',
                'text' => 'Restaurante Suspendido

Hola {owner_name},

Tu restaurante "{restaurant_name}" ha sido suspendido temporalmente.
Razón: {suspension_reason}

Si deseas apelar esta decisión, puedes hacerlo en: {appeal_url}'
            ],
            
            'system.test' => [
                'html' => '<h2>Email de Prueba</h2>
                          <p>Este es un email de prueba del sistema {site_name}.</p>
                          <p><strong>Hora de envío:</strong> {test_time}</p>
                          <p>Si recibes este mensaje, la configuración de email está funcionando correctamente.</p>',
                'text' => 'Email de Prueba

Este es un email de prueba del sistema {site_name}.
Hora de envío: {test_time}

Si recibes este mensaje, la configuración de email está funcionando correctamente.'
            ]
        ];

        $content = $contents[$key] ?? [
            'html' => '<p>Contenido de plantilla no encontrado.</p>',
            'text' => 'Contenido de plantilla no encontrado.'
        ];

        return $html ? $content['html'] : $content['text'];
    }
}
