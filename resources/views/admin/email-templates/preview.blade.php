@extends('layouts.admin')

@section('title', 'Email Template Preview')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Email Template Preview</h1>
                    <p class="mt-2 text-gray-600">{{ $emailTemplate->name }} ({{ $emailTemplate->key }})</p>
                </div>
                <div class="flex space-x-3">
                    <button onclick="testConnection()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700">
                        <i class="fas fa-plug mr-2"></i>
                        Test Connection
                    </button>
                    <button onclick="sendTestEmailDirect()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Direct (MailHog)
                    </button>
                    <button onclick="sendTestEmail()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Test Email
                    </button>
                    <a href="{{ route('admin.email-templates.edit', $emailTemplate) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Template
                    </a>
                    <a href="{{ route('admin.email-templates.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Templates
                    </a>
                </div>
            </div>
        </div>

        <!-- Template Info -->
        <div class="bg-white rounded-lg shadow mb-6 p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Template Name</h3>
                    <p class="mt-1 text-lg text-gray-900">{{ $emailTemplate->name }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Category</h3>
                    <span class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                        @if($emailTemplate->category == 'orders') bg-blue-100 text-blue-800
                        @elseif($emailTemplate->category == 'users') bg-green-100 text-green-800
                        @elseif($emailTemplate->category == 'restaurants') bg-purple-100 text-purple-800
                        @elseif($emailTemplate->category == 'payments') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($emailTemplate->category) }}
                    </span>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Status</h3>
                    <span class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                        {{ $emailTemplate->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <i class="fas {{ $emailTemplate->is_active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                        {{ $emailTemplate->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Preview Tabs -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex">
                    <button onclick="showTab('html')" id="html-tab" class="tab-button active w-1/2 py-4 px-6 text-center border-b-2 font-medium text-sm">
                        <i class="fas fa-code mr-2"></i>HTML Preview
                    </button>
                    <button onclick="showTab('text')" id="text-tab" class="tab-button w-1/2 py-4 px-6 text-center border-b-2 font-medium text-sm">
                        <i class="fas fa-file-alt mr-2"></i>Text Preview
                    </button>
                </nav>
            </div>

            <!-- HTML Preview -->
            <div id="html-content" class="tab-content">
                <div class="p-6">
                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Subject</h3>
                        <div class="bg-gray-50 rounded-md p-3 border">
                            <code class="text-sm">{{ $rendered['subject'] ?? $emailTemplate->subject }}</code>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">HTML Content</h3>
                        <div class="border rounded-md overflow-hidden">
                            <iframe id="html-preview" class="w-full h-96 border-0" srcdoc="{{ htmlspecialchars($rendered['html_content'] ?? $emailTemplate->html_content) }}"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Text Preview -->
            <div id="text-content" class="tab-content hidden">
                <div class="p-6">
                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Subject</h3>
                        <div class="bg-gray-50 rounded-md p-3 border">
                            <code class="text-sm">{{ $rendered['subject'] ?? $emailTemplate->subject }}</code>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Text Content</h3>
                        <div class="bg-gray-50 rounded-md p-4 border">
                            <pre class="text-sm text-gray-800 whitespace-pre-wrap">{{ $rendered['text_content'] ?? $emailTemplate->text_content }}</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variables Used -->
        @if(isset($sampleData) && count($sampleData) > 0)
        <div class="mt-6 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Sample Variables Used</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($sampleData as $key => $value)
                    <div class="bg-gray-50 rounded-md p-3">
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $key }}</div>
                        <div class="mt-1 text-sm text-gray-900">{{ is_array($value) ? json_encode($value) : $value }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Test Email Modal -->
<div id="testEmailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Send Test Email</h3>
                <button onclick="closeTestModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="testEmailForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" id="testEmail" required 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="test@example.com">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Custom Variables (JSON)</label>
                    <textarea id="testVariables" rows="3" 
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                              placeholder='{"variable": "value"}'></textarea>
                    <p class="text-xs text-gray-500 mt-1">Optional: Additional variables in JSON format</p>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeTestModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-paper-plane mr-2"></i>Send
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-indigo-500', 'text-indigo-600');
        button.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
    });
    
    // Show selected tab content
    document.getElementById(tabName + '-content').classList.remove('hidden');
    
    // Add active class to selected tab
    const activeTab = document.getElementById(tabName + '-tab');
    activeTab.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
    activeTab.classList.add('active', 'border-indigo-500', 'text-indigo-600');
}

function sendTestEmail() {
    document.getElementById('testEmailModal').classList.remove('hidden');
    document.getElementById('testEmail').focus();
}

function testConnection() {
    console.log('Testing connection...');
    
    fetch(`{{ route('admin.email-templates.send-test', $emailTemplate) }}`.replace('send-test', 'test-connection'), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            test: 'connection'
        })
    })
    .then(response => {
        console.log('Test response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Test response data:', data);
        alert('Conexión exitosa: ' + data.message);
    })
    .catch(error => {
        console.error('Test error:', error);
        alert('Error de conexión: ' + error.message);
    });
}

function closeTestModal() {
    document.getElementById('testEmailModal').classList.add('hidden');
    document.getElementById('testEmailForm').reset();
}

document.getElementById('testEmailForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('testEmail').value;
    const variables = document.getElementById('testVariables').value;
    
    console.log('Sending test email to:', email);
    console.log('Variables:', variables);
    
    const submitButton = e.target.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enviando...';
    submitButton.disabled = true;
    
    const requestData = {
        test_email: email,
        variables: variables
    };
    
    console.log('Request data:', requestData);
    
    fetch(`{{ route('admin.email-templates.send-test', $emailTemplate) }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(requestData)
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data.success) {
            alert('¡Email de prueba enviado exitosamente!');
            closeTestModal();
        } else {
            console.error('Error in response:', data);
            alert('Error: ' + (data.message || data.errors || 'Error desconocido'));
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        alert('Error enviando email de prueba: ' + error.message);
    })
    .finally(() => {
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
    });
});

// Close modal with Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeTestModal();
    }
});

// Initialize first tab
document.addEventListener('DOMContentLoaded', function() {
    showTab('html');
});

function sendTestEmailDirect() {
    const email = prompt('Ingresa el email para la prueba:');
    if (!email) return;
    
    console.log('Enviando email directo a MailHog...');
    
    fetch(`{{ route('admin.email-templates.send-test', $emailTemplate) }}`.replace('send-test', 'send-test-direct'), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            test_email: email
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log('Respuesta:', data);
        if (data.success) {
            alert('¡Email enviado exitosamente! Revisa MailHog en http://localhost:8025');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: ' + error.message);
    });
}
</script>

<style>
.tab-button.active {
    @apply border-indigo-500 text-indigo-600;
}

.tab-button:not(.active) {
    @apply border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300;
}
</style>
@endpush 