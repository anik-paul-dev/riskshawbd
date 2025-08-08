@extends('layouts.app')

@section('title', 'Emergency - RikshawBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Emergency Services</h1>
        
        <!-- Emergency Alert -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-8">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-600 text-3xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-red-800">Emergency Assistance</h3>
                    <p class="text-red-700">If you are in immediate danger or need urgent help, use the emergency button below or call our emergency hotline.</p>
                </div>
            </div>
        </div>
        
        <!-- Emergency Button -->
        <div class="text-center mb-8">
            <button onclick="triggerEmergency()" class="bg-red-600 text-white px-8 py-4 rounded-full text-xl font-bold hover:bg-red-700 transition transform hover:scale-105 shadow-lg">
                <i class="fas fa-phone-alt mr-3"></i>
                EMERGENCY SOS
            </button>
            <p class="text-gray-600 mt-2">24/7 Emergency Hotline: 999</p>
        </div>
        
        <!-- Emergency Contacts -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Emergency Contacts</h3>
                
                <form action="{{ route('user.emergency.contacts.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="contact_name" class="block text-sm font-medium text-gray-700 mb-1">Contact Name</label>
                            <input type="text" id="contact_name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Enter contact name" required>
                        </div>
                        
                        <div>
                            <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" id="contact_phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Enter phone number" required>
                        </div>
                        
                        <div>
                            <label for="contact_relationship" class="block text-sm font-medium text-gray-700 mb-1">Relationship</label>
                            <select id="contact_relationship" name="relationship" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Select Relationship</option>
                                <option value="family">Family</option>
                                <option value="friend">Friend</option>
                                <option value="spouse">Spouse</option>
                                <option value="parent">Parent</option>
                                <option value="sibling">Sibling</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700">
                            Add Contact
                        </button>
                    </div>
                </form>
                
                <!-- Saved Contacts -->
                @if($emergencyContacts->count() > 0)
                    <div class="mt-6">
                        <h4 class="text-md font-medium text-gray-800 mb-3">Your Emergency Contacts</h4>
                        <div class="space-y-2">
                            @foreach($emergencyContacts as $contact)
                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $contact->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $contact->phone }} • {{ ucfirst($contact->relationship) }}</p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button onclick="callContact('{{ $contact->phone }}')" class="text-green-600 hover:text-green-700">
                                            <i class="fas fa-phone"></i>
                                        </button>
                                        <form action="{{ route('user.emergency.contacts.destroy', $contact->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Emergency Services -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Emergency Services</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-ambulance text-red-600 text-2xl mr-4"></i>
                            <div>
                                <p class="font-semibold text-gray-800">Ambulance</p>
                                <p class="text-sm text-gray-600">Medical Emergency</p>
                            </div>
                        </div>
                        <button onclick="callEmergency('999')" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                            Call
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-blue-600 text-2xl mr-4"></i>
                            <div>
                                <p class="font-semibold text-gray-800">Police</p>
                                <p class="text-sm text-gray-600">Security Emergency</p>
                            </div>
                        </div>
                        <button onclick="callEmergency('999')" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Call
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-orange-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-fire-extinguisher text-orange-600 text-2xl mr-4"></i>
                            <div>
                                <p class="font-semibold text-gray-800">Fire Service</p>
                                <p class="text-sm text-gray-600">Fire Emergency</p>
                            </div>
                        </div>
                        <button onclick="callEmergency('999')" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700">
                            Call
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-headset text-green-600 text-2xl mr-4"></i>
                            <div>
                                <p class="font-semibold text-gray-800">RikshawBD Support</p>
                                <p class="text-sm text-gray-600">24/7 Customer Support</p>
                            </div>
                        </div>
                        <button onclick="callEmergency('16263')" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            Call
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Safety Tips -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Safety Tips</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-800 mb-2">During Your Ride</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Share your ride details with family or friends</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Always sit in the back seat when possible</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Keep your phone charged and accessible</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Trust your instincts - if something feels wrong, end the ride</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-medium text-gray-800 mb-2">Emergency Procedures</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Use the SOS button in the app for immediate help</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Call emergency services at 999</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Contact your emergency contacts</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5"></i>
                            <span>Report any incidents to RikshawBD support</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Confirmation Modal -->
<div id="emergencyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <div class="text-center">
            <i class="fas fa-exclamation-triangle text-red-600 text-5xl mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Emergency Alert</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to trigger an emergency alert? This will notify your emergency contacts and our support team.</p>
            
            <div class="flex justify-center space-x-4">
                <button onclick="hideEmergencyModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button onclick="confirmEmergency()" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    Yes, Trigger Emergency
                </button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function triggerEmergency() {
        document.getElementById('emergencyModal').classList.remove('hidden');
        document.getElementById('emergencyModal').classList.add('flex');
    }
    
    function hideEmergencyModal() {
        document.getElementById('emergencyModal').classList.add('hidden');
        document.getElementById('emergencyModal').classList.remove('flex');
    }
    
    function confirmEmergency() {
        // Send emergency alert
        fetch('{{ route('user.emergency.trigger') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Emergency alert sent successfully! Help is on the way.');
                hideEmergencyModal();
            } else {
                alert('Failed to send emergency alert. Please call 999 immediately.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please call 999 immediately.');
        });
    }
    
    function callEmergency(number) {
        if (confirm(`Call ${number}?`)) {
            window.location.href = `tel:${number}`;
        }
    }
    
    function callContact(phone) {
        if (confirm(`Call ${phone}?`)) {
            window.location.href = `tel:${phone}`;
        }
    }
</script>
@endsection