<?php
namespace App\Controllers;
use App\Models\PublisherModel;
use App\Views\Display;

class PublisherController extends Controller {

    public function __construct()
    {
        $publisher = new PublisherModel();
        parent::__construct($publisher);
    }

    public function index(): void
    {
        $publishers = $this->model->all(['order_by' => ['name'], 'direction' => ['ASC']]);
        $this->render('publishers/index.php', ['publishers' => $publishers]);
    }

    public function create(): void
    {
        $this->render('publishers/create.php');
    }

    public function edit(int $id): void
    {
        $publisher = $this->model->find($id);
        if (!$publisher) {
            // Handle invalid ID gracefully
            $_SESSION['warning_message'] = "A könyv a megadott azonosítóval: $id nem található.";
            $this->redirect('/publishers');
        }
        $this->render('publishers/edit.php', ['publishers' => $publisher]);
    }

    public function save(array $data): void
    {
        if (empty($data['name'])) {
            $_SESSION['warning_message'] = "A könyv címe kötelező mező.";
            $this->redirect('/publishers/create');
        }

        $publisher = new PublisherModel();
        $publisher->name = $data['name'] ?? null;
        

        $publisher->create();
        $this->redirect('/publishers');
    }

    public function update(int $id, array $data): void
    {
        $publisher = $this->model->find($id);
        if (!$publisher) {
            $this->redirect('/publishers');
        }
        
        if (isset($data['name'])) $publisher->name = $data['name'];

        $publisher->update();
        $this->redirect('/publishers');
    }

    function show(int $id): void
    {
        $publisher = $this->model->find($id);
        if (!$publisher) {
            $_SESSION['warning_message'] = "A könyv a megadott azonosítóval: $id nem található.";
            $this->redirect('/publishers'); // Handle invalid ID
        }
        $this->render('publishers/show', ['publisher' => $publisher]);
    }

    function delete(int $id): void
    {
        $publisher = $this->model->find($id);
        if ($publisher) {
            $result = $publisher->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/publishers'); // Redirect regardless of success
    }
}