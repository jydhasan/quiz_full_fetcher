<?php
require_once 'config.php';

// Get the action parameter
$action = $_GET['action'] ?? '';

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

try {
    switch($action) {
        case 'get_classes':
            getClasses();
            break;
        case 'get_subjects':
            getSubjects();
            break;
        case 'get_chapters':
            getChapters();
            break;
        case 'get_questions':
            getQuestions();
            break;
        case 'add_question':
            addQuestion();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

function getClasses() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM classes ORDER BY class_name");
    $classes = [];
    
    while($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }
    
    echo json_encode($classes);
    $conn->close();
}

function getSubjects() {
    $class_id = intval($_GET['class_id'] ?? 0);
    
    if ($class_id <= 0) {
        echo json_encode([]);
        return;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM subjects WHERE class_id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $subjects = [];
    while($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
    
    echo json_encode($subjects);
    $conn->close();
}

function getChapters() {
    $subject_id = intval($_GET['subject_id'] ?? 0);
    
    if ($subject_id <= 0) {
        echo json_encode([]);
        return;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM chapters WHERE subject_id = ?");
    $stmt->bind_param("i", $subject_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $chapters = [];
    while($row = $result->fetch_assoc()) {
        $chapters[] = $row;
    }
    
    echo json_encode($chapters);
    $conn->close();
}

function getQuestions() {
    $chapter_id = intval($_GET['chapter_id'] ?? 0);
    
    if ($chapter_id <= 0) {
        echo json_encode([]);
        return;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM questions WHERE chapter_id = ?");
    $stmt->bind_param("i", $chapter_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $questions = [];
    while($row = $result->fetch_assoc()) {
        // Convert correct_answer to zero-based index for JavaScript
        $row['correct_answer'] = intval($row['correct_answer']) - 1;
        $questions[] = $row;
    }
    
    echo json_encode($questions);
    $conn->close();
}

function addQuestion() {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
        return;
    }
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO questions (question_text, option1, option2, option3, option4, correct_answer, explanation, chapter_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssisi", 
        $input['question_text'],
        $input['option1'],
        $input['option2'],
        $input['option3'],
        $input['option4'],
        $input['correct_answer'],
        $input['explanation'],
        $input['chapter_id']
    );
    
    if($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Question added successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error adding question: ' . $stmt->error]);
    }
    
    $conn->close();
}
?>