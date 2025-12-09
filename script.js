$(document).ready(function() {
    // Form validation and submission
    $('#registrationForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validate form
        if (!validateForm()) {
            return;
        }
        
        // Show loading overlay
        $('#loadingOverlay').fadeIn(300);
        
        // Submit form via AJAX
        $.ajax({
            url: 'process.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $('#loadingOverlay').fadeOut(300);
                
                if (response.success) {
                    // Show success message
                    $('#formMessage').removeClass('error').addClass('success').html(
                        '<i class="fas fa-check-circle"></i> ' + response.message
                    ).fadeIn(300);
                    
                    // Optionally clear form after successful submission
                    setTimeout(() => {
                        $('#registrationForm')[0].reset();
                        $('#formMessage').fadeOut(300);
                        // Redirect to confirmation page if needed
                        // window.location.href = 'confirmation.html';
                    }, 3000);
                } else {
                    // Show error message
                    $('#formMessage').removeClass('success').addClass('error').html(
                        '<i class="fas fa-exclamation-circle"></i> ' + response.message
                    ).fadeIn(300);
                }
            },
            error: function() {
                $('#loadingOverlay').fadeOut(300);
                $('#formMessage').removeClass('success').addClass('error').html(
                    '<i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.'
                ).fadeIn(300);
            }
        });
    });
    
    // Reset button functionality
    $('#resetBtn').on('click', function() {
        if (confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
            $('#registrationForm')[0].reset();
            $('#formMessage').fadeOut(300);
        }
    });
    
    // Form validation function
    function validateForm() {
        let isValid = true;
        
        // Clear previous error styles
        $('input, select, textarea').removeClass('error-border');
        $('#formMessage').hide();
        
        // Check required fields
        $('#registrationForm [required]').each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('error-border');
                isValid = false;
            }
        });
        
        // Validate email format
        const email = $('#email').val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailRegex.test(email)) {
            $('#email').addClass('error-border');
            $('#formMessage').addClass('error').html(
                '<i class="fas fa-exclamation-circle"></i> Please enter a valid email address.'
            ).fadeIn(300);
            isValid = false;
        }
        
        // Validate date of birth (must be in the past)
        const dob = new Date($('#dob').val());
        const today = new Date();
        if ($('#dob').val() && dob >= today) {
            $('#dob').addClass('error-border');
            $('#formMessage').addClass('error').html(
                '<i class="fas fa-exclamation-circle"></i> Date of birth must be in the past.'
            ).fadeIn(300);
            isValid = false;
        }
        
        if (!isValid) {
            $('#formMessage').addClass('error').html(
                '<i class="fas fa-exclamation-circle"></i> Please fill in all required fields correctly.'
            ).fadeIn(300);
        }
        
        return isValid;
    }
    
    // Add CSS for error border
    $('<style>').text('.error-border { border-color: #dc3545 !important; }').appendTo('head');
    
    // Add real-time validation
    $('input, select, textarea').on('blur', function() {
        if ($(this).prop('required') && !$(this).val().trim()) {
            $(this).addClass('error-border');
        } else {
            $(this).removeClass('error-border');
        }
    });
    
    // Terms and conditions modal (simplified)
    $('.terms-link').on('click', function(e) {
        e.preventDefault();
        alert('Terms and Conditions:\n\n1. Your personal information will be kept confidential.\n2. We will not share your data with third parties.\n3. You can request to delete your data at any time.\n4. By submitting this form, you agree to receive communications from us.');
    });
    
    // Form input animations
    $('input, select, textarea').on('focus', function() {
        $(this).parent().animate({ paddingLeft: '10px' }, 200);
    }).on('blur', function() {
        $(this).parent().animate({ paddingLeft: '0px' }, 200);
    });
});