// Minimal app JS - dismiss flash messages after 5s or on click
(function(){
    document.addEventListener('DOMContentLoaded', function(){
        var flashes = document.querySelectorAll('.flash');
        flashes.forEach(function(f){
            f.addEventListener('click', function(){ f.remove(); });
            setTimeout(function(){ try{ f.remove(); }catch(e){} }, 5000);
        });

        // highlight bottom nav by reading ?p= param
        try {
            var params = new URLSearchParams(window.location.search);
            var p = params.get('p') || 'home';
            var items = document.querySelectorAll('.bottom-nav__item');
            items.forEach(function(it){
                if (it.dataset.p === p) it.classList.add('active');
            });
        } catch (e) {}

        // Hero Slider functionality
        initHeroSlider();

        // Register Form Validation
        initRegisterValidation();

        // Login Role Tabs
        initLoginTabs();
    });

    function initHeroSlider() {
        var slides = document.querySelectorAll('.slide');
        var dots = document.querySelectorAll('.dot');
        var prevBtn = document.querySelector('.slider-arrow.prev');
        var nextBtn = document.querySelector('.slider-arrow.next');

        if (!slides.length) return;

        var currentSlide = 0;
        var slideInterval;

        function showSlide(index) {
            // Remove active class from all slides and dots
            slides.forEach(function(slide) {
                slide.classList.remove('active');
            });
            dots.forEach(function(dot) {
                dot.classList.remove('active');
            });

            // Wrap around if needed
            if (index >= slides.length) {
                currentSlide = 0;
            } else if (index < 0) {
                currentSlide = slides.length - 1;
            } else {
                currentSlide = index;
            }

            // Add active class to current slide and dot
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startAutoSlide() {
            slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
        }

        function stopAutoSlide() {
            clearInterval(slideInterval);
        }

        // Event listeners for navigation arrows
        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                stopAutoSlide();
                nextSlide();
                startAutoSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                stopAutoSlide();
                prevSlide();
                startAutoSlide();
            });
        }

        // Event listeners for dots
        dots.forEach(function(dot, index) {
            dot.addEventListener('click', function() {
                stopAutoSlide();
                showSlide(index);
                startAutoSlide();
            });
        });

        // Pause auto-slide on hover
        var sliderContainer = document.querySelector('.slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoSlide);
            sliderContainer.addEventListener('mouseleave', startAutoSlide);
        }

        // Start auto-sliding
        startAutoSlide();
    }

    function initRegisterValidation() {
        var form = document.getElementById('registerForm');
        if (!form) return;

        var firstNameInput = document.getElementById('first_name');
        var emailInput = document.getElementById('email');
        var passwordInput = document.getElementById('password');
        var confirmPasswordInput = document.getElementById('confirm_password');

        function showError(inputId, message) {
            var input = document.getElementById(inputId);
            var errorSpan = document.getElementById(inputId + '_error');
            if (input && errorSpan) {
                input.classList.add('error');
                errorSpan.textContent = message;
                errorSpan.classList.add('active');
            }
        }

        function clearError(inputId) {
            var input = document.getElementById(inputId);
            var errorSpan = document.getElementById(inputId + '_error');
            if (input && errorSpan) {
                input.classList.remove('error');
                errorSpan.textContent = '';
                errorSpan.classList.remove('active');
            }
        }

        // Real-time validation
        if (firstNameInput) {
            firstNameInput.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    showError('first_name', 'First name is required.');
                } else {
                    clearError('first_name');
                }
            });

            firstNameInput.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    clearError('first_name');
                }
            });
        }

        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value.trim() === '') {
                    showError('email', 'Email is required.');
                } else if (!emailPattern.test(this.value)) {
                    showError('email', 'Please enter a valid email address.');
                } else {
                    clearError('email');
                }
            });

            emailInput.addEventListener('input', function() {
                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailPattern.test(this.value)) {
                    clearError('email');
                }
            });
        }

        if (passwordInput) {
            passwordInput.addEventListener('blur', function() {
                if (this.value.length < 6) {
                    showError('password', 'Password must be at least 6 characters.');
                } else {
                    clearError('password');
                }
            });

            passwordInput.addEventListener('input', function() {
                if (this.value.length >= 6) {
                    clearError('password');
                }
                // Also check confirm password if it has a value
                if (confirmPasswordInput && confirmPasswordInput.value) {
                    if (this.value !== confirmPasswordInput.value) {
                        showError('confirm_password', 'Passwords do not match.');
                    } else {
                        clearError('confirm_password');
                    }
                }
            });
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('blur', function() {
                if (passwordInput && this.value !== passwordInput.value) {
                    showError('confirm_password', 'Passwords do not match.');
                } else {
                    clearError('confirm_password');
                }
            });

            confirmPasswordInput.addEventListener('input', function() {
                if (passwordInput && this.value === passwordInput.value) {
                    clearError('confirm_password');
                }
            });
        }

        // Form submission validation
        form.addEventListener('submit', function(e) {
            var hasErrors = false;

            // Clear all errors first
            var errorSpans = form.querySelectorAll('.form-error');
            errorSpans.forEach(function(span) {
                span.classList.remove('active');
                span.textContent = '';
            });

            var inputs = form.querySelectorAll('.form-input');
            inputs.forEach(function(input) {
                input.classList.remove('error');
            });

            // Validate first name
            if (firstNameInput && firstNameInput.value.trim() === '') {
                showError('first_name', 'First name is required.');
                hasErrors = true;
            }

            // Validate email
            if (emailInput) {
                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailInput.value.trim() === '') {
                    showError('email', 'Email is required.');
                    hasErrors = true;
                } else if (!emailPattern.test(emailInput.value)) {
                    showError('email', 'Please enter a valid email address.');
                    hasErrors = true;
                }
            }

            // Validate password
            if (passwordInput && passwordInput.value.length < 6) {
                showError('password', 'Password must be at least 6 characters.');
                hasErrors = true;
            }

            // Validate confirm password
            if (confirmPasswordInput && passwordInput && confirmPasswordInput.value !== passwordInput.value) {
                showError('confirm_password', 'Passwords do not match.');
                hasErrors = true;
            }

            if (hasErrors) {
                e.preventDefault();
            }
        });
    }

    function initLoginTabs() {
        var tabs = document.querySelectorAll('.role-tab');
        var roleInput = document.getElementById('role');

        if (!tabs.length || !roleInput) return;

        tabs.forEach(function(tab) {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                tabs.forEach(function(t) {
                    t.classList.remove('active');
                });

                // Add active class to clicked tab
                this.classList.add('active');

                // Update hidden role input
                var role = this.getAttribute('data-role');
                roleInput.value = role;
            });
        });
    }

    // Booking Page Functionality
    function initBookingPage() {
        var bookingForm = document.getElementById('bookingForm');
        if (!bookingForm) return;

        var timeSlots = document.querySelectorAll('.time-slot');
        var appointmentTimeInput = document.getElementById('appointment_time');
        var appointmentDateInput = document.getElementById('appointment_date');
        var dtInput = document.getElementById('dt');
        var submitBtn = document.getElementById('submitBtn');

        // Handle time slot selection
        timeSlots.forEach(function(slot) {
            slot.addEventListener('click', function() {
                if (this.disabled) return;

                // Remove selected class from all slots
                timeSlots.forEach(function(s) {
                    s.classList.remove('selected');
                });

                // Add selected class to clicked slot
                this.classList.add('selected');

                // Update hidden input with selected time
                var selectedTime = this.getAttribute('data-time');
                appointmentTimeInput.value = selectedTime;

                // Update combined datetime field
                updateDateTime();

                // Enable submit button
                submitBtn.disabled = false;
            });
        });

        // Update datetime when date changes
        if (appointmentDateInput) {
            appointmentDateInput.addEventListener('change', function() {
                updateDateTime();
            });
        }

        // Function to combine date and time
        function updateDateTime() {
            var date = appointmentDateInput.value;
            var time = appointmentTimeInput.value;

            if (date && time) {
                // Create datetime string in format: YYYY-MM-DDTHH:MM
                var datetime = date + 'T' + time + ':00';
                dtInput.value = datetime;
            }
        }

        // Form validation before submit
        bookingForm.addEventListener('submit', function(e) {
            if (!appointmentTimeInput.value) {
                e.preventDefault();
                alert('Please select a time slot');
                return false;
            }
        });
    }

    // Initialize booking page
    initBookingPage();
})();
