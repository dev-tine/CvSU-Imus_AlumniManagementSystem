function scroll_to_class(element_class, removed_height) {
    var scroll_to = $(element_class).offset().top - removed_height;
    if ($(window).scrollTop() != scroll_to) {
        $('html, body').stop().animate({ scrollTop: scroll_to }, 0);
    }
}

function bar_progress(progress_line_object, direction) {
    var number_of_steps = progress_line_object.data('number-of-steps');
    var now_value = progress_line_object.data('now-value');
    var new_value = 0;
    if (direction == 'right') {
        new_value = now_value + (100 / number_of_steps);
    }
    else if (direction == 'left') {
        new_value = now_value - (100 / number_of_steps);
    }
    progress_line_object.attr('style', 'width: ' + new_value + '%;').data('now-value', new_value);
}

jQuery(document).ready(function () {

    /*
        Fullscreen background
    */
    $.backstretch("assets/img/backgrounds/1.jpg");

    $('#top-navbar-1').on('shown.bs.collapse', function () {
        $.backstretch("resize");
    });
    $('#top-navbar-1').on('hidden.bs.collapse', function () {
        $.backstretch("resize");
    });

    /*
        Form
    */
    $('.f1 fieldset:first').fadeIn('slow');

    $('.f1 input[type="text"], .f1 input[type="password"], .f1 textarea').on('focus', function () {
        $(this).removeClass('input-error');
        $(this).parent().find('.error-message').remove(); // Remove error messages on focus
    });

    // next step
    $('.f1 .btn-next').on('click', function () {
        var parent_fieldset = $(this).parents('fieldset');
        var next_step = true;
        // navigation steps / progress steps
        var current_active_step = $(this).parents('.f1').find('.f1-step.active');
        var progress_line = $(this).parents('.f1').find('.f1-progress-line');

        // fields validation
        parent_fieldset.find('input[type="text"][required]').each(function () {
            if ($(this).val() == "") {
                $(this).addClass('input-error');
                var error_message = $(this).attr('placeholder') + " is required";
                if ($(this).attr('type') == 'password' && $(this).attr('name') == 'f1-password') {
                    error_message = "Password should be at least 8 characters long";
                }
                $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
                next_step = false;
            } else {
                $(this).removeClass('input-error');
                $(this).parent().find('.error-message').remove(); // Remove existing error messages
            }
        });

         // fields validation
         parent_fieldset.find('input[type="tel"][required]').each(function () {
            if ($(this).val() == "") {
                $(this).addClass('input-error');
                var error_message = $(this).attr('placeholder') + " is required";
                $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
                next_step = false;
            } else {
                $(this).removeClass('input-error');
                $(this).parent().find('.error-message').remove(); // Remove existing error messages
            }
        });

                // fields validation
                parent_fieldset.find('input[type="number"][required]').each(function () {
                    if ($(this).val() == "") {
                        $(this).addClass('input-error');
                        var error_message = $(this).attr('placeholder') + " is required";
                        $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
                        next_step = false;
                    } else {
                        $(this).removeClass('input-error');
                        $(this).parent().find('.error-message').remove(); // Remove existing error messages
                    }
                });

        // fields validation
parent_fieldset.find('input[type="email"][required]').each(function () {
    var email_val = $(this).val().trim();
    if (email_val == "") {
        $(this).addClass('input-error');
        var error_message = "Email is required";
        $(this).parent().find('.error-message').remove(); // Remove existing error messages
        $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
        next_step = false;
    } else if (!isValidEmail(email_val)) {
        $(this).addClass('input-error');
        var error_message = "Please enter a valid email address";
        $(this).parent().find('.error-message').remove(); // Remove existing error messages
        $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
        next_step = false;
    } else {
        $(this).removeClass('input-error');
        $(this).parent().find('.error-message').remove(); // Remove existing error messages
    }
});

// Function to check if the email format is valid
function isValidEmail(email) {
    // Regex pattern to validate email format
    var email_pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return email_pattern.test(email);
}



        
        // fields validation
        parent_fieldset.find('select[required]').each(function () {
            if ($(this).val() == "") {
                $(this).addClass('input-error');
                var error_message = $(this).attr('placeholder') + " is required";
                if ($(this).is('select') && $(this).attr('name') == 'f1-gender') {
                    error_message = "Please select your gender";
                }
                if ($(this).is('select') && $(this).attr('name') == 'f1-program') {
                    error_message = "Please select a program";
                }
                if ($(this).is('select') && $(this).attr('name') == 'f1-marital') {
                    error_message = "Please select a status";
                }
                $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
                next_step = false;
            } else {
                $(this).removeClass('input-error');
                $(this).parent().find('.error-message').remove(); // Remove existing error messages
            }
        });        

        // fields validation
        parent_fieldset.find('input[type="date"][required]').each(function () {
            if ($(this).val() == "") {
                $(this).addClass('input-error');
                var error_message = "Please enter a valid date";
                $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
                next_step = false;
            } else {
                $(this).removeClass('input-error');
                $(this).parent().find('.error-message').remove(); // Remove existing error messages
            }
        });

        parent_fieldset.find('input[name="f1-password"]').each(function () {
            var password = $(this).val();
            var confirmPassword = parent_fieldset.find('input[name="f1-confirm-password"]').val();
            var criteria = {
                length: /.{8,}/,
                uppercase: /[A-Z]/,
                lowercase: /[a-z]/,
                special: /[!@#$%^&*(),.?":{}|<>]/,
                number: /\d/
            };
        
            // Clear existing error messages
            $(this).removeClass('input-error');
            $(this).parent().find('.inline-error-message').remove();
            parent_fieldset.find('input[name="f1-confirm-password"]').removeClass('input-error');
            parent_fieldset.find('input[name="f1-confirm-password"]').parent().find('.inline-error-message').remove();
        
            var errorMessages = [];
        
            // Check password length
            if (!criteria.length.test(password)) {
                $(this).addClass('input-error');
                errorMessages.push('• At least 8 characters');
                next_step = false;
            }
        
            // Check if password contains an uppercase letter
            if (!criteria.uppercase.test(password)) {
                $(this).addClass('input-error');
                errorMessages.push('• One uppercase letter');
                next_step = false;
            }
        
            // Check if password contains a lowercase letter
            if (!criteria.lowercase.test(password)) {
                $(this).addClass('input-error');
                errorMessages.push('• One lowercase letter');
                next_step = false;
            }
        
            // Check if password contains a special character
            if (!criteria.special.test(password)) {
                $(this).addClass('input-error');
                errorMessages.push('• One special character');
                next_step = false;
            }
        
            // Check if password contains a number
            if (!criteria.number.test(password)) {
                $(this).addClass('input-error');
                errorMessages.push('• One number');
                next_step = false;
            }
        
            // Display collected error messages with <br> for line breaks
            if (errorMessages.length > 0) {
                var errorHtml = 'Password should have at least:<br>';
                for (var i = 0; i < errorMessages.length; i++) {
                    errorHtml += errorMessages[i];
                    if (i < errorMessages.length - 1) {
                        errorHtml += '<br>';
                    }
                }
                $(this).parent().append('<span class="inline-error-message" style="line-height: 1.5">' + errorHtml + '</span>');
            }
        
            // Check if password matches confirm password
            if (password !== confirmPassword) {
                parent_fieldset.find('input[name="f1-confirm-password"]').addClass('input-error');
                parent_fieldset.find('input[name="f1-confirm-password"]').parent().append('<span class="inline-error-message">Password does not match</span>');
                next_step = false;
            }
        });
        
        
        // if all validations pass
        if (next_step) {
            parent_fieldset.fadeOut(400, function () {
                // change icons
                current_active_step.removeClass('active').addClass('activated').next().addClass('active');
                // progress bar
                bar_progress(progress_line, 'right');
                // show next step
                $(this).next().fadeIn();
                // scroll window to beginning of the form
                scroll_to_class($('.f1'), 20);
            });
        }

    });

    // previous step
    $('.f1 .btn-previous').on('click', function () {
        // navigation steps / progress steps
        var current_active_step = $(this).parents('.f1').find('.f1-step.active');
        var progress_line = $(this).parents('.f1').find('.f1-progress-line');

        $(this).parents('fieldset').fadeOut(400, function () {
            // change icons
            current_active_step.removeClass('active').prev().removeClass('activated').addClass('active');
            // progress bar
            bar_progress(progress_line, 'left');
            // show previous step
            $(this).prev().fadeIn();
            // scroll window to beginning of the form
            scroll_to_class($('.f1'), 20);
        });
    });

    // submit
    $('.f1').on('submit', function (e) {
        var form_valid = true;

        // fields validation
        $(this).find('input[required]').each(function () {
            if ($(this).val() == "") {
                e.preventDefault();
                $(this).addClass('input-error');
                var error_message = $(this).attr('placeholder') + " is required";
                if ($(this).attr('type') == 'password' && $(this).attr('name') == 'f1-password') {
                    error_message = "Password should be at least 8 characters long";
                }
                $(this).parent().append('<span class="error-message">' + error_message + '</span>'); // Append error message to parent container
                form_valid = false;
            } else {
                $(this).removeClass('input-error');
                $(this).parent().find('.error-message').remove(); // Remove existing error messages
            }
        });

        // check password length
        $(this).find('input[name="f1-password"]').each(function () {
            if ($(this).val().length < 8) {
                e.preventDefault();
                $(this).addClass('input-error');
                $(this).parent().append('<span class="error-message">Password should be at least 8 characters long</span>'); // Append error message to parent container
                form_valid = false;
            } else {
                $(this).removeClass('input-error');
                $(this).parent().find('.error-message').remove(); // Remove existing error messages
            }
        });

        if (!form_valid) {
            e.preventDefault();
        }

    });

});
