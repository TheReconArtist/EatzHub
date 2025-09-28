@extends('layouts.admin')

@section('title', 'Email Settings')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-envelope mr-2 text-indigo-600"></i> Email Settings
            </h3>
        </div>
        <div class="p-6">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Guía de Instrucciones -->
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> Mail Server Configuration</h5>
                <p class="mb-2">To properly configure sending emails from the platform, follow these steps:</p>
                <ol class="list-decimal pl-5 space-y-1">
                    <li>Enter your SMTP server data (you can get them from your email provider)</li>
                    <li>Configure the email address from which messages will be sent</li>
                    <li>Save the changes and use the "Test Configuration" button to verify that everything works correctly</li>
                </ol>
            </div>

            <form action="{{ route('admin.settings.update', 'email') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">SMTP Server Configuration</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="mail_driver" class="block text-sm font-medium text-gray-700 mb-1">Mail Driver</label>
                                <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_driver" name="mail_driver">
                                    <option value="smtp" {{ (isset($settings['mail_driver']) && $settings['mail_driver'] == 'smtp') ? 'selected' : '' }}>SMTP</option>
                                    <option value="mailhog" {{ (isset($settings['mail_driver']) && $settings['mail_driver'] == 'mailhog') ? 'selected' : '' }}>MailHog (Testing)</option>
                                    <option value="sendmail" {{ (isset($settings['mail_driver']) && $settings['mail_driver'] == 'sendmail') ? 'selected' : '' }}>Sendmail</option>
                                    <option value="mailgun" {{ (isset($settings['mail_driver']) && $settings['mail_driver'] == 'mailgun') ? 'selected' : '' }}>Mailgun</option>
                                    <option value="ses" {{ (isset($settings['mail_driver']) && $settings['mail_driver'] == 'ses') ? 'selected' : '' }}>Amazon SES</option>
                                    <option value="postmark" {{ (isset($settings['mail_driver']) && $settings['mail_driver'] == 'postmark') ? 'selected' : '' }}>Postmark</option>
                                    <option value="log" {{ (isset($settings['mail_driver']) && $settings['mail_driver'] == 'log') ? 'selected' : '' }}>Log (solo para pruebas)</option>
                                </select>
                                <p class="mt-1 text-xs text-gray-500">Email sending method</p>
                            </div>

                            <div>
                                <label for="mail_host" class="block text-sm font-medium text-gray-700 mb-1">SMTP Host</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_host" name="mail_host" value="{{ $settings['mail_host'] ?? 'smtp.gmail.com' }}">
                                <p class="mt-1 text-xs text-gray-500">Example: smtp.gmail.com, smtp.mailgun.org</p>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="mail_port" class="block text-sm font-medium text-gray-700 mb-1">SMTP Port</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_port" name="mail_port" value="{{ $settings['mail_port'] ?? '587' }}">
                                <p class="mt-1 text-xs text-gray-500">Common ports: 25, 465, 587, 2525</p>
                            </div>

                            <div>
                                <label for="mail_encryption" class="block text-sm font-medium text-gray-700 mb-1">Encryption</label>
                                <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_encryption" name="mail_encryption">
                                    <option value="" {{ (isset($settings['mail_encryption']) && $settings['mail_encryption'] == '') ? 'selected' : '' }}>None</option>
                                    <option value="tls" {{ (isset($settings['mail_encryption']) && $settings['mail_encryption'] == 'tls') ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ (isset($settings['mail_encryption']) && $settings['mail_encryption'] == 'ssl') ? 'selected' : '' }}>SSL</option>
                                </select>
                                <p class="mt-1 text-xs text-gray-500">Type of encryption used</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Authentication Credentials</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="mail_username" class="block text-sm font-medium text-gray-700 mb-1">SMTP Username</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_username" name="mail_username" value="{{ $settings['mail_username'] ?? '' }}">
                                <p class="mt-1 text-xs text-gray-500">This is generally your complete email address</p>
                            </div>

                            <div>
                                <label for="mail_password" class="block text-sm font-medium text-gray-700 mb-1">SMTP Password</label>
                                <input type="password" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_password" name="mail_password" value="{{ $settings['mail_password'] ?? '' }}">
                                <p class="mt-1 text-xs text-gray-500">For Gmail, you may need an application password</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Default Sender</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="mail_from_address" class="block text-sm font-medium text-gray-700 mb-1">Sender Email Address</label>
                                <input type="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_from_address" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? 'noreply@eatzhub.com' }}">
                                <p class="mt-1 text-xs text-gray-500">Email address that will appear as the sender in all emails sent</p>
                            </div>

                            <div>
                                <label for="mail_from_name" class="block text-sm font-medium text-gray-700 mb-1">Sender Name</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="mail_from_name" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? 'EatzHub' }}">
                                <p class="mt-1 text-xs text-gray-500">Name that will appear as the sender in all emails sent</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end space-x-3">
                    <button type="button" id="test-email-btn" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Test Configuration
                    </button>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Settings
                    </button>
                </div>
            </form>

            <!-- Modal de prueba de correo -->
            <div id="test-email-modal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 max-w-md w-full">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Email Test Configuration</h3>
                        <button type="button" id="close-modal" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Close</span>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Send a test email to verify the configuration.</p>
                    </div>
                    <div class="mb-4">
                        <label for="test_email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" id="test_email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="email@example.com">
                    </div>
                    <div id="test-email-result" class="mb-4 hidden"></div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" id="cancel-test" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Cancel
                        </button>
                        <button type="button" id="send-test-email" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Send Test
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mailDriverSelect = document.getElementById('mail_driver');
        const mailHostInput = document.getElementById('mail_host');
        const mailPortInput = document.getElementById('mail_port');
        const mailEncryptionSelect = document.getElementById('mail_encryption');
        const mailUsernameInput = document.getElementById('mail_username');
        const mailPasswordInput = document.getElementById('mail_password');
        
        // Handle MailHog configuration
        function handleMailDriverChange() {
            if (mailDriverSelect.value === 'mailhog') {
                // Auto-configure MailHog settings
                mailHostInput.value = 'localhost';
                mailPortInput.value = '1025';
                mailEncryptionSelect.value = '';
                mailUsernameInput.value = '';
                mailPasswordInput.value = '';
                
                // Disable fields for MailHog
                mailHostInput.setAttribute('readonly', true);
                mailPortInput.setAttribute('readonly', true);
                mailEncryptionSelect.setAttribute('disabled', true);
                mailUsernameInput.setAttribute('readonly', true);
                mailPasswordInput.setAttribute('readonly', true);
                
                // Add visual indication
                [mailHostInput, mailPortInput, mailUsernameInput, mailPasswordInput].forEach(input => {
                    input.classList.add('bg-gray-100');
                });
                mailEncryptionSelect.classList.add('bg-gray-100');
            } else {
                // Enable fields for other drivers
                mailHostInput.removeAttribute('readonly');
                mailPortInput.removeAttribute('readonly');
                mailEncryptionSelect.removeAttribute('disabled');
                mailUsernameInput.removeAttribute('readonly');
                mailPasswordInput.removeAttribute('readonly');
                
                // Remove visual indication
                [mailHostInput, mailPortInput, mailUsernameInput, mailPasswordInput].forEach(input => {
                    input.classList.remove('bg-gray-100');
                });
                mailEncryptionSelect.classList.remove('bg-gray-100');
                
                // Reset to default SMTP values if needed
                if (mailDriverSelect.value === 'smtp' && mailHostInput.value === 'localhost') {
                    mailHostInput.value = 'smtp.gmail.com';
                    mailPortInput.value = '587';
                    mailEncryptionSelect.value = 'tls';
                }
            }
        }
        
        // Initial setup
        handleMailDriverChange();
        
        // Listen for changes
        mailDriverSelect.addEventListener('change', handleMailDriverChange);

        const testEmailBtn = document.getElementById('test-email-btn');
        const testEmailModal = document.getElementById('test-email-modal');
        const closeModal = document.getElementById('close-modal');
        const cancelTest = document.getElementById('cancel-test');
        const sendTestEmail = document.getElementById('send-test-email');
        const testEmailResult = document.getElementById('test-email-result');
        
        // Show modal
        testEmailBtn.addEventListener('click', function() {
            testEmailModal.classList.remove('hidden');
        });
        
        // Close modal
        function closeTestEmailModal() {
            testEmailModal.classList.add('hidden');
            testEmailResult.classList.add('hidden');
            testEmailResult.innerHTML = '';
        }
        
        closeModal.addEventListener('click', closeTestEmailModal);
        cancelTest.addEventListener('click', closeTestEmailModal);
        
        // Send test email
        sendTestEmail.addEventListener('click', function() {
            const testEmail = document.getElementById('test_email').value;
            
            if (!testEmail) {
                testEmailResult.innerHTML = `
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p>Please enter a valid email address.</p>
                        </div>
                    </div>
                `;
                testEmailResult.classList.remove('hidden');
                return;
            }
            
            // Mostrar cargando
            testEmailResult.innerHTML = `
                <div class="flex items-center justify-center text-indigo-600">
                    <i class="fas fa-spinner fa-spin mr-2"></i>
                    <p>Sending test email...</p>
                </div>
            `;
            testEmailResult.classList.remove('hidden');
            
            // Enviar solicitud AJAX para enviar correo de prueba
            fetch('{{ route("admin.settings.test-email") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email: testEmail })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let message = data.message;
                    if (mailDriverSelect.value === 'mailhog') {
                        message += '<br><br><strong>MailHog:</strong> Check your emails at <a href="http://localhost:8025" target="_blank" class="text-blue-600 underline">http://localhost:8025</a>';
                    }
                    testEmailResult.innerHTML = `
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <p>${message}</p>
                            </div>
                        </div>
                    `;
                } else {
                    testEmailResult.innerHTML = `
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <p>${data.message}</p>
                            </div>
                        </div>
                    `;
                }
            })
            .catch(error => {
                testEmailResult.innerHTML = `
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p>Error sending test email. Please try again.</p>
                        </div>
                    </div>
                `;
            });
        });
    });
</script>
@endpush
@endsection 