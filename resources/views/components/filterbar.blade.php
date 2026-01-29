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
                        <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>
                        Check-in Date
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-day text-gray-400"></i>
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
                        <i class="fas fa-calendar-check text-blue-600 mr-2"></i>
                        Check-out Date
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-day text-gray-400"></i>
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
                        <i class="fas fa-user-group text-blue-600 mr-2"></i>
                        Guests
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-users text-gray-400"></i>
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
                            <i class="fas fa-search mr-2 transition-transform group-hover:scale-110"></i>
                            <span class="text-base">View Available Rooms</span>
                        </span>
                    </button>
                </div>
            </form>

            <!-- Quick Tips -->
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="flex flex-wrap items-center justify-center gap-4 text-sm text-gray-600">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Best price guarantee</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>Free cancellation</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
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
                if (this.value > 14) this.value = 14;
                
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
                        <i class="fas fa-spinner fa-spin mr-2"></i>
                        <span>Searching Rooms...</span>
                    </span>
                `;
                submitBtn.disabled = true;
            }
        });
    });
</script>