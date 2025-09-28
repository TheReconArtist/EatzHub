<?php

namespace App\Listeners;

use App\Services\EmailService;
use Illuminate\Support\Facades\Log;

class SendEventEmails
{
    protected $emailService;

    /**
     * Create the event listener.
     */
    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        // Solo procesamos eventos que implementen ShouldBroadcast y tengan una propiedad message
        if (!method_exists($event, 'broadcastAs') || !isset($event->message)) {
            return;
        }
        
        $eventType = $event->broadcastAs();
        $eventData = $event->message;

        Log::info('SendEventEmails: Procesando evento para envío de emails', [
            'event_type' => $eventType,
            'event_class' => get_class($event)
        ]);

        // Verificar si tenemos una plantilla para este evento
        $template = \App\Models\EmailTemplate::getByKey($eventType);
        if (!$template) {
            Log::info('SendEventEmails: No hay plantilla para este evento', [
                'event_type' => $eventType
            ]);
            return;
        }

        // Enviar emails usando el EmailService
        try {
            $success = $this->emailService->sendEventNotification($eventType, $eventData);
            
            if ($success) {
                Log::info('SendEventEmails: Emails enviados exitosamente', [
                    'event_type' => $eventType
                ]);
            } else {
                Log::warning('SendEventEmails: No se enviaron emails', [
                    'event_type' => $eventType
                ]);
            }
        } catch (\Exception $e) {
            Log::error('SendEventEmails: Error enviando emails', [
                'event_type' => $eventType,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
} 