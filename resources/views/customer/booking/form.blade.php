@extends('layout.customer')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50 py-8 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Complete Your Booking</h1>
            <p class="text-gray-600">Secure your stay with just a few details</p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-indigo-600 mx-auto mt-4 rounded-full"></div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in">
            <!-- Progress Indicator -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-4 text-white">
                <div class="flex items-center justify-center space-x-4">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-white text-blue-600 rounded-full flex items-center justify-center font-bold">1</div>
                        <span class="ml-2 font-medium">Booking Details</span>
                    </div>
                    <div class="h-1 w-12 bg-blue-400 rounded"></div>
                    <div class="flex items-center opacity-50">
                        <div class="w-8 h-8 bg-blue-400 text-white rounded-full flex items-center justify-center font-bold">2</div>
                        <span class="ml-2 font-medium">Payment</span>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">
                <!-- Success/Info Alert -->
                <div class="mb-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                    <div class="flex items-start">
                        <i class="fas fa-clock text-blue-600 mr-3 text-lg mt-0.5"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Quick & Secure Booking</p>
                            <p class="text-gray-600 text-sm mt-1">Complete this form to proceed to payment. Your booking will be confirmed instantly.</p>
                        </div>
                    </div>
                </div>

                <!-- Error Alert -->
                <div id="error-alert" class="hidden mb-6 p-4 bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl shadow-sm">
                    <div class="flex">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg mt-0.5"></i>
                        <div class="flex-1">
                            <p class="font-semibold text-red-800 mb-2">Please fix the following errors:</p>
                            <ul id="error-list" class="list-disc pl-5 space-y-1 text-red-700"></ul>
                        </div>
                    </div>
                </div>

                <!-- Loading Spinner -->
                <div id="loading" class="hidden mb-6 text-center py-8">
                    <div class="inline-block relative">
                        <div class="w-16 h-16 border-4 border-blue-200 rounded-full"></div>
                        <div class="w-16 h-16 border-4 border-blue-600 border-t-transparent rounded-full absolute top-0 left-0 animate-spin"></div>
                    </div>
                    <p class="mt-4 text-gray-700 font-medium">Processing your booking...</p>
                    <p class="text-gray-500 text-sm">Please wait while we secure your dates</p>
                </div>

                <!-- Form -->
                <form id="booking-form" class="space-y-6">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                    <input type="hidden" name="room_id" id="room_id_hidden" value="{{ old('room_id', $room_id ?? '') }}">
                    <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                    <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                    <input type="hidden" name="phone_number" value="{{ Auth::user()->phone_number }}">
                    
                    <!-- Room ID Section -->
                    <div class="space-y-2">
                        <label class="text-gray-700 font-semibold flex items-center">
                            <i class="fas fa-door-closed text-blue-600 mr-2"></i>
                            Room Information
                        </label>
                        @if(!isset($room_id))
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input 
                                    type="number" 
                                    name="room_id" 
                                    id="room_id" 
                                    value="{{ old('room_id') }}" 
                                    required
                                    placeholder="Enter room number"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition group-hover:border-blue-400"
                                >
                            </div>
                            <p class="text-sm text-gray-500">Enter the room ID you wish to book</p>
                        @else
                            <div class="p-4 bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl border border-emerald-200">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-hotel text-emerald-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Selected Room</p>
                                        <p class="font-bold text-xl text-gray-800">Room #{{ $room_id }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- User Information Card -->
                    <div class="p-4 bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl border border-gray-200">
                        <label class="text-gray-700 font-semibold flex items-center mb-3">
                            <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                            Your Information
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Name</p>
                                <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-semibold text-gray-800">{{ Auth::user()->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Phone</p>
                                <p class="font-semibold text-gray-800">{{ Auth::user()->phone_number }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date Selection -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Check-in Date -->
                        <div class="space-y-2">
                            <label for="check_in_date" class="text-gray-700 font-semibold flex items-center">
                                <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>
                                Check-in Date
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-day text-gray-400"></i>
                                </div>
                                <input 
                                    type="date" 
                                    name="check_in_date" 
                                    id="check_in_date" 
                                    value="{{ old('check_in_date', $check_in_date ?? now()->toDateString() ) }}" 
                                    required
                                    min="{{ now()->toDateString() }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition group-hover:border-blue-400 date-input-native"
                                >
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <i class="far fa-calendar"></i>
                                Earliest: Today
                            </div>
                        </div>

                        <!-- Check-out Date -->
                        <div class="space-y-2">
                            <label for="check_out_date" class="text-gray-700 font-semibold flex items-center">
                                <i class="fas fa-calendar-check text-blue-600 mr-2"></i>
                                Check-out Date
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-day text-gray-400"></i>
                                </div>
                                <input 
                                    type="date" 
                                    name="check_out_date" 
                                    id="check_out_date" 
                                    value="{{ old('check_out_date', $check_out_date ?? now()->addDay()->toDateString() ) }}" 
                                    required
                                    min="{{ now()->addDay()->toDateString() }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition group-hover:border-blue-400 date-input-native"
                                >
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <i class="far fa-calendar"></i>
                                Minimum: 1 night stay
                            </div>
                        </div>
                    </div>

                    <!-- Occupancy -->
                    <div class="space-y-2">
                        <label for="occupancy" class="text-gray-700 font-semibold flex gap-2 items-center">
                            <i class="fas fa-people-group text-blue-600"></i>
                            Occupancy
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-group text-gray-400"></i>
                            </div>
                            <input 
                                type="number" 
                                name="occupancy" 
                                id="occupancy" 
                                value="{{ old('occupancy') }}" 
                                required
                                min="1"
                                max="10"
                                placeholder="Number of guests"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition group-hover:border-blue-400"
                            >
                        </div>
                        <p class="text-sm text-gray-500">Maximum {{ old('max_occupancy') }} guests per room</p>
                    </div>

                    <!-- Stay Duration Calculator -->
                    <div id="duration-display" class="p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border border-purple-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Stay Duration</p>
                                <p id="nights-count" class="font-bold text-2xl text-gray-800">Calculating...</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600">Selected Dates</p>
                                <p id="date-range" class="font-semibold text-gray-700"></p>
                            </div>
                        </div>
                        <div class="mt-2 pt-2 border-t border-purple-100">
                            <p class="text-xs text-gray-500">Dates will be confirmed upon booking completion</p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button 
                            type="submit"
                            id="submit-btn"
                            class="w-full group relative bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:shadow"
                        >
                            <span class="flex items-center justify-center">
                                <i class="fas fa-check-circle mr-2 transition-transform group-hover:scale-110"></i>
                                <span class="text-lg">Confirm Booking & Continue to Payment</span>
                            </span>
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <i class="fas fa-arrow-right text-white animate-bounce-x"></i>
                            </div>
                        </button>
                        <p class="text-center text-gray-500 text-sm mt-3">
                            <i class="fas fa-lock mr-1"></i>
                            Secure payment • Instant confirmation • Free cancellation
                        </p>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-6 p-4 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-start">
                <i class="fas fa-question-circle text-gray-400 mr-3 text-lg mt-1"></i>
                <div>
                    <p class="font-semibold text-gray-800">Need help with your booking?</p>
                    <p class="text-gray-600 text-sm mt-1">Contact our 24/7 support team at <span class="font-semibold text-blue-600">support@hotel.com</span> or call <span class="font-semibold text-blue-600">+1 (800) 123-4567</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes bounceX {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(10px); }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }
    
    .animate-bounce-x {
        animation: bounceX 1s infinite;
    }
    
    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
    
    /* Native Date Input Styling */
    input[type="date"] {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'/%3E%3C/svg%3E");
        background-position: right 1rem center;
        background-repeat: no-repeat;
        background-size: 1.25rem;
        padding-right: 3rem !important;
        cursor: pointer;
    }
    
    input[type="date"]::-webkit-calendar-picker-indicator {
        opacity: 0;
        cursor: pointer;
        width: 2.5rem;
        height: 2.5rem;
        position: absolute;
        right: 0.5rem;
    }
    
    /* Date validation styling */
    input[type="date"]:valid:not(:placeholder-shown) {
        border-color: #10b981;
        background-color: #f0fdf4;
    }
    
    input[type="date"]:invalid:not(:placeholder-shown) {
        border-color: #ef4444;
        background-color: #fef2f2;
    }
    
    input[type="date"]:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Smooth transitions */
    input, button, .hover-lift {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Disabled state */
    button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Responsive adjustments */
    @media (max-width: 640px) {
        .grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    /* 
    ELEMENTS
     */
    const form = document.getElementById('booking-form');
    const submitBtn = document.getElementById('submit-btn');
    const loading = document.getElementById('loading');
    const errorAlert = document.getElementById('error-alert');
    const errorList = document.getElementById('error-list');
    const checkInInput = document.getElementById('check_in_date');
    const checkOutInput = document.getElementById('check_out_date');
    const durationDisplay = document.getElementById('duration-display');
    const nightsCount = document.getElementById('nights-count');
    const dateRange = document.getElementById('date-range');
    
    /* 
    DATE CALCULATION & VALIDATION
     */
    
    // Format date to readable string
    const formatDate = (dateString) => {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { 
            weekday: 'short', 
            month: 'short', 
            day: 'numeric',
            year: 'numeric'
        });
    };
    
    // Calculate nights between dates
    const calculateNights = (checkIn, checkOut) => {
        const oneDay = 24 * 60 * 60 * 1000;
        const diffTime = Math.abs(new Date(checkOut) - new Date(checkIn));
        return Math.round(diffTime / oneDay);
    };
    
    // Update duration display
    const updateDurationDisplay = () => {
        const checkIn = checkInInput.value;
        const checkOut = checkOutInput.value;
        
        if (checkIn && checkOut) {
            const nights = calculateNights(checkIn, checkOut);
            if (nights > 0) {
                nightsCount.textContent = `${nights} night${nights !== 1 ? 's' : ''}`;
                dateRange.textContent = `${formatDate(checkIn)} → ${formatDate(checkOut)}`;
                durationDisplay.classList.remove('hidden');
                return true;
            }
        }
        nightsCount.textContent = 'Calculating...';
        dateRange.textContent = '';
        durationDisplay.classList.remove('hidden');
        return false;
    };
    
    // Validate date selection
    const validateDates = () => {
        const checkIn = checkInInput.value;
        const checkOut = checkOutInput.value;
        const today = new Date().toISOString().split('T')[0];
        
        errorList.innerHTML = '';
        
        // Basic validation
        if (!checkIn || !checkOut) {
            return { valid: false, message: 'Please select both check-in and check-out dates' };
        }
        
        const checkInDate = new Date(checkIn);
        const checkOutDate = new Date(checkOut);
        
        // Check if check-in is today or in the future
        if (checkIn < today) {
            return { valid: false, message: 'Check-in date cannot be in the past' };
        }
        
        // Check if check-out is after check-in
        if (checkOutDate <= checkInDate) {
            return { valid: false, message: 'Check-out date must be after check-in date' };
        }
        
        // Check if stay is at least 1 night
        const nights = calculateNights(checkInDate, checkOutDate);
        if (nights < 1) {
            return { valid: false, message: 'Minimum stay is 1 night' };
        }
        
        return { valid: true, nights: nights };
    };
    
    // Set min date for check-out based on check-in
    const updateCheckoutMinDate = () => {
        if (checkInInput.value) {
            const checkInDate = new Date(checkInInput.value);
            const nextDay = new Date(checkInDate);
            nextDay.setDate(nextDay.getDate() + 1);
            
            const nextDayStr = nextDay.toISOString().split('T')[0];
            checkOutInput.min = nextDayStr;
            
            // If current check-out is invalid, update it
            if (checkOutInput.value && checkOutInput.value <= checkInInput.value) {
                checkOutInput.value = nextDayStr;
            }
        }
        updateDurationDisplay();
    };
    
    /* 
    EVENT LISTENERS
     */
    
    // Date input listeners
    checkInInput.addEventListener('change', updateCheckoutMinDate);
    checkOutInput.addEventListener('change', updateDurationDisplay);
    
    // Initialize duration display
    updateDurationDisplay();
    
    /* 
    FORM SUBMIT HANDLER
     */
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // Hide any previous errors
        errorAlert.classList.add('hidden');
        errorAlert.classList.remove('animate-shake');
        
        // Validate dates
        const dateValidation = validateDates();
        if (!dateValidation.valid) {
            errorList.innerHTML = `<li>${dateValidation.message}</li>`;
            errorAlert.classList.remove('hidden');
            errorAlert.classList.add('animate-shake');
            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        
        // Show loading state
        loading.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="opacity-70">Processing...</span>';
        
        try {
            const formData = new FormData(form);
            console.log(formData);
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
                // Show error with animation
                errorList.innerHTML = '';
                if (data.errors) {
                    Object.values(data.errors).forEach(errArr => {
                        errArr.forEach(err => {
                            const li = document.createElement('li');
                            li.textContent = err;
                            li.className = 'py-1';
                            errorList.appendChild(li);
                        });
                    });
                } else if (data.message) {
                    const li = document.createElement('li');
                    li.textContent = data.message;
                    li.className = 'py-1';
                    errorList.appendChild(li);
                } else {
                    const li = document.createElement('li');
                    li.textContent = 'Booking failed. Please try again.';
                    li.className = 'py-1';
                    errorList.appendChild(li);
                }
                errorAlert.classList.remove('hidden');
                errorAlert.classList.add('animate-shake');
                
                // Scroll to error
                errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            
            // Success - show success animation then redirect
            if (data.success && data.data.id) {
                submitBtn.innerHTML = '<span><i class="fas fa-check-circle mr-2"></i> Booking Confirmed! Redirecting...</span>';
                submitBtn.classList.remove('from-blue-600', 'to-indigo-700', 'hover:from-blue-700', 'hover:to-indigo-800');
                submitBtn.classList.add('from-green-500', 'to-emerald-600');
                
                // Add celebration animation
                submitBtn.classList.add('animate-pulse');
                
                console.log('Redirecting to payment page for booking:', data.data.id);
                
                // ✅ FIXED: Redirect to payment index with booking ID
                setTimeout(() => {
                    window.location.href = `/payment/${data.data.id}`;
                }, 1500);
            }
            
        } catch (error) {
            console.error('Error:', error);
            errorList.innerHTML = `<li class="py-1">Network error: ${error.message}</li>`;
            errorAlert.classList.remove('hidden');
            errorAlert.classList.add('animate-shake');
        } finally {
            loading.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.innerHTML = `
                <span class="flex items-center justify-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span class="text-lg">Confirm Booking & Continue to Payment</span>
                </span>
            `;
            submitBtn.classList.remove('from-green-500', 'to-emerald-600', 'animate-pulse');
            submitBtn.classList.add('from-blue-600', 'to-indigo-700', 'hover:from-blue-700', 'hover:to-indigo-800');
        }
    });
    
    /* 
    ADDITIONAL UX IMPROVEMENTS
     */
    
    // Add real-time validation feedback
    const validateInput = (input) => {
        if (input.validity.valid) {
            input.classList.remove('border-red-300');
            input.classList.add('border-green-300');
        } else {
            input.classList.remove('border-green-300');
            input.classList.add('border-red-300');
        }
    };
    
    // Add validation on blur
    [checkInInput, checkOutInput].forEach(input => {
        input.addEventListener('blur', () => validateInput(input));
    });
    
    // Prevent form submission on Enter key in inputs
    form.querySelectorAll('input').forEach(input => {
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection