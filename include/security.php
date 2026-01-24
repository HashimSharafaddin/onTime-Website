<?php
/**
 * Security and Input Validation Functions
 * Provides sanitization and validation utilities
 */

/**
 * Sanitize string input
 * @param string $data Input string
 * @return string Sanitized string
 */
function sanitizeString($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Sanitize integer input
 * @param mixed $data Input value
 * @return int|false Sanitized integer or false if invalid
 */
function sanitizeInt($data) {
    return filter_var($data, FILTER_SANITIZE_NUMBER_INT);
}

/**
 * Validate and sanitize email
 * @param string $email Email address
 * @return string|false Validated email or false if invalid
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate integer
 * @param mixed $value Value to validate
 * @param int $min Minimum value (optional)
 * @param int $max Maximum value (optional)
 * @return bool True if valid
 */
function validateInt($value, $min = null, $max = null) {
    $options = array('options' => array());
    if ($min !== null) $options['options']['min_range'] = $min;
    if ($max !== null) $options['options']['max_range'] = $max;
    return filter_var($value, FILTER_VALIDATE_INT, $options) !== false;
}

/**
 * Sanitize array of strings
 * @param array $data Array of strings
 * @return array Sanitized array
 */
function sanitizeArray($data) {
    if (!is_array($data)) {
        return array();
    }
    return array_map('sanitizeString', $data);
}

/**
 * Validate required fields
 * @param array $data Data array
 * @param array $required Required field names
 * @return array Array of missing fields
 */
function validateRequired($data, $required) {
    $missing = array();
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            $missing[] = $field;
        }
    }
    return $missing;
}

/**
 * Sanitize SQL input for LIKE queries
 * @param string $data Input string
 * @return string Sanitized string
 */
function sanitizeLike($data) {
    $data = trim($data);
    $data = str_replace(array('%', '_'), array('\%', '\_'), $data);
    return $data;
}

/**
 * Validate date format
 * @param string $date Date string
 * @param string $format Date format (default: Y-m-d)
 * @return bool True if valid
 */
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Sanitize file name
 * @param string $filename File name
 * @return string Sanitized file name
 */
function sanitizeFileName($filename) {
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
    return $filename;
}

/**
 * Validate file upload
 * @param array $file $_FILES array element
 * @param array $allowedTypes Allowed MIME types
 * @param int $maxSize Maximum file size in bytes
 * @return array Result array with 'valid' and 'error' keys
 */
function validateFileUpload($file, $allowedTypes = array('image/jpeg', 'image/png', 'image/gif'), $maxSize = 5242880) {
    $result = array('valid' => false, 'error' => '');
    
    if (!isset($file['error']) || is_array($file['error'])) {
        $result['error'] = 'Invalid file upload parameters.';
        return $result;
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'File upload error occurred.';
        return $result;
    }
    
    if ($file['size'] > $maxSize) {
        $result['error'] = 'File size exceeds maximum allowed size.';
        return $result;
    }
    
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    
    if (!in_array($mimeType, $allowedTypes)) {
        $result['error'] = 'Invalid file type.';
        return $result;
    }
    
    $result['valid'] = true;
    return $result;
}

