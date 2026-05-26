<?php
// ============================================
// api.php — CRUD API via Stored Procedures
// ============================================
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');

require_once 'includes/db.php';

$action = $_GET['action'] ?? '';

switch ($action) {

    // ── READ ALL ──────────────────────────────
    case 'getAll':
        getAllEmployees();
        break;

    // ── READ ONE ──────────────────────────────
    case 'getOne':
        $id = intval($_GET['id'] ?? 0);
        getEmployeeById($id);
        break;

    // ── CREATE ────────────────────────────────
    case 'create':
        $data = json_decode(file_get_contents('php://input'), true);
        createEmployee($data);
        break;

    // ── UPDATE ────────────────────────────────
    case 'update':
        $data = json_decode(file_get_contents('php://input'), true);
        updateEmployee($data);
        break;

    // ── DELETE ────────────────────────────────
    case 'delete':
        $data = json_decode(file_get_contents('php://input'), true);
        deleteEmployee(intval($data['id'] ?? 0));
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

// =============================================
// FUNCTION: Get All Employees
// =============================================
function getAllEmployees() {
    $conn = getConnection();
    $result = $conn->query("CALL sp_GetAllEmployees()");

    $employees = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $employees[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $employees]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    $conn->close();
}

// =============================================
// FUNCTION: Get Employee by ID
// =============================================
function getEmployeeById($id) {
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        return;
    }

    $conn = getConnection();
    $stmt = $conn->prepare("CALL sp_GetEmployeeById(?)");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Employee not found']);
    }
    $stmt->close();
    $conn->close();
}

// =============================================
// FUNCTION: Create Employee
// =============================================
function createEmployee($data) {
    // Validate required fields
    $required = ['name', 'email', 'department', 'salary'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => ucfirst($field) . ' is required']);
            return;
        }
    }

    $name       = trim($data['name']);
    $email      = trim($data['email']);
    $phone      = trim($data['phone'] ?? '');
    $department = trim($data['department']);
    $salary     = floatval($data['salary']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        return;
    }

    $conn = getConnection();
    $stmt = $conn->prepare("CALL sp_CreateEmployee(?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssd", $name, $email, $phone, $department, $salary);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $row    = $result->fetch_assoc();
        echo json_encode(['success' => true, 'message' => 'Employee created successfully', 'new_id' => $row['new_id']]);
    } else {
        $msg = (strpos($conn->error, 'Duplicate') !== false)
             ? 'Email already exists'
             : $conn->error;
        echo json_encode(['success' => false, 'message' => $msg]);
    }
    $stmt->close();
    $conn->close();
}

// =============================================
// FUNCTION: Update Employee
// =============================================
function updateEmployee($data) {
    $id = intval($data['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        return;
    }

    $name       = trim($data['name'] ?? '');
    $email      = trim($data['email'] ?? '');
    $phone      = trim($data['phone'] ?? '');
    $department = trim($data['department'] ?? '');
    $salary     = floatval($data['salary'] ?? 0);

    if (empty($name) || empty($email) || empty($department)) {
        echo json_encode(['success' => false, 'message' => 'Name, email and department are required']);
        return;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        return;
    }

    $conn = getConnection();
    $stmt = $conn->prepare("CALL sp_UpdateEmployee(?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssd", $id, $name, $email, $phone, $department, $salary);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Employee updated successfully']);
    } else {
        $msg = (strpos($conn->error, 'Duplicate') !== false)
             ? 'Email already exists'
             : $conn->error;
        echo json_encode(['success' => false, 'message' => $msg]);
    }
    $stmt->close();
    $conn->close();
}

// =============================================
// FUNCTION: Delete Employee
// =============================================
function deleteEmployee($id) {
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        return;
    }

    $conn = getConnection();
    $stmt = $conn->prepare("CALL sp_DeleteEmployee(?)");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Employee deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    $stmt->close();
    $conn->close();
}
