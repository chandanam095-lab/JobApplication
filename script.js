
$(document).ready(function () {

    // Set maximum date of birth to today
    const today = new Date().toISOString().split('T')[0];
    $('#dob').attr('max', today);

    // Form submission validation
    $('#applicationForm').on('submit', function (event) {

        event.preventDefault();

        const form = this;
        const message = $('#formMessage');

        message.text('');

        // Check required fields
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Validate phone number
        const phone = $('#phone').val().trim();

        if (!/^[0-9]{10}$/.test(phone)) {
            message.text('Please enter a valid 10-digit phone number.');
            $('#phone').focus();
            return;
        }

        // Validate date of birth
        const dob = new Date($('#dob').val());
        const currentDate = new Date();
        currentDate.setHours(0, 0, 0, 0);

        if (dob >= currentDate) {
            message.text('Please enter a valid date of birth.');
            $('#dob').focus();
            return;
        }

        // Validate resume
        const resumeInput = $('#resume')[0];
        const resume = resumeInput.files[0];

        if (!resume) {
            message.text('Please upload your resume.');
            return;
        }

        const allowedExtensions = ['pdf', 'doc', 'docx'];
        const extension = resume.name.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(extension)) {
            message.text('Only PDF, DOC and DOCX files are allowed.');
            return;
        }

        // Maximum size: 2 MB
        if (resume.size > 2 * 1024 * 1024) {
            message.text('Resume size must be less than 2 MB.');
            return;
        }

        // All validations passed
        message.css('color', 'green');
        message.text('Validation successful! Submitting your application...');

        // Submit the form to PHP
        form.submit();

    });


    // Clear validation message when form is reset
    $('#applicationForm').on('reset', function () {

        $('#formMessage').text('');

    });

});
