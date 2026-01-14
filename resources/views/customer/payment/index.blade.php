@extends('layout.customer')
@section('content')
    @php
        $nights = \Carbon\Carbon::parse($booking->check_in_date)
            ->diffInDays(\Carbon\Carbon::parse($booking->check_out_date));
        $amount = $booking->room->price_per_night * max($nights, 1);
    @endphp
    
    <div class="max-w-4xl mx-auto mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- LEFT: Booking Summary -->
        <div class="md:col-span-1 bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4 border-b pb-2">
                Booking Summary
            </h2>

            <p class="text-sm text-gray-600">Room Type</p>
            <p class="font-semibold mb-2">
                {{ $booking->room->room_type->name }}
            </p>

            <p class="text-sm text-gray-600">Room Number</p>
            <p class="font-semibold mb-2">
                #{{ $booking->room->id }}
            </p>

            <p class="text-sm text-gray-600">Stay</p>
            <p class="font-semibold mb-2">
                {{ $booking->check_in_date }} → {{ $booking->check_out_date }}
            </p>

            <hr class="my-4">

            <div class="flex justify-between items-center">
                <span class="text-gray-700 font-medium">Total</span>
                <span class="text-xl font-bold text-blue-600">
                    RM {{ number_format($amount, 2) }}
                </span>
            </div>
        </div>

        <!-- RIGHT: Payment -->
        <div class="md:col-span-2 bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-semibold mb-6">
                Choose Payment Method
            </h2>

            <!-- Error Alert -->
            <div id="payment-error-alert" class="hidden mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul id="payment-error-list" class="list-disc pl-5"></ul>
            </div>

            <!-- Loading Spinner -->
            <div id="payment-loading" class="hidden mb-6 text-center">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <p class="mt-2 text-gray-600">Processing payment...</p>
            </div>

            <form id="payment-form" class="space-y-6" >
                @csrf

                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <input type="hidden" name="amount" value="{{ $amount }}">

                <!-- Payment Method -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

                    <!-- QR -->
                    <label class="border rounded-xl p-5 cursor-pointer transition
                                hover:border-blue-600 hover:shadow
                                has-[:checked]:border-blue-600 has-[:checked]:ring-2 has-[:checked]:ring-blue-200">
                        <input type="radio" name="payment_method" value="QR" class="hidden peer" checked>
                        <div class="flex flex-col items-center gap-2 text-gray-600 peer-checked:text-blue-600">
                            <i class="fa-solid fa-qrcode text-3xl"></i>
                            <span class="font-medium text-sm">QR Pay</span>
                        </div>
                    </label>

                    <!-- Debit -->
                    <label class="border rounded-xl p-5 cursor-pointer transition
                                hover:border-blue-600 hover:shadow
                                has-[:checked]:border-blue-600 has-[:checked]:ring-2 has-[:checked]:ring-blue-200">
                        <input type="radio" name="payment_method" value="Debit" class="hidden peer">
                        <div class="flex flex-col items-center gap-2 text-gray-600 peer-checked:text-blue-600">
                            <i class="fa-solid fa-credit-card text-3xl"></i>
                            <span class="font-medium text-sm">Debit</span>
                        </div>
                    </label>

                    <!-- Credit Card -->
                    <label class="border rounded-xl p-5 cursor-pointer transition
                                hover:border-blue-600 hover:shadow
                                has-[:checked]:border-blue-600 has-[:checked]:ring-2 has-[:checked]:ring-blue-200">
                        <input type="radio" name="payment_method" value="CC" class="hidden peer">
                        <div class="flex flex-col items-center gap-2 text-gray-600 peer-checked:text-blue-600">
                            <i class="fa-brands fa-cc-visa text-3xl"></i>
                            <span class="font-medium text-sm">Credit Card</span>
                        </div>
                    </label>

                    <!-- Cash -->
                    <label class="border rounded-xl p-5 cursor-pointer transition
                                hover:border-blue-600 hover:shadow
                                has-[:checked]:border-blue-600 has-[:checked]:ring-2 has-[:checked]:ring-blue-200">
                        <input type="radio" name="payment_method" value="Cash" class="hidden peer">
                        <div class="flex flex-col items-center gap-2 text-gray-600 peer-checked:text-blue-600">
                            <i class="fa-solid fa-money-bill-wave text-3xl"></i>
                            <span class="font-medium text-sm">Cash</span>
                        </div>
                    </label>

                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    id="payment-submit-btn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition disabled:bg-gray-400 disabled:cursor-not-allowed"
                >
                    Pay RM {{ number_format($amount, 2) }}
                </button>

                <p class="text-xs text-gray-500 mt-3 text-center">
                    This is a demo payment. No real transaction will be made.
                </p>
            </form>
        </div>

    </div>

    <script>
        // Payment Form Submission Handler
        document.getElementById('payment-form').addEventListener('submit', async (e) => {
            e.preventDefault(); // Stop normal form submission

            e.preventDefault();
            console.log('Form submitted!');
            
            // Debug: Check what's in the FormData
            const formData = new FormData(e.target);
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
            }
            
            const form = e.target;
            const submitBtn = document.getElementById('payment-submit-btn');
            const loading = document.getElementById('payment-loading');
            const errorAlert = document.getElementById('payment-error-alert');
            const errorList = document.getElementById('payment-error-list');

            // Hide previous errors
            errorAlert.classList.add('hidden');

            // Show loading
            loading.classList.remove('hidden');
            submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                
                const response = await fetch('{{ route("payment.store") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': formData.get('_token')
                    },
                    body: formData
                });

                const data = await response.json();
                console.log('Payment Response:', data);

                if (!response.ok) {
                    // Handle validation errors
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
                        throw new Error(data.message || 'Payment failed');
                    }
                    return;
                }
                
                // Success - redirect to gateway page
                if (data.success && data.data.id) {
                    window.location.href = `/payment/gateway/${data.data.id}`;
                }

            } catch (error) {
                console.error('Error:', error);
                errorList.innerHTML = `<li>${error.message}</li>`;
                errorAlert.classList.remove('hidden');
            } finally {
                // Hide loading, enable button
                loading.classList.add('hidden');
                submitBtn.disabled = false;
            }
        });
    </script>
@endsection