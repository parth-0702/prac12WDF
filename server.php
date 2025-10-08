<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prac 12";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

switch ($action) {
    case 'read':
        $sql = "SELECT id, event_name, event_date, event_location, event_description FROM events ORDER BY event_date DESC";
        $result = $conn->query($sql);
        $events = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $events[] = $row;
            }
        }
        echo json_encode(['status' => 'success', 'events' => $events]);
        break;

    case 'add':
        $event_name = sanitize_input($_POST['event_name']);
        $event_date = sanitize_input($_POST['event_date']);
        $event_location = sanitize_input($_POST['event_location']);
        $event_description = sanitize_input($_POST['event_description']);
        $stmt = $conn->prepare("INSERT INTO events (event_name, event_date, event_location, event_description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $event_name, $event_date, $event_location, $event_description);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Event added successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error adding event: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'update':
        $id = sanitize_input($_POST['id']);
        $event_name = sanitize_input($_POST['event_name']);
        $event_date = sanitize_input($_POST['event_date']);
        $event_location = sanitize_input($_POST['event_location']);
        $event_description = sanitize_input($_POST['event_description']);
        $stmt = $conn->prepare("UPDATE events SET event_name=?, event_date=?, event_location=?, event_description=? WHERE id=?");
        $stmt->bind_param("ssssi", $event_name, $event_date, $event_location, $event_description, $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Event updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error updating event: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'delete':
        $id = sanitize_input($_POST['id']);
        $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Event deleted successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error deleting event: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        break;
}

$conn->close();
?>
