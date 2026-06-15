// Form Validation Script
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous error messages
            clearErrors();
            
            // Validate all fields
            let isValid = true;
            
            // Validate Full Name
            if (!validateFullName()) {
                isValid = false;
            }
            
            // Validate Email
            if (!validateEmail()) {
                isValid = false;
            }
            
            // Validate Phone Number
            if (!validatePhoneNumber()) {
                isValid = false;
            }
            
            // Validate Country
            if (!validateCountry()) {
                isValid = false;
            }
            
            // Validate Gender
            if (!validateGender()) {
                isValid = false;
            }
            
            // Validate Date of Birth
            if (!validateDateOfBirth()) {
                isValid = false;
            }
            
            // Validate Profile Image
            if (!validateProfileImage()) {
                isValid = false;
            }
            
            // If all validations pass, submit the form
            if (isValid) {
                form.submit();
            }
        });
    }
});

// Clear all error messages
function clearErrors() {
    const errorElements = document.querySelectorAll('.error');
    errorElements.forEach(function(element) {
        element.textContent = '';
    });
}

// Validate Full Name
function validateFullName() {
    const fullName = document.getElementById('full_name').value.trim();
    const errorElement = document.getElementById('full_name_error');
    
    if (fullName === '') {
        errorElement.textContent = 'Please enter your full name';
        return false;
    }
    
    if (fullName.length < 2) {
        errorElement.textContent = 'Full name must be at least 2 characters';
        return false;
    }
    
    return true;
}

// Validate Email
function validateEmail() {
    const email = document.getElementById('email').value.trim();
    const errorElement = document.getElementById('email_error');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email === '') {
        errorElement.textContent = 'Please enter your email address';
        return false;
    }
    
    if (!emailRegex.test(email)) {
        errorElement.textContent = 'Please enter a valid email address';
        return false;
    }
    
    return true;
}

// Validate Phone Number
function validatePhoneNumber() {
    const phoneNumber = document.getElementById('phone_number').value.trim();
    const errorElement = document.getElementById('phone_number_error');
    const phoneRegex = /^\d{10}$/;
    
    if (phoneNumber === '') {
        errorElement.textContent = 'Please enter your phone number';
        return false;
    }
    
    if (!phoneRegex.test(phoneNumber)) {
        errorElement.textContent = 'Phone number must contain 10 digits';
        return false;
    }
    
    return true;
}

// Validate Country
function validateCountry() {
    const country = document.getElementById('country').value;
    const errorElement = document.getElementById('country_error');
    
    if (country === '') {
        errorElement.textContent = 'Please select a country';
        return false;
    }
    
    return true;
}

// Validate Gender
function validateGender() {
    const genderOptions = document.querySelectorAll('input[name="gender"]');
    const errorElement = document.getElementById('gender_error');
    let isSelected = false;
    
    genderOptions.forEach(function(option) {
        if (option.checked) {
            isSelected = true;
        }
    });
    
    if (!isSelected) {
        errorElement.textContent = 'Please select your gender';
        return false;
    }
    
    return true;
}

// Validate Date of Birth
function validateDateOfBirth() {
    const dateOfBirth = document.getElementById('date_of_birth').value;
    const errorElement = document.getElementById('date_of_birth_error');
    
    if (dateOfBirth === '') {
        errorElement.textContent = 'Please select your date of birth';
        return false;
    }
    
    // Check if date is not in the future
    const selectedDate = new Date(dateOfBirth);
    const today = new Date();
    
    if (selectedDate > today) {
        errorElement.textContent = 'Date of birth cannot be in the future';
        return false;
    }
    
    return true;
}

// Validate Profile Image
function validateProfileImage() {
    const profileImage = document.getElementById('profile_image');
    const errorElement = document.getElementById('profile_image_error');
    
    if (profileImage.files.length > 0) {
        const file = profileImage.files[0];
        
        // Check file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            errorElement.textContent = 'Please upload a valid image file (JPEG, PNG, or GIF)';
            return false;
        }
        
        // Check file size (max 5MB)
        const maxSize = 5 * 1024 * 1024; // 5MB in bytes
        if (file.size > maxSize) {
            errorElement.textContent = 'Image size must be less than 5MB';
            return false;
        }
    }
    
    return true;
}

// Real-time validation for better user experience
document.addEventListener('DOMContentLoaded', function() {
    const fullNameInput = document.getElementById('full_name');
    const emailInput = document.getElementById('email');
    const phoneNumberInput = document.getElementById('phone_number');
    const countrySelect = document.getElementById('country');
    const dateOfBirthInput = document.getElementById('date_of_birth');
    
    if (fullNameInput) {
        fullNameInput.addEventListener('blur', validateFullName);
    }
    
    if (emailInput) {
        emailInput.addEventListener('blur', validateEmail);
    }
    
    if (phoneNumberInput) {
        phoneNumberInput.addEventListener('blur', validatePhoneNumber);
    }
    
    if (countrySelect) {
        countrySelect.addEventListener('change', validateCountry);
    }
    
    if (dateOfBirthInput) {
        dateOfBirthInput.addEventListener('blur', validateDateOfBirth);
    }
});
