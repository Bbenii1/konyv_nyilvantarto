<?php
namespace App\Controllers;
use App\Models\AuthorModel;
use App\Views\Display;

class AuthorController extends Controller {

    public function __construct()
    {
        $author = new AuthorModel();
        parent::__construct($author);
    }

    public function index(): void
    {
        $authors = $this->model->all(['order_by' => ['name'], 'direction' => ['ASC']]);
        $this->render('authors/index.php', ['authors' => $authors]);
    }

    public function create(): void
    {
        $this->render('authors/create.php');
    }

    public function edit(int $id): void
    {
        $author = $this->model->find($id);
        if (!$author) {
            // Handle invalid ID gracefully
            $_SESSION['warning_message'] = "A könyv a megadott azonosítóval: $id nem található.";
            $this->redirect('/authors');
        }
        $this->render('authors/edit.php', ['authors' => $author]);
    }

    public function save(array $data): void
    {
        if (empty($data['name'])) {
            $_SESSION['warning_message'] = "A könyv címe kötelező mező.";
            $this->redirect('/authors/create');
        }

        $author = new AuthorModel();
        $author->name = $data['name'] ?? null;
        $author->description = $data['description'] ?? null;
        

        $author->create();
        $this->redirect('/authors');
    }

    public function update(int $id, array $data): void
    {
        $author = $this->model->find($id);
        if (!$author) {
            $this->redirect('/authors');
        }
        
        if (isset($data['name'])) $author->name = $data['name'];
        if (isset($data['description'])) $author->description = $data['description'];

        $author->update();
        $this->redirect('/authors');
    }

    function show(int $id): void
    {
        $author = $this->model->find($id);
        if (!$author) {
            $_SESSION['warning_message'] = "A könyv a megadott azonosítóval: $id nem található.";
            $this->redirect('/authors'); // Handle invalid ID
        }
        $this->render('authors/show', ['author' => $author]);
    }

    function delete(int $id): void
    {
        $author = $this->model->find($id);
        if ($author) {
            $result = $author->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/authors'); // Redirect regardless of success
    }
}