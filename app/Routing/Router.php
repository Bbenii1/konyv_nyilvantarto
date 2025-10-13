<?php

namespace App\Routing;

use App\Controllers\BookController;
use App\Controllers\HomeController;
use App\Controllers\AuthorController;
use App\Controllers\PublisherController;
use App\Models\AuthorModel;
use App\Models\PublisherModel;
use App\Models\BookModel;
use App\Views\Display;

class Router
{
    public function handle(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD']);
        $requestUri = $_SERVER['REQUEST_URI'];

        if ($method == "POST" && isset($_POST['_method']))
        {
            $method = strtoupper($_POST['_method']);
        }

        $this->dispatch($method, $requestUri);
    }

    private function dispatch(string $method, string $uri): void
    {
        switch ($method){
            case 'GET':
                $this ->handleGetRequest($uri);
                break;
            case 'POST':
                $this ->handlePostRequest($uri);
                break;
            case 'PATCH':
                $this ->handlePatchRequest($uri);
                break;
            case 'DELETE':
                $this->handleDeleteRequest($uri);
                break;
            default:
                $this->methodNotAllowed();
        }
    }

    private function handleGetRequest(string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        switch ($path){
            case "/":
                HomeController::Index();
                return;
            case '/books':
                $bookController = new BookController();
                $bookController -> index();
                break;
            case '/authors':
                $authorController = new AuthorController();
                $authorController -> index();
                break;
            case '/publishers':
                $publisherController = new PublisherController();
                $publisherController -> index();
                break;
            default:
                $this->notFound();
        }
    }

    private function handlePostRequest(string $uri): void
    {
        $data = $this->filterPostData($_POST);
        $id = $data['id'] ?? null;

        switch ($uri){
            case "/books":
                if (!empty($data)){
                    $bookController = new BookController();
                    $bookController -> save($data);
                }
                break;
            case "/books/create":
                $bookController = new BookController();
                $bookController -> create();
                break;
            case "/books/edit":
                $bookController = new BookController();
                $bookController -> edit($id);
                break;

            case "/authors":
                if (!empty($data)){
                    $authorController = new AuthorController();
                    $authorController -> save($data);
                }
                break;
            case "/authors/create":
                $authorController = new AuthorController();
                $authorController -> create();
                break;
            case "/authors/edit":
                $authorController = new AuthorController();
                $authorController -> edit($id);
                break;

            case "/publishers":
                if (!empty($data)){
                    $publisherController = new PublisherController();
                    $publisherController -> save($data);
                }
                break;
            case "/publishers/create":
                $publisherController = new PublisherController();
                $publisherController -> create();
                break;
            case "/publishers/edit":
                $publisherController = new PublisherController();
                $publisherController -> edit($id);
                break;
            default:
                $this->notFound();
        }
    }

    private function handlePatchRequest(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);

        switch ($requestUri) {
            case "/books":
                $id = $data['id'] ?? null;
                $bookController = new BookController();
                $bookController->update($id, $data);
                break;
            case "/authors":
                $id = $data['id'] ?? null;
                $authorController = new AuthorController();
                $authorController->update($id, $data);
                break;
            case "/publishers":
                $id = $data['id'] ?? null;
                $publisherController = new PublisherController();
                $publisherController->update($id, $data);
                break;
            default:
                $this->notFound();
                break;
        }
    }

    private function handleDeleteRequest(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);

        switch ($requestUri) {
            case "/books":
                $bookController = new BookController();
                $bookController->delete((int)$data['id']);
                break;
            case "/authors":
                $authorController = new AuthorController();
                $authorController->delete((int)$data['id']);
                break;
            case "/publishers":
                $publisherController = new PublisherController();
                $publisherController->delete((int)$data['id']);
                break;
            default:
                $this->notFound();
                break;
        }
    }

    private function filterPostData(array $data): array
    {
        // Remove unnecessary keys in a clean and simple way
        $filterKeys = ['_method', 'submit', 'btn-del', 'btn-save', 'btn-edit', 'btn-plus', 'btn-update'];
        return array_diff_key($data, array_flip($filterKeys));
    }

    private function notFound(): void
    {
        header($_SERVER['SERVER_PROTOCOL'].' 404 Not Found');
        Display::message("404 Not Found", 'error');
    }

    private function methodNotAllowed(): void
    {
        header($_SERVER['SERVER_PROTOCOL'] . " 405 Method Not Allowed");
        Display::message("405 method not allowed", 'error');
    }
}