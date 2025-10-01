<?php
require_once __DIR__ . '/vendor/autoload.php'; // automatically load vendor

// load file .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// --- DATABASE CONFIG from .env ---
$DB_HOST = $_ENV['DB_HOST'];
$DB_NAME = $_ENV['DB_NAME'];
$DB_USER = $_ENV['DB_USER'];
$DB_PASS = $_ENV['DB_PASS'];

// --- DATABASE CONNECTION ---
try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8",
        $DB_USER,
        $DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

// --- LOAD CONTROLLER ---
require_once __DIR__ . '/controllers/NoteController.php';
$controller = new NoteController($pdo);

// --- SIMPLE ROUTING ---
$action = isset($_GET['action']) ? $_GET['action'] : null;
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Handle actions
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? $_POST['title'] : '';
    $content = isset($_POST['content']) ? $_POST['content'] : '';
    $controller->createNote($title, $content);
} elseif ($action === 'delete' && $id) {
    $controller->deleteNote($id);
} elseif ($action === 'createPage') {
    include __DIR__ . '/views/create_notice.php';
} else {
    $controller->viewNotes();
}
