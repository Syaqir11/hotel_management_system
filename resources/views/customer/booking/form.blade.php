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
                        <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-gray-800">Quick & Secure Booking</p>
                            <p class="text-gray-600 text-sm mt-1">Complete this form to proceed to payment. Your booking will be confirmed instantly.</p>
                        </div>
                    </div>
                </div>

                <!-- Error Alert -->
                <div id="error-alert" class="hidden mb-6 p-4 bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl shadow-sm">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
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
                    <input type="hidden" name="occupancy" value=1>
                    <!-- Room ID Section -->
                    <div class="space-y-2">
                        <label class="text-gray-700 font-semibold flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Room Information
                        </label>
                        @if(!isset($room_id))
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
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
                                        <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                                        </svg>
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
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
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
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Check-in Date
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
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
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                Earliest: Today
                            </div>
                        </div>

                        <!-- Check-out Date -->
                        <div class="space-y-2">
                            <label for="check_out_date" class="text-gray-700 font-semibold flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Check-out Date
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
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
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                Minimum: 1 night stay
                            </div>
                        </div>
                        <label for="check_out_date" class="text-gray-700 font-semibold flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            occupancy
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                                <input 
                                    type="integer" 
                                    name="occupancy" 
                                    id="occupancy" 
                                    value="" 
                                    required
                                    max="{{ $room->max_occupancy }}"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition group-hover:border-blue-400 date-input-native"
                                >
                        </div>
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
                                <svg class="w-5 h-5 mr-2 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-lg">Confirm Booking & Continue to Payment</span>
                            </span>
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-5 h-5 text-white animate-bounce-x" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </div>
                        </button>
                        <p class="text-center text-gray-500 text-sm mt-3">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                            Secure payment • Instant confirmation • Free cancellation
                        </p>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-6 p-4 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-gray-400 mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                </svg>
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
                submitBtn.innerHTML = '<span>✓ Booking Confirmed! Redirecting...</span>';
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
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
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