<?php
include 'db_connect.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$lesson_id = isset($_POST['lesson_id']) ? intval($_POST['lesson_id']) : 0;
$module_id = isset($_POST['module_id']) ? intval($_POST['module_id']) : 0;
$type = isset($_POST['type']) ? $_POST['type'] : '';

try {
    if ($type === 'lesson' && $lesson_id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM lesson_progress WHERE user_id = ? AND lesson_id = ?");
        $stmt->execute([$user_id, $lesson_id]);
        
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare("UPDATE lesson_progress SET completed = 1, completed_date = datetime('now') WHERE user_id = ? AND lesson_id = ?");
            $stmt->execute([$user_id, $lesson_id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO lesson_progress (user_id, lesson_id, completed, completed_date) VALUES (?, ?, 1, datetime('now'))");
            $stmt->execute([$user_id, $lesson_id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Lesson progress saved']);
        
    } elseif ($type === 'module' && $module_id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM module_progress WHERE user_id = ? AND module_id = ?");
        $stmt->execute([$user_id, $module_id]);
        
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare("UPDATE module_progress SET completed = 1, completed_date = datetime('now') WHERE user_id = ? AND module_id = ?");
            $stmt->execute([$user_id, $module_id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO module_progress (user_id, module_id, completed, completed_date) VALUES (?, ?, 1, datetime('now'))");
            $stmt->execute([$user_id, $module_id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Module progress saved']);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
