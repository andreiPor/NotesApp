<?php
// models/noteModels.php
// Model for NotesApp - handles database operations

class Note
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Get all notes
    public function getAllNotes()
    {
        $stmt = $this->pdo->query("SELECT * FROM notes ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create a new note
    public function createNote($title, $content)
    {
        $stmt = $this->pdo->prepare("INSERT INTO notes (title, content) VALUES (:title, :content)");
        $stmt->execute([
            ':title' => $title,
            ':content' => $content
        ]);
    }

    // Delete a note by ID
    public function deleteNote($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM notes WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
