<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\EmailTemplate;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * Enviar email usando configuraciones de la base de datos
     */
    public function sendEmail($to, $subject, $message, $isHtml = true)
    {
        try {
            Log::info('EmailService: Iniciando envío de correo', [
                'to' => $to,
                'subject' => $subject,
                'is_html' => $isHtml
            ]);

            // Obtener configuraciones SMTP de la base de datos
            $smtpHost = Setting::getValue('mail_host', 'smtp.hostinger.com');
            $smtpPort = Setting::getValue('mail_port', '465');
            $smtpUsername = Setting::getValue('mail_username', 'aldair@eatzhub.net');
            $smtpPassword = Setting::getValue('mail_password', 'Airdav123019882211@');
            $smtpEncryption = Setting::getValue('mail_encryption', 'ssl');
            $fromAddress = Setting::getValue('mail_from_address', 'aldair@eatzhub.net');
            $fromName = Setting::getValue('mail_from_name', 'EatzHub');

            Log::info('EmailService: Configuración SMTP obtenida', [
                'host' => $smtpHost,
                'port' => $smtpPort,
                'username' => $smtpUsername,
                'encryption' => $smtpEncryption,
                'from_address' => $fromAddress,
                'from_name' => $fromName
            ]);

            // Crear transport SMTP
            $transport = new \Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport(
                $smtpHost, 
                (int)$smtpPort, 
                $smtpEncryption === 'ssl'
            );
            
            $transport->setUsername($smtpUsername);
            $transport->setPassword($smtpPassword);

            // Crear mailer
            $mailer = new \Symfony\Component\Mailer\Mailer($transport);

            // Crear email
            $email = (new \Symfony\Component\Mime\Email())
                ->from(new \Symfony\Component\Mime\Address($fromAddress, $fromName))
                ->to($to)
                ->subject($subject);

            if ($isHtml) {
                $email->html($message);
            } else {
                $email->text($message);
            }

            // Enviar email
            $mailer->send($email);

            Log::info('EmailService: Email enviado exitosamente', [
                'to' => $to,
                'subject' => $subject,
                'from' => $fromAddress
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('EmailService: Error enviando email', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return false;
        }
    }

    /**
     * Enviar email usando plantilla de la base de datos
     */
    public function sendEmailWithTemplate($templateKey, $to, $variables = [])
    {
        try {
            Log::info('EmailService: Enviando email con plantilla', [
                'template_key' => $templateKey,
                'to' => $to,
                'variables' => array_keys($variables)
            ]);

            // Obtener plantilla
            $template = EmailTemplate::getByKey($templateKey, 'es'); // Español por defecto
            if (!$template) {
                $template = EmailTemplate::getByKey($templateKey, 'en'); // Fallback a inglés
            }

            if (!$template) {
                Log::warning('EmailService: Plantilla no encontrada', [
                    'template_key' => $templateKey
                ]);
                return false;
            }

            // Renderizar plantilla con variables
            $rendered = $template->render($variables);
            
            // Enviar email
            $success = $this->sendEmail(
                $to,
                $rendered['subject'],
                $rendered['html_content'] ?: $rendered['text_content'],
                !empty($rendered['html_content'])
            );

            if ($success) {
                Log::info('EmailService: Email con plantilla enviado exitosamente', [
                    'template_key' => $templateKey,
                    'template_name' => $template->name,
                    'to' => $to
                ]);
            }

            return $success;

        } catch (\Exception $e) {
            Log::error('EmailService: Error enviando email con plantilla', [
                'template_key' => $templateKey,
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Enviar notificación de evento automáticamente
     */
    public function sendEventNotification($eventType, $eventData)
    {
        try {
            Log::info('EmailService: Procesando evento para envío de email', [
                'event_type' => $eventType,
                'data_keys' => array_keys($eventData)
            ]);

            // Determinar destinatarios según el tipo de evento
            $recipients = $this->getEventRecipients($eventType, $eventData);
            
            if (empty($recipients)) {
                Log::info('EmailService: No hay destinatarios para este evento', [
                    'event_type' => $eventType
                ]);
                return true;
            }

            // Preparar variables para la plantilla
            $templateVariables = $this->prepareTemplateVariables($eventType, $eventData);

            $sentCount = 0;
            foreach ($recipients as $recipient) {
                $success = $this->sendEmailWithTemplate(
                    $eventType,
                    $recipient['email'],
                    array_merge($templateVariables, $recipient['variables'] ?? [])
                );

                if ($success) {
                    $sentCount++;
                }
            }

            Log::info('EmailService: Emails de evento enviados', [
                'event_type' => $eventType,
                'total_recipients' => count($recipients),
                'sent_successfully' => $sentCount
            ]);

            return $sentCount > 0;

        } catch (\Exception $e) {
            Log::error('EmailService: Error procesando evento', [
                'event_type' => $eventType,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Obtener destinatarios según el tipo de evento
     */
    protected function getEventRecipients($eventType, $eventData)
    {
        $recipients = [];

        switch ($eventType) {
            case 'order.new':
                // Nuevo pedido: notificar al restaurante y admin
                if (isset($eventData['order_id'])) {
                    $order = Order::with(['restaurant.user', 'user'])->find($eventData['order_id']);
                    if ($order && $order->restaurant && $order->restaurant->user) {
                        $recipients[] = [
                            'email' => $order->restaurant->user->email,
                            'type' => 'restaurant_owner'
                        ];
                    }
                    
                    // Admin siempre recibe notificación
                    $adminEmail = Setting::getValue('mail_from_address', 'admin@eatzhub.net');
                    $recipients[] = [
                        'email' => $adminEmail,
                        'type' => 'admin'
                    ];
                }
                break;

            case 'order.status':
            case 'order.approved':
            case 'order.completed':
            case 'order.cancelled':
                // Cambios de estado: notificar al cliente
                if (isset($eventData['order_id'])) {
                    $order = Order::with(['user', 'restaurant'])->find($eventData['order_id']);
                    if ($order && $order->user) {
                        $recipients[] = [
                            'email' => $order->user->email,
                            'type' => 'customer'
                        ];
                    }
                }
                break;

            case 'restaurant.registered':
                // Registro de restaurante: notificar al propietario
                if (isset($eventData['user_id'])) {
                    $user = User::find($eventData['user_id']);
                    if ($user) {
                        $recipients[] = [
                            'email' => $user->email,
                            'type' => 'restaurant_owner'
                        ];
                    }
                }
                break;

            case 'restaurant.approved':
            case 'restaurant.rejected':
            case 'restaurant.suspended':
                // Estados de restaurante: notificar al propietario
                if (isset($eventData['restaurant_id'])) {
                    $restaurant = Restaurant::with('user')->find($eventData['restaurant_id']);
                    if ($restaurant && $restaurant->user) {
                        $recipients[] = [
                            'email' => $restaurant->user->email,
                            'type' => 'restaurant_owner'
                        ];
                    }
                }
                break;

            case 'user.registered':
                // Registro de usuario: notificar al usuario
                if (isset($eventData['user_id'])) {
                    $user = User::find($eventData['user_id']);
                    if ($user) {
                        $recipients[] = [
                            'email' => $user->email,
                            'type' => 'user'
                        ];
                    }
                }
                break;
        }

        return $recipients;
    }

    /**
     * Preparar variables para las plantillas
     */
    protected function prepareTemplateVariables($eventType, $eventData)
    {
        $variables = [];

        // Variables base del sistema
        $variables['site_name'] = Setting::getValue('site_name', 'EatzHub');
        $variables['site_url'] = url('/');
        $variables['current_year'] = date('Y');
        $variables['current_date'] = now()->format('d/m/Y');
        $variables['current_time'] = now()->format('H:i:s');
        $variables['contact_email'] = Setting::getValue('mail_from_address', 'contacto@eatzhub.net');

        // Variables específicas según el evento
        switch ($eventType) {
            case 'order.new':
            case 'order.status':
            case 'order.approved':
            case 'order.completed':
            case 'order.cancelled':
                if (isset($eventData['order_id'])) {
                    $order = Order::with(['user', 'restaurant', 'items.product'])->find($eventData['order_id']);
                    if ($order) {
                        $variables['order_number'] = $order->order_number ?? $order->id;
                        $variables['total_amount'] = '$' . number_format($order->total_amount, 2);
                        $variables['customer_name'] = $order->user->name ?? 'Cliente';
                        $variables['restaurant_name'] = $order->restaurant->name ?? 'Restaurante';
                        $variables['delivery_address'] = $order->delivery_address ?? 'No especificada';
                        $variables['payment_method'] = $order->payment_method ?? 'No especificado';
                        $variables['status'] = $order->status ?? 'unknown';
                        $variables['estimated_time'] = '30-45 minutos';
                        
                        // Lista de productos
                        if ($order->items && $order->items->count() > 0) {
                            $items = $order->items->map(function($item) {
                                return $item->product->name . ' x' . $item->quantity;
                            })->join(', ');
                            $variables['order_items'] = $items;
                        } else {
                            $variables['order_items'] = 'Productos no especificados';
                        }
                    }
                }
                break;

            case 'restaurant.registered':
            case 'restaurant.approved':
            case 'restaurant.rejected':
            case 'restaurant.suspended':
                if (isset($eventData['restaurant_id'])) {
                    $restaurant = Restaurant::with('user')->find($eventData['restaurant_id']);
                    if ($restaurant) {
                        $variables['restaurant_name'] = $restaurant->name;
                        $variables['owner_name'] = $restaurant->user->name ?? 'Propietario';
                        $variables['dashboard_url'] = route('restaurant.dashboard');
                        $variables['login_url'] = route('login');
                    }
                } elseif (isset($eventData['restaurant_name'])) {
                    $variables['restaurant_name'] = $eventData['restaurant_name'];
                    $variables['owner_name'] = $eventData['owner_name'] ?? 'Propietario';
                    $variables['dashboard_url'] = route('restaurant.dashboard');
                    $variables['login_url'] = route('login');
                }
                break;

            case 'user.registered':
                if (isset($eventData['user_id'])) {
                    $user = User::find($eventData['user_id']);
                    if ($user) {
                        $variables['user_name'] = $user->name;
                        $variables['user_email'] = $user->email;
                        $variables['user_role'] = $user->role;
                        $variables['login_url'] = route('login');
                        $variables['dashboard_url'] = route('dashboard');
                    }
                }
                break;
        }

        return $variables;
    }

    /**
     * Enviar email de bienvenida para restaurante (método legacy)
     */
    public function sendRestaurantWelcomeEmail($user, $restaurant)
    {
        // Usar el nuevo sistema de plantillas
        return $this->sendEmailWithTemplate('restaurant.registered', $user->email, [
            'restaurant_name' => $restaurant->name,
            'owner_name' => $user->name,
            'user_email' => $user->email,
            'restaurant_phone' => $restaurant->phone ?? 'No especificado',
            'restaurant_address' => $restaurant->address ?? 'No especificada',
            'dashboard_url' => route('restaurant.dashboard'),
            'login_url' => route('login')
        ]);
    }
} 