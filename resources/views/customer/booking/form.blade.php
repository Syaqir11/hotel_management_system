@extends('layout.customer')
@section('content')
    <div class="max-w-3xl mx-auto my-10 p-6 bg-white rounded-xl shadow-md">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Booking Form</h1>

        <!-- Error Alert -->
        <div id="error-alert" class="hidden mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <ul id="error-list" class="list-disc pl-5"></ul>
        </div>

        <!-- Loading Spinner (ADD THIS) -->
        <div id="loading" class="hidden mb-6 text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <p class="mt-2 text-gray-600">Processing your booking...</p>
        </div>

        <form id="booking-form" class="space-y-4">
            @csrf
            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
            <input type="hidden" name="room_id" value="{{ old('room_id', $room_id ?? '') }}">

            @if(!isset($room_id))
                <div>
                    <label for="room_id" class="block text-gray-700 font-medium mb-1">Room ID</label>
                    <input 
                        type="number" 
                        name="room_id" 
                        id="room_id" 
                        value="{{ old('room_id') }}" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
            @else
                <div class="text-gray-700 font-medium">
                    <p>Room ID: <span class="font-bold">{{ $room_id }}</span></p>
                </div>
            @endif

            <div class="text-gray-700">
                <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><strong>Phone:</strong> {{ Auth::user()->phone_number }}</p>
            </div>

            <div>
                <label for="check_in_date" class="block text-gray-700 font-medium mb-1">Check In Date</label>
                <input 
                    type="date" 
                    name="check_in_date" 
                    id="check_in_date" 
                    value="{{ old('check_in_date', $check_in_date ??  now()->toDateString() ) }}" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="check_out_date" class="block text-gray-700 font-medium mb-1">Check Out Date</label>
                <input 
                    type="date" 
                    name="check_out_date" 
                    id="check_out_date" 
                    value="{{ old('check_out_date', $check_out_date ?? now()->addDay()->toDateString() ) }}" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
            
            <button 
                type="submit"
                id="submit-btn"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
                Book Now
            </button>
        </form>
    </div>

    <script>
        document.getElementById('booking-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            const form = e.target;
            const submitBtn = document.getElementById('submit-btn');
            const loading = document.getElementById('loading');
            const errorAlert = document.getElementById('error-alert');
            const errorList = document.getElementById('error-list');

            // Hide errors, show loading
            errorAlert.classList.add('hidden');
            loading.classList.remove('hidden');
            submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                
                const response = await fetch('{{ route("booking.store") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': formData.get('_token')
                    },
                    body: formData
                });

                const data = await response.json();
                console.log('Booking Response:', data);

                if (!response.ok) {
                    if (data.errors) {
                        errorList.innerHTML = '';
                        Object.values(data.errors).forEach(errorArray => {
                            errorArray.forEach(error => {
                                const li = document.createElement('li');
                                li.textContent = error;
                                errorList.appendChild(li);
                            });
                        });
                        errorAlert.classList.remove('hidden');
                    } else {
                        throw new Error(data.message || 'Booking failed');
                    }
                    return;
                }
                
                // Success - redirect to payment page
                if (data.success && data.data.id) {
                    
                    console.log('Redirecting to:', `/payment/${data.data.id}`);
                    window.location.href = `/payment/${data.data.id}`;
                }

            } catch (error) {
                console.error('Error:', error);
                errorList.innerHTML = `<li>${error.message}</li>`;
                errorAlert.classList.remove('hidden');
            } finally {
                loading.classList.add('hidden');
                submitBtn.disabled = false;
            }
        });
    </script>
@endsection