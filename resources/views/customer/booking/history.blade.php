@extends('layout.customer')
@section('content')
    <div class="max-w-5xl mx-auto px-4 py-10">
        <h2 class="text-3xl font-bold mb-8 text-gray-800">
            Booking History
        </h2>

        <div id="booking-list">
            <div class="text-center text-gray-500 py-20" id="loading">
                Loading bookings...
            </div>
        </div>

        <!-- Pagination container -->
        <div id="pagination" class="mt-8 flex justify-center items-center space-x-4 hidden">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>

    <script>
        let currentPage = 1;
        let totalPages = 1;

        document.addEventListener('DOMContentLoaded', async () => {
            await loadBookings(currentPage);
        });

        async function loadBookings(page = 1) {
            const bookingList = document.getElementById('booking-list');
            const paginationDiv = document.getElementById('pagination');
            const loading = document.getElementById('loading');

            // Show loading state
            bookingList.innerHTML = '<div class="text-center text-gray-500 py-20" id="loading">Loading bookings...</div>';
            paginationDiv.classList.add('hidden');

            try {
                const response = await fetch(`/booking/list?page=${page}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) throw new Error('Failed to fetch bookings');

                const data = await response.json();

                if (!data.success || !data.data) {
                    bookingList.innerHTML = '<div class="text-center text-gray-500 py-20">No bookings found.</div>';
                    return;
                }

                // Extract pagination info
                const pagination = data.data;
                currentPage = pagination.current_page || 1;
                totalPages = pagination.last_page || 1;
                
                // Check if we have array of bookings or paginated data
                const bookings = pagination.data || pagination;

                // Clear loading
                bookingList.innerHTML = '';

                if (bookings.length === 0) {
                    bookingList.innerHTML = '<div class="text-center text-gray-500 py-20">No bookings found.</div>';
                    return;
                }

                // Render bookings
                bookings.forEach((booking, index) => {
                    try {
                        const status = booking.status?.toLowerCase() === 'pending' ? 
                            '<span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700">Pending</span>' :
                            '<span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">' + (booking.status ?? 'Confirmed') + '</span>';

                        const paymentAmount = booking.payment?.amount ?? '0.00';
                        const paymentMethod = booking.payment?.payment_method ?? 'Cash';
                        const paymentStatus = booking.payment?.payment_status ?? 'Pending';
                        const paymentStatusClass = paymentStatus === 'Paid' ? 'text-green-600' : 'text-red-500';

                        const bookingDiv = document.createElement('div');
                        bookingDiv.className = 'bg-white rounded-xl shadow-sm border mb-6 p-6 hover:shadow-md transition';
                        bookingDiv.innerHTML = `
                            <!-- Header -->
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-xl font-semibold text-gray-800">
                                    ${booking.room?.room_type?.name ?? 'Unknown'} Room
                                </h3>
                                ${status}
                            </div>

                            <!-- Info Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                                <p><span class="font-medium text-gray-700">Check-in:</span> ${booking.check_in_date}</p>
                                <p><span class="font-medium text-gray-700">Check-out:</span> ${booking.check_out_date}</p>
                                <p><span class="font-medium text-gray-700">Booked at:</span> ${new Date(booking.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})} · ${new Date(booking.created_at).toLocaleDateString()}</p>
                                <p><span class="font-medium text-gray-700">Price:</span> RM ${parseFloat(paymentAmount).toFixed(2)}</p>
                                <p><span class="font-medium text-gray-700">Payment Method:</span> ${paymentMethod}</p>
                                <p><span class="font-medium text-gray-700">Payment Status:</span> <span class="${paymentStatusClass}">${paymentStatus}</span></p>
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-3 mt-6">
                                
                                <form action="{{ route('booking.detail') }}" method="GET">
                                    @csrf
                                    <button class="px-4 py-2 rounded-lg border border-blue-500 text-blue-500 text-sm font-medium hover:bg-blue-50 transition">Details</button>
                                <form />

                                ${booking.status?.toLowerCase() !== 'cancelled' ? 
                                    '<button class="px-4 py-2 rounded-lg border border-red-500 text-red-500 text-sm font-medium hover:bg-red-50 transition">Cancel</button>' : ''
                                }
                            </div>
                        `;

                        bookingList.appendChild(bookingDiv);
                    } catch (renderError) {
                        console.error(`Error rendering booking ${index}:`, renderError, booking);
                    }
                });

                // Render pagination
                renderPagination();

            } catch (err) {
                bookingList.innerHTML = `<div class="text-center text-red-500 py-20">Error loading bookings: ${err.message}</div>`;
                console.error(err);
            }
        }

        function renderPagination() {
            const paginationDiv = document.getElementById('pagination');
            
            if (totalPages <= 1) {
                paginationDiv.classList.add('hidden');
                return;
            }

            paginationDiv.classList.remove('hidden');
            
            let paginationHTML = '';

            // Previous button
            if (currentPage > 1) {
                paginationHTML += `
                    <button onclick="changePage(${currentPage - 1})" 
                            class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Previous
                    </button>
                `;
            } else {
                paginationHTML += `
                    <button disabled 
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-400 cursor-not-allowed flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Previous
                    </button>
                `;
            }

            // Page numbers
            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }

            if (startPage > 1) {
                paginationHTML += `
                    <button onclick="changePage(1)" 
                            class="px-3 py-2 rounded-lg hover:bg-gray-50 ${currentPage === 1 ? 'bg-blue-100 text-blue-600' : ''}">
                        1
                    </button>
                `;
                if (startPage > 2) {
                    paginationHTML += `<span class="px-2 text-gray-500">...</span>`;
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                paginationHTML += `
                    <button onclick="changePage(${i})" 
                            class="px-3 py-2 rounded-lg hover:bg-gray-50 ${currentPage === i ? 'bg-blue-600 text-white' : 'text-gray-700'}">
                        ${i}
                    </button>
                `;
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    paginationHTML += `<span class="px-2 text-gray-500">...</span>`;
                }
                paginationHTML += `
                    <button onclick="changePage(${totalPages})" 
                            class="px-3 py-2 rounded-lg hover:bg-gray-50 ${currentPage === totalPages ? 'bg-blue-100 text-blue-600' : ''}">
                        ${totalPages}
                    </button>
                `;
            }

            // Next button
            if (currentPage < totalPages) {
                paginationHTML += `
                    <button onclick="changePage(${currentPage + 1})" 
                            class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition flex items-center">
                        Next
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                `;
            } else {
                paginationHTML += `
                    <button disabled 
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-400 cursor-not-allowed flex items-center">
                        Next
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                `;
            }

            // Page info
            paginationHTML += `
                <div class="text-sm text-gray-600 ml-4">
                    Page ${currentPage} of ${totalPages}
                </div>
            `;

            paginationDiv.innerHTML = paginationHTML;
        }

        function changePage(page) {
            if (page < 1 || page > totalPages || page === currentPage) return;
            currentPage = page;
            loadBookings(page);
            
            // Scroll to top of booking list
            document.getElementById('booking-list').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endsection