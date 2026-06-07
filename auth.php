<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header("Location: ../admin/login.php");
        exit();
    }
}
function isStudentLoggedIn() {
    return isset($_SESSION['student_id']);
}
function requireStudent() {
    if (!isStudentLoggedIn()) {
        header("Location: ../student/login.php");
        exit();
    }
}
?>
