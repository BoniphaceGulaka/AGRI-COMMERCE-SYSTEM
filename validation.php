<?php
/**
 * Input Validation Functions
 */

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePassword($password, $minLength = 6) {
    return strlen($password) >= $minLength;
}

function validatePhone($phone) {
    // Basic Indian phone number validation (10 digits)
    return preg_match('/^[6-9]\d{9}$/', $phone);
}

function validateRequired($value) {
    return isset($value) && trim($value) !== '';
}

function validateName($name) {
    return preg_match('/^[a-zA-Z\s]+$/', $name);
}

function validatePincode($pincode) {
    return preg_match('/^\d{6}$/', $pincode);
}

function validatePositiveNumber($number) {
    return is_numeric($number) && $number > 0;
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function sanitizeEmail($email) {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

function validateFileUpload($file, $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'], $maxSize = 2097152) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'Upload error'];
    }
    if (!in_array($file['type'], $allowedTypes)) {
        return ['valid' => false, 'error' => 'Invalid file type'];
    }
    if ($file['size'] > $maxSize) {
        return ['valid' => false, 'error' => 'File too large'];
    }
    return ['valid' => true];
}

// Comprehensive registration validation
function validateRegistration($data) {
    $errors = [];

    if (!validateRequired($data['first_name'] ?? '')) {
        $errors['first_name'] = 'First name is required';
    } elseif (!validateName($data['first_name'])) {
        $errors['first_name'] = 'First name can only contain letters';
    }

    if (!validateRequired($data['last_name'] ?? '')) {
        $errors['last_name'] = 'Last name is required';
    } elseif (!validateName($data['last_name'])) {
        $errors['last_name'] = 'Last name can only contain letters';
    }

    if (!validateRequired($data['email'] ?? '')) {
        $errors['email'] = 'Email is required';
    } elseif (!validateEmail($data['email'])) {
        $errors['email'] = 'Invalid email format';
    }

    if (!validateRequired($data['phone'] ?? '')) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!validatePhone($data['phone'])) {
        $errors['phone'] = 'Invalid phone number (must be 10 digits starting with 6-9)';
    }

    if (!validateRequired($data['password'] ?? '')) {
        $errors['password'] = 'Password is required';
    } elseif (!validatePassword($data['password'])) {
        $errors['password'] = 'Password must be at least 6 characters';
    }

    if (($data['password'] ?? '') !== ($data['confirm_password'] ?? '')) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    if ($data['user_type'] === 'farmer') {
        if (!validateRequired($data['farm_name'] ?? '')) {
            $errors['farm_name'] = 'Farm name is required';
        }
        if (!validateRequired($data['farm_address'] ?? '')) {
            $errors['farm_address'] = 'Farm address is required';
        }
    }

    return $errors;
}
?>