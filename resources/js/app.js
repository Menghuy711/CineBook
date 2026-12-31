
document.addEventListener('DOMContentLoaded', function () {

    // Find all seat buttons.
    const seatButtons = document.querySelectorAll('.seat-button');

    // Find booking summary elements.
    const selectedSeatCount = document.getElementById('selected-seat-count');
    const selectedSeatList = document.getElementById('selected-seat-list');
    const totalPrice = document.getElementById('total-price');

    // Find booking form elements.
    const bookingForm = document.getElementById('booking-form');
    const selectedSeatInputs = document.getElementById('selected-seat-inputs');
    const continueButton = document.getElementById('continue-booking-button');

    // Stop if this page does not contain the seat-selection elements.
    if (
        seatButtons.length === 0 ||
        !selectedSeatCount ||
        !selectedSeatList ||
        !totalPrice ||
        !bookingForm ||
        !selectedSeatInputs ||
        !continueButton
    ) {
        return;
    }

    // Store selected seats.
    const selectedSeats = new Map();

    // Update the booking summary and hidden inputs.
    function updateBookingSummary() {

        const seats = Array.from(selectedSeats.values());

        const seatCount = seats.length;

        const total = seats.reduce(function (sum, seat) {
            return sum + seat.price;
        }, 0);

        // Update selected seat count.
        selectedSeatCount.textContent = seatCount;

        // Update selected seat names.
        if (seatCount === 0) {
            selectedSeatList.textContent = 'No seats selected';
        } else {
            selectedSeatList.textContent = seats.map(function (seat) {
                return seat.name + ' (' + seat.type + ')';
            }).join(', ');
        }

        // Update total price.
        totalPrice.textContent = '$' + total.toFixed(2);

        // Remove old hidden inputs.
        selectedSeatInputs.innerHTML = '';

        // Create one hidden input for each selected seat.
        seats.forEach(function (seat) {

            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'selected_seats[]';
            input.value = seat.id;

            selectedSeatInputs.appendChild(input);

        });

        // Enable Continue button only when seats are selected.
        continueButton.disabled = seatCount === 0;
    }

    // Add click events to available seats.
    seatButtons.forEach(function (button) {

        if (button.disabled) {
            return;
        }

        button.addEventListener('click', function () {

            const seatId = button.dataset.seatId;
            const seatName = button.dataset.seatName;
            const seatPrice = parseFloat(button.dataset.seatPrice);
            const seatType = button.dataset.seatType;

            // If already selected, remove it.
            if (selectedSeats.has(seatId)) {

                selectedSeats.delete(seatId);

                button.classList.remove('bg-blue-500', 'hover:bg-blue-400');
                button.classList.add('bg-gray-700', 'hover:bg-gray-600');

            } else {

                // Add seat to selected seats.
                selectedSeats.set(seatId, {
                    id: seatId,
                    name: seatName,
                    price: seatPrice,
                    type: seatType
                });

                button.classList.remove('bg-gray-700', 'hover:bg-gray-600');
                button.classList.add('bg-blue-500', 'hover:bg-blue-400');

            }

            // Refresh booking summary and hidden inputs.
            updateBookingSummary();

        });

    });

    // Prevent submitting the form without selecting seats.
    bookingForm.addEventListener('submit', function (event) {

        if (selectedSeats.size === 0) {
            event.preventDefault();
            alert('Please select at least one seat.');
        }

    });

});
