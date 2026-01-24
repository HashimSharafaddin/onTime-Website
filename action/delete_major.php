<?php
/**
 * Delete Major
 * Handles deletion of major records with proper validation
 */

session_start();
require_once '../include/connection.php';
require_once '../include/security.php';
require_once '../include/db_helper.php';
require_once '../include/sessions.php';

// Check if major_id is provided
if (!isset($_GET['major_id']) || empty($_GET['major_id'])) {
    $_SESSION['error_msg'] = 'Major ID is required';
    header("Location: ../majorslist.php");
    exit;
}

$majorId = sanitizeInt($_GET['major_id']);

// Validate major ID
if (!$majorId || $majorId <= 0) {
    $_SESSION['error_msg'] = 'Invalid Major ID';
    header("Location: ../majorslist.php");
    exit;
}

// Check if major exists
$checkQuery = "SELECT id, m_name FROM tbl_major WHERE id = ?";
$major = dbFetchOne($conn, $checkQuery, array($majorId));

if (!$major) {
    $_SESSION['error_msg'] = 'Major not found';
    header("Location: ../majorslist.php");
    exit;
}

// Check if major has associated subjects
$subjectsQuery = "SELECT COUNT(*) as count FROM tbl_subject WHERE major_id = ?";
$subjectsResult = dbFetchOne($conn, $subjectsQuery, array($majorId));
$subjectsCount = $subjectsResult ? (int)$subjectsResult['count'] : 0;

if ($subjectsCount > 0) {
    $_SESSION['error_msg'] = 'Cannot delete major. It has ' . $subjectsCount . ' associated subject(s). Please delete or reassign subjects first.';
    header("Location: ../majorslist.php");
    exit;
}

// Check if major has associated students
$studentsQuery = "SELECT COUNT(*) as count FROM tbl_student WHERE major_id = ?";
$studentsResult = dbFetchOne($conn, $studentsQuery, array($majorId));
$studentsCount = $studentsResult ? (int)$studentsResult['count'] : 0;

if ($studentsCount > 0) {
    $_SESSION['error_msg'] = 'Cannot delete major. It has ' . $studentsCount . ' associated student(s). Please reassign students first.';
    header("Location: ../majorslist.php");
    exit;
}

// Delete the major
$deleteQuery = "DELETE FROM tbl_major WHERE id = ?";
$result = dbExecute($conn, $deleteQuery, array($majorId));

if ($result) {
    $_SESSION['success_msg'] = 'Major "' . htmlspecialchars($major['m_name']) . '" deleted successfully';
} else {
    $_SESSION['error_msg'] = 'Error deleting major. Please try again.';
}

header("Location: ../majorslist.php");
exit;

