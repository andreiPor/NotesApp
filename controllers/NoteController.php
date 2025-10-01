<?php
// controllers/NoteController.php
// Controller for NotesApp - handles business logic

require_once __DIR__ . '/../models/noteModels.php';

class NoteController
{
    private $model;

    public function __construct($pdo)
    {
        $this->model = new Note($pdo);
    }

    public function viewNotes()
    {
        $notes = $this->model->getAllNotes();
        include __DIR__ . '/../views/view_notice.php';
    }

    public function createNote($title, $content)
    {
        $this->model->createNote($title, $content);
        header("Location: index.php");
        exit;
    }

    public function deleteNote($id)
    {
        $this->model->deleteNote($id);
        header("Location: index.php");
        exit;
    }
}
