<div class="max-w-5xl mx-auto my-10">
    <!-- Container with gradient background and shadow -->
    <div class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100">
        <!-- Decorative header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-4">
            <div class="text-center">
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-2">
                    Find Your Perfect Stay
                </h2>
                <p class="text-blue-100 text-sm md:text-base">
                    Check room availability and book your dream getaway
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-300 to-indigo-300 mx-auto mt-3 rounded-full"></div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="p-6 md:p-8">
            <form action="{{ route('room_types.index') }}" method="GET" 
                  class="space-y-6 md:space-y-0 md:grid md:grid-cols-4 gap-6 items-end">
                
                <!-- Check-in Date -->
                <div class="group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Check-in Date
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <input id="check_in_date" 
                               type="date" 
                               name="check_in_date"
                               min="{{ now()->toDateString() }}"
                               required
                               class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all duration-300 group-hover:border-blue-300"
                               aria-label="Select check-in date">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Earliest: Today</p>
                </div>

                <!-- Check-out Date -->
                <div class="group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Check-out Date
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <input id="check_out_date" 
                               type="date" 
                               name="check_out_date"
                               required
                               class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all duration-300 group-hover:border-blue-300"
                               aria-label="Select check-out date">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Minimum: 1 night stay</p>
                </div>

                <!-- Occupancy -->
                <div class="group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 4.65a4.5 4.5 0 01-9 0m9 0a4.5 4.5 0 00-9 0"/>
                        </svg>
                        Guests
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <input type="number" 
                               name="occupancy" 
                               min="1" 
                               max="14"
                               placeholder="Number of guests"
                               class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all duration-300 group-hover:border-blue-300"
                               aria-label="Number of guests">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Maximum: 14 guests per room</p>
                </div>

                <!-- Submit Button -->
                <div class="md:flex md:items-end">
                    <button type="submit"
                            class="w-full group relative bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl active:scale-95">
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span class="text-base">View Available Rooms</span>
                        </span>
                        
                        </div>
                    </button>
                </div>
            </form>

            <!-- Quick Tips -->
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="flex flex-wrap items-center justify-center gap-4 text-sm text-gray-600">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Best price guarantee</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Free cancellation</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>No booking fees</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkIn = document.getElementById('check_in_date');
        const checkOut = document.getElementById('check_out_date');

        // Format today's date for input
        const today = new Date().toISOString().split('T')[0];
        checkIn.value = today;

        function setCheckoutDate() {
            if (!checkIn.value) return;

            const date = new Date(checkIn.value);
            date.setDate(date.getDate() + 1);

            const nextDay = date.toISOString().split('T')[0];

            checkOut.value = nextDay;
            checkOut.min = nextDay;
            
            // Add visual feedback
            checkIn.classList.add('border-green-500', 'bg-green-50');
            setTimeout(() => {
                checkIn.classList.remove('border-green-500', 'bg-green-50');
            }, 1000);
        }

        // Set initial dates
        setCheckoutDate();

        // Update when check-in changes
        checkIn.addEventListener('change', setCheckoutDate);

        // Add input validation styling
        [checkIn, checkOut].forEach(input => {
            input.addEventListener('blur', function() {
                if (this.validity.valid) {
                    this.classList.add('border-green-500', 'bg-green-50');
                    setTimeout(() => {
                        this.classList.remove('border-green-500', 'bg-green-50');
                    }, 1500);
                } else {
                    this.classList.add('border-red-500', 'bg-red-50');
                }
            });

            input.addEventListener('focus', function() {
                this.classList.remove('border-red-500', 'bg-red-50', 'border-green-500', 'bg-green-50');
            });
        });

        // Occupancy input validation
        const occupancyInput = document.querySelector('input[name="occupancy"]');
        if (occupancyInput) {
            occupancyInput.addEventListener('change', function() {
                if (this.value < 1) this.value = 1;
                if (this.value > 10) this.value = 10;
                
                if (this.validity.valid) {
                    this.classList.add('border-green-500', 'bg-green-50');
                    setTimeout(() => {
                        this.classList.remove('border-green-500', 'bg-green-50');
                    }, 1500);
                }
            });
        }

        // Form submission feedback
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = `
                    <span class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Searching Rooms...</span>
                    </span>
                `;
                submitBtn.disabled = true;
            }
        });
    });

    // Add custom styles
    const style = document.createElement('style');
    style.textContent = `
        /* Custom date input styling */
        input[type="date"] {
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
        
        /* Animations */
        @keyframes bounceRight {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(5px); }
        }
        
        .animate-bounce-right {
            animation: bounceRight 1s infinite;
        }
        
        /* Smooth transitions */
        input, button, label {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Focus states */
        input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .md\\:grid-cols-4 {
                grid-template-columns: 1fr;
            }
            
            .md\\:space-y-0 {
                row-gap: 1.5rem;
            }
        }
    `;
    document.head.appendChild(style);
</script>