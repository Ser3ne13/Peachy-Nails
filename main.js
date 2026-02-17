// js/main.js

document.addEventListener('DOMContentLoaded', function() {
    // Booking Form Submission
    const bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Booking...';
            submitBtn.disabled = true;
            
            // Get form values
            const name = document.getElementById('full-name').value;
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            const serviceSelect = document.getElementById('service');
            const service = serviceSelect.value;
            const serviceText = serviceSelect.options[serviceSelect.selectedIndex].text;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const notes = document.getElementById('notes').value;
            
            // Validate date (not in past)
            const selectedDate = new Date(date);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                alert('Please select a future date');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
                return;
            }
            
            // Send to server via AJAX
            fetch('includes/submit_booking.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    name: name,
                    phone: phone,
                    email: email,
                    service: service,
                    service_text: serviceText,
                    date: date,
                    time: time,
                    notes: notes
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hide form, show success message
                    document.getElementById('booking-form').style.display = 'none';
                    const successMsg = document.getElementById('success-message');
                    successMsg.style.display = 'block';
                    
                    // Add appointment ID to success message if available
                    if (data.appointment_id) {
                        const p = document.createElement('p');
                        p.innerHTML = `<small>Reference #: APP-${data.appointment_id}</small>`;
                        successMsg.appendChild(p);
                    }
                    
                    bookingForm.reset();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please check your connection and try again.');
            })
            .finally(() => {
                // Restore button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }
    
    // Set minimum date for booking to today
    const dateInput = document.getElementById('date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
        
        // Optional: Set max date to 30 days from now
        const nextMonth = new Date();
        nextMonth.setDate(nextMonth.getDate() + 30);
        const maxDate = nextMonth.toISOString().split('T')[0];
        dateInput.setAttribute('max', maxDate);
    }
    
    // Hamburger menu functionality
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
        
        // Close menu when a nav link is clicked
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
            });
        });
    }
});