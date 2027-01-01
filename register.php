
<?php

// Connect Database
require_once __DIR__ . '/../db.php';

// Check Form Submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit();
}

// Get Form Data
$fullname = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Full Name Validation
if (empty($fullname)) {
    die("Full name is required.");
}

if (!preg_match("/^[A-Za-z ]+$/", $fullname)) {
    die("Full name must contain letters only.");
}

// Email Validation
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

// Phone Validation
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    die("Phone number must contain exactly 10 digits.");
}

// Password Validation
if (strlen($password) < 8) {
    die("Password must be at least 8 characters.");
}

if (!preg_match("/^(?=.*[A-Za-z])(?=.*[0-9]).+$/", $password)) {
    die("Password must contain letters and numbers.");
}

// Confirm Password
if ($password !== $confirm_password) {
    die("Passwords do not match.");
}

// Check Duplicate Email
$check = "SELECT email FROM users WHERE email = ?";

$stmt = mysqli_prepare($conn, $check);

if (!$stmt) {
    die("Database error.");
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    die("Email already registered.");
}

mysqli_stmt_close($stmt);

// Hash Password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert User
$sql = "INSERT INTO users (full_name, email, phone, password)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error.");
}

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $fullname,
    $email,
    $phone,
    $hashed_password
);

// Execute Registration
if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Redirect to Login Page
    header("Location: login.html?registered=success");
    exit();

} else {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    die("Registration failed. Please try again.");
}

?>
