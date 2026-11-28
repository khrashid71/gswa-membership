document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[action*="gswa-executive-accounts"]');
    const fullName = document.getElementById('executive_full_name');
    const position = document.getElementById('executive_position');
    const jurisdiction = document.getElementById('executive_jurisdiction');
    const preview = document.getElementById('executive_username_preview');
    const message = document.getElementById('executive_username_message');
    const password = document.getElementById('executive_initial_password');

    // Stop safely if elements are not on the current page
    if (
        !form ||
        !fullName ||
        !position ||
        !jurisdiction ||
        !preview ||
        !message ||
        !password
    ) {
        return;
    }

    // Helper: Create or retrieve an inline error element under a field
    function getErrorElement(field) {
        const errorId = field.id + '_error';
        let errorEl = document.getElementById(errorId);

        if (!errorEl) {
            errorEl = document.createElement('p');
            errorEl.id = errorId;
            errorEl.style.color = '#d63638'; // WordPress admin error red
            errorEl.style.marginTop = '4px';
            errorEl.style.fontWeight = '500';
            field.parentNode.appendChild(errorEl);
        }

        return errorEl;
    }

    function setFieldError(field, errorMsg) {
        const errorEl = getErrorElement(field);
        errorEl.textContent = errorMsg;
        field.style.borderColor = '#d63638';
    }

    function clearFieldError(field) {
        const errorEl = document.getElementById(field.id + '_error');
        if (errorEl) {
            errorEl.textContent = '';
        }
        field.style.borderColor = '';
    }

    // 1. Full Name Validation
    function validateFullName() {
        const val = fullName.value.trim();
        const nameParts = val.split(/\s+/);

        if (val === '') {
            setFieldError(fullName, 'Full Name is required.');
            return false;
        }
        if (val.length < 3) {
            setFieldError(fullName, 'Full Name must be at least 3 characters.');
            return false;
        }
        if (!/^[A-Za-z.\-\s]+$/.test(val)) {
            setFieldError(fullName, 'Full Name may only contain letters, spaces, dots, or hyphens.');
            return false;
        }
        if (nameParts.length < 2) {
            setFieldError(fullName, 'Please enter both first and last name.');
            return false;
        }

        clearFieldError(fullName);
        return true;
    }

    // 2. Position Validation
    function validatePosition() {
        if (position.value !== 'P' && position.value !== 'M') {
            setFieldError(position, 'Please select a valid Position.');
            return false;
        }

        clearFieldError(position);
        return true;
    }

    // 3. Jurisdiction Validation
    function validateJurisdiction() {
        const validJurisdictions = ['0', '1', '2', '3', '4', '5'];
        if (!validJurisdictions.includes(jurisdiction.value)) {
            setFieldError(jurisdiction, 'Please select a valid Jurisdiction.');
            return false;
        }

        clearFieldError(jurisdiction);
        return true;
    }

    // 4. Initial Password Validation (Min 9 chars, uppercase, lowercase, number, special char)
    function validatePassword() {
        const val = password.value;

        if (val === '') {
            setFieldError(password, 'Initial Password is required.');
            return false;
        }
        if (val.length < 9) {
            setFieldError(password, 'Password must be at least 9 characters long.');
            return false;
        }
        if (/\s/.test(val)) {
            setFieldError(password, 'Password cannot contain spaces.');
            return false;
        }
        if (!/[A-Z]/.test(val) || !/[a-z]/.test(val) || !/[0-9]/.test(val) || !/[^A-Za-z0-9]/.test(val)) {
            setFieldError(
                password,
                'Include at least 1 uppercase letter, 1 lowercase letter, 1 number, and 1 special character.'
            );
            return false;
        }

        clearFieldError(password);
        return true;
    }

    // 5. Live Username Preview Generator
    function generateUsername() {
        // Bug: nameParts is an array, so .replace() fails silently



        const name = fullName.value.trim();
        const nameParts = name.split(/\s+/);

        if (
            nameParts.length < 2 ||
            !/^[A-Za-z.\-\s]+$/.test(name) ||
            !position.value ||
            jurisdiction.value === ''
        ) {
            preview.value = '';
            message.textContent = 'Enter Full Name and select Position and Jurisdiction.';
            return;
        }

        // Remove dots/hyphens from first and last parts so username stays clean
        const cleanFirst = nameParts[0].replace(/[^A-Za-z]/g, '');
        const cleanLast = nameParts[nameParts.length - 1].replace(/[^A-Za-z]/g, '');

        if (!cleanFirst || !cleanLast) {
            preview.value = '';
            message.textContent = 'Enter Full Name and select Position and Jurisdiction.';
            return;
        }

        const firstInitial = cleanFirst.charAt(0).toUpperCase();
        const identifier =
            firstInitial +
            cleanLast.charAt(0).toUpperCase() +
            cleanLast.slice(1).toLowerCase();

        preview.value = position.value + jurisdiction.value + identifier;
        message.textContent = 'Username preview generated successfully.';
    }

    // Real-time event listeners
    fullName.addEventListener('blur', validateFullName);
    fullName.addEventListener('input', function () {
        if (fullName.value.trim() !== '') {
            validateFullName();
        }
        generateUsername();
    });

    position.addEventListener('change', function () {
        validatePosition();
        generateUsername();
    });

    jurisdiction.addEventListener('change', function () {
        validateJurisdiction();
        generateUsername();
    });

    password.addEventListener('blur', validatePassword);
    password.addEventListener('input', validatePassword);

    // Final check before submitting the form
    form.addEventListener('submit', function (event) {
        const isNameValid = validateFullName();
        const isPosValid = validatePosition();
        const isJurValid = validateJurisdiction();
        const isPassValid = validatePassword();

        if (!isNameValid || !isPosValid || !isJurValid || !isPassValid) {
            event.preventDefault();

            const firstInvalid = [fullName, position, jurisdiction, password].find(
                (el) => el.style.borderColor !== ''
            );
            if (firstInvalid) {
                firstInvalid.focus();
            }
        }
    });

    // Run once on load in case browser auto-fills fields
    generateUsername();
});
