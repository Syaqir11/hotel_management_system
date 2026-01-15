<div class="max-w-5xl mx-auto my-10 bg-white rounded-xl shadow p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Check Room Availability
            </h2>

            <form action="{{ route('room_types.index') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Check-in Date
                    </label>
                    <input id="check_in_date" type="date" name="check_in_date"
                        
                        min="{{ now()->toDateString() }}"
                        required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Check-out Date
                    </label>
                    <input id="check_out_date" type="date" name="check_out_date"
                        
                        required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Occupancy
                    </label>
                    <input type="number" name="occupancy" min="1"
                        placeholder="Guests"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    View Rooms
                </button>
            </form>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const checkIn = document.getElementById('check_in_date');
                const checkOut = document.getElementById('check_out_date');

                function setCheckoutDate() {
                    if (!checkIn.value) return;

                    const date = new Date(checkIn.value);
                    date.setDate(date.getDate() + 1);

                    const nextDay = date.toISOString().split('T')[0];

                    checkOut.value = nextDay;
                    checkOut.min = nextDay;
                }

                // Set on page load
                setCheckoutDate();

                // Update when check-in changes
                checkIn.addEventListener('change', setCheckoutDate);
            });
        </script>
