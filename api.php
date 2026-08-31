<?php
// Student Management System - API
// Handles: create, read (all), read (single), update, delete
// Communicates with the frontend via JSON

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'config.php';
$conn = getConnection();

// Read the action from query string (?action=...) — works for all methods
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Read JSON body for POST/PUT requests
$input = json_decode(file_get_contents('php://input'), true);

switch ($action) {
    case 'create':
        createStudent($conn, $input);
        break;
    case 'read':
        readStudents($conn);
        break;
    case 'update':
        updateStudent($conn, $input);
        break;
    case 'delete':
        deleteStudent($conn, $input);
        break;
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid or missing action.']);
}

$conn->close();

// ---------------------------------------------------------------------
// CREATE
// ---------------------------------------------------------------------
function createStudent($conn, $data) {
    $name  = trim($data['name'] ?? '');
    $age   = intval($data['age'] ?? 0);
    $marks = floatval($data['marks'] ?? 0);

    $error = validateStudent($name, $age, $marks);
    if ($error) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => $error]);
        return;
    }

    $stmt = $conn->prepare("INSERT INTO students (name, age, marks) VALUES (?, ?, ?)");
    $stmt->bind_param("sid", $name, $age, $marks);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Student added successfully.',
            'id' => $stmt->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to add student: ' . $stmt->error]);
    }
    $stmt->close();
}

// ---------------------------------------------------------------------
// READ (all students, with rank calculated dynamically by marks)
// ---------------------------------------------------------------------
function readStudents($conn) {
    $result = $conn->query("SELECT id, name, age, marks, created_at, updated_at FROM students ORDER BY marks DESC, name ASC");

    if (!$result) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to fetch students: ' . $conn->error]);
        return;
    }

    $students = [];
    $rank = 0;
    $lastMarks = null;
    $position = 0;

    while ($row = $result->fetch_assoc()) {
        $position++;
        // Standard competition ranking: students with equal marks share the same rank
        if ($row['marks'] !== $lastMarks) {
            $rank = $position;
            $lastMarks = $row['marks'];
        }
        $row['rank'] = $rank;
        $row['marks'] = floatval($row['marks']);
        $row['age'] = intval($row['age']);
        $students[] = $row;
    }

    echo json_encode(['success' => true, 'data' => $students]);
}

// ---------------------------------------------------------------------
// UPDATE
// ---------------------------------------------------------------------
function updateStudent($conn, $data) {
    $id    = intval($data['id'] ?? 0);
    $name  = trim($data['name'] ?? '');
    $age   = intval($data['age'] ?? 0);
    $marks = floatval($data['marks'] ?? 0);

    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid student ID.']);
        return;
    }

    $error = validateStudent($name, $age, $marks);
    if ($error) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => $error]);
        return;
    }

    $stmt = $conn->prepare("UPDATE students SET name = ?, age = ?, marks = ? WHERE id = ?");
    $stmt->bind_param("sidi", $name, $age, $marks, $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Student updated successfully.']);
        } else {
            echo json_encode(['success' => true, 'message' => 'No changes made (student may not exist or data is identical).']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update student: ' . $stmt->error]);
    }
    $stmt->close();
}

// ---------------------------------------------------------------------
// DELETE
// ---------------------------------------------------------------------
function deleteStudent($conn, $data) {
    $id = intval($data['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Invalid student ID.']);
        return;
    }

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Student deleted successfully.']);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Student not found.']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to delete student: ' . $stmt->error]);
    }
    $stmt->close();
}

// ---------------------------------------------------------------------
// Shared validation
// ---------------------------------------------------------------------
function validateStudent($name, $age, $marks) {
    if ($name === '') {
        return 'Name is required.';
    }
    if (strlen($name) > 100) {
        return 'Name must be under 100 characters.';
    }
    if ($age <= 0 || $age > 120) {
        return 'Please enter a valid age.';
    }
    if ($marks < 0 || $marks > 100) {
        return 'Marks must be between 0 and 100.';
    }
    return null;
}
