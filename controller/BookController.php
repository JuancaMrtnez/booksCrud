<?php
require_once 'model/Book.php';
require_once 'model/Database.php';

class BookController
{
    private $bookModel = null;

    public function __construct()
    {
        $db = Database::connect();
        $this->bookModel = new Book($db);
    }

    public function redirect($location)
    {
        header('Location: ' . $location);
    }

    public function handleRequest()
    {
        $action = isset($_GET['action']) ? $_GET['action'] : null;

        try {
            if (!$action || $action == 'index') {
                $this->index();
            } elseif ($action == 'create') {
                $this->create();
            } elseif ($action == 'edit') {
                $this->edit();
            } elseif ($action == 'delete') {
                $this->delete();
            } elseif ($action == 'pdf') {
                $this->generatePDF();
            } else {
                $this->showError("Page not found", "Page for operation " . $action . " was not found!");
            }
        } catch (Exception $e) {
            $this->showError("Application error", $e->getMessage());
        }
    }

    public function index()
    {
        $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : null;
        $stmt = $this->bookModel->read($orderby);
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include 'view/book-list.php';
    }

    public function create()
    {
        $title = 'Add new book';
        
        $isbn = '';
        $title_book = '';
        $author = '';
        $publisher = '';
        $pages = '';

        $errors = array();

        if (isset($_POST['form-submitted'])) {

            $this->bookModel->isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : null;
            $this->bookModel->title = isset($_POST['title']) ? trim($_POST['title']) : null;
            $this->bookModel->author = isset($_POST['author']) ? trim($_POST['author']) : null;
            $this->bookModel->publisher = isset($_POST['publisher']) ? trim($_POST['publisher']) : null;
            $this->bookModel->pages = isset($_POST['pages']) ? trim($_POST['pages']) : null;

            try {
                if($this->bookModel->create()){
                    $this->redirect('index.php');
                    return;
                } else {
                    $errors[] = "Error creating book";
                }
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }
        include 'view/book-form.php';
    }

    public function edit()
    {
        $title = "Edit Book";
        
        $id = $_GET['id'];
        $errors = array();

        $book = $this->bookModel->getOne($id);

        if (isset($_POST['form-submitted'])) {

            $this->bookModel->isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : null;
            $this->bookModel->title = isset($_POST['title']) ? trim($_POST['title']) : null;
            $this->bookModel->author = isset($_POST['author']) ? trim($_POST['author']) : null;
            $this->bookModel->publisher = isset($_POST['publisher']) ? trim($_POST['publisher']) : null;
            $this->bookModel->pages = isset($_POST['pages']) ? trim($_POST['pages']) : null;
            $this->bookModel->id = $id;

            try {
                if($this->bookModel->update()){
                    $this->redirect('index.php');
                    return;
                }
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }
        include 'view/book-form-edit.php';
    }

    public function delete()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$id) {
            throw new Exception('Internal error');
        }
        $this->bookModel->id = $id;
        $this->bookModel->delete();

        $this->redirect('index.php');
    }

    public function generatePDF()
    {
        require_once 'vendor/autoload.php';
        $stmt = $this->bookModel->read();
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $html = '<h1>List</h1><table border="1" width="100%"><thead><tr><th>ISBN</th><th>Title</th><th>Author</th></tr></thead><tbody>';
        foreach ($books as $row) {
            $html .= '<tr><td>'.$row['isbn'].'</td><td>'.$row['title'].'</td><td>'.$row['author'].'</td></tr>';
        }
        $html .= '</tbody></table>';

        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();
        $dompdf->stream("books.pdf", array("Attachment" => false));
    }

    public function showError($title, $message)
    {
        include 'view/error.php';
    }
}
?>