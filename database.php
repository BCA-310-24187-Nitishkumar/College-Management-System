<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student-management-system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function db_query($sql) {
    global $conn;
    return $conn->query($sql);
}

function db_prepare($sql) {
    global $conn;
    return $conn->prepare($sql);
}

function db_get_count($table) {
    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    if ($safeTable === '') {
        return 0;
    }
    $sql = "SELECT COUNT(*) AS count FROM `{$safeTable}`";
    $result = db_query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        return (int) $row['count'];
    }
    return 0;
}

function db_escape($value) {
    global $conn;
    return $conn->real_escape_string($value);
}

function sanitize_text($value) {
    return trim(strip_tags((string) $value));
}

function is_required($value) {
    return sanitize_text($value) !== '';
}

function is_valid_email($value) {
    return filter_var(sanitize_text($value), FILTER_VALIDATE_EMAIL) !== false;
}

function is_valid_phone($value) {
    return preg_match('/^[0-9+\-\s]{7,20}$/', sanitize_text($value)) === 1;
}

function is_valid_name($value) {
    return preg_match('/^[A-Za-z][A-Za-z\s\-\']{1,49}$/', sanitize_text($value)) === 1;
}

function is_valid_id($value) {
    return preg_match('/^[A-Za-z0-9\-_]{2,30}$/', sanitize_text($value)) === 1;
}

function is_valid_date($value) {
    $date = DateTime::createFromFormat('Y-m-d', sanitize_text($value));
    return $date !== false && $date->format('Y-m-d') === sanitize_text($value);
}

function is_future_date($value) {
    $inputDate = new DateTime(sanitize_text($value));
    $today = new DateTime('today');

    return $inputDate > $today;
}

function is_valid_time($value) {
    return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', sanitize_text($value)) === 1;
}

function is_valid_marks($value, $min = 0, $max = 100) {
    $number = filter_var(sanitize_text($value), FILTER_VALIDATE_INT);

    return $number !== false && $number >= $min && $number <= $max;
}

function is_valid_number($value, $min = 0, $max = null) {
    $number = filter_var(sanitize_text($value), FILTER_VALIDATE_INT);
    if ($number === false) {
        return false;
    }

    if ($number < $min) {
        return false;
    }

    if ($max !== null && $number > $max) {
        return false;
    }

    return true;
}

function validation_error($message) {
    return '<div class="alert alert-danger">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</div>';
}

function db_safe_table_name($table) {
    return preg_replace('/[^a-zA-Z0-9_]/', '', $table);
}

function db_error() {
    global $conn;
    return $conn->error;
}

function db_last_id() {
    global $conn;
    return $conn->insert_id;
}

function db_close() {
    global $conn;
    $conn->close();
}
?>