<?php
namespace App\Controllers;
use App\Models\BookModel;
use App\Models\AuthorModel;
use App\Models\PublisherModel;
use App\Views\Display;

class BookController extends Controller {

    public function __construct()
    {
        $book = new BookModel();
        parent::__construct($book);
    }

    public function index(): void
    {
        $filters = [
            'release_year' => $_GET['release_year'] ?? '',
            'language' => $_GET['language'] ?? '',
            'publisher_id' => $_GET['publisher_id'] ?? '',
            'author_id' => $_GET['author_id'] ?? '',
            'title' => $_GET['title'] ?? '',
        ];
        $orderBy = ['order_by' => ['title'], 'direction' => ['ASC']];
        $books = $this->model->filter($filters, $orderBy);
        
        $authorModel = new AuthorModel();
        $publisherModel = new PublisherModel();
        $authors = $authorModel->all(['order_by' => ['name'], 'direction' => ['ASC']]);
        $publishers = $publisherModel->all(['order_by' => ['name'], 'direction' => ['ASC']]);
        $languages = array_unique(array_filter(array_map(function($book) { return $book->language; }, $books)));
        $years = array_unique(array_filter(array_map(function($book) { return $book->release_year; }, $books)));
        sort($languages);
        sort($years);
        $this->render('books/index.php', [
            'books' => $books,
            'filters' => $filters,
            'authors' => $authors,
            'publishers' => $publishers,
            'languages' => $languages,
            'years' => $years,
        ]);
    }

    public function create(): void
    {
        $this->render('books/create.php');
    }

    public function edit(int $id): void
    {
        $books = $this->model->find($id);
        if (!$books) {
            $_SESSION['warning_message'] = "A könyv a megadott azonosítóval: $id nem található.";
            $this->redirect('/books');
        }
        $this->render('books/edit.php', ['books' => $books]);
    }

    public function save(array $data): void
    {
        if (empty($data['title'])) {
            $_SESSION['warning_message'] = "A könyv címe kötelező mező.";
            $this->redirect('/books/create');
        }

        $book = new BookModel();
        $book->title = $data['title'] ?? null;
        $book->pages = isset($data['pages']) && $data['pages'] !== '' ? (int)$data['pages'] : null;
        $book->ISBN = isset($data['ISBN']) && $data['ISBN'] !== '' ? preg_replace('/[^0-9Xx-]/', '', $data['ISBN']) : null;
        $book->release_year = isset($data['release_year']) && $data['release_year'] !== '' ? (int)$data['release_year'] : null;
        $book->language = $data['language'] ?? null;
        $book->publisher_id = isset($data['publisher_id']) && $data['publisher_id'] !== '' ? (int)$data['publisher_id'] : null;
        $book->cover = isset($data['cover']) ? $data['cover'] : null;

        $book->create();
        $this->redirect('/books');
    }

    public function update(int $id, array $data): void
    {
        $book = $this->model->find($id);
        if (!$book) {
            $this->redirect('/books');
        }

        /** @var BookModel $book */
        if (isset($data['title'])) $book->title = $data['title'];
        if (array_key_exists('pages', $data)) $book->pages = $data['pages'] === '' ? null : (int)$data['pages'];
        if (isset($data['ISBN'])) $book->ISBN = $data['ISBN'] === '' ? null : preg_replace('/[^0-9Xx-]/', '', $data['ISBN']);
        if (array_key_exists('release_year', $data)) $book->release_year = $data['release_year'] === '' ? null : (int)$data['release_year'];
        if (isset($data['language'])) $book->language = $data['language'];
        if (array_key_exists('publisher_id', $data)) $book->publisher_id = $data['publisher_id'] === '' ? null : (int)$data['publisher_id'];
        if (array_key_exists('author_id', $data)) $book->authors = $data['author_id'] === '' ? null : (int)$data['author_id'];
        if (isset($data['cover'])) $book->cover = $data['cover'];

        $book->update();
        $this->redirect('/books');
    }

    function show(int $id): void
    {
        $book = $this->model->find($id);
        if (!$book) {
            $_SESSION['warning_message'] = "A könyv a megadott azonosítóval: $id nem található.";
            $this->redirect('/books'); // Handle invalid ID
        }
        $this->render('books/show', ['book' => $book]);
    }

    function delete(int $id): void
    {
        $book = $this->model->find($id);
        if ($book) {
            $result = $book->delete();
            if ($result) {
                $_SESSION['success_message'] = 'Sikeresen törölve';
            }
        }

        $this->redirect('/books');
    }
}