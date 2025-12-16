<?php
class Book {
    private $conn;
    private $table_name = "books";

    // Propiedades iguales a tu base de datos
    public $id;
    public $isbn;
    public $title;
    public $author;
    public $publisher;
    public $pages;

    public function __construct($db) {
        $this->conn = $db;
    }

    // LISTAR TODOS
    public function read($orderby = NULL) {
        $query = "SELECT * FROM " . $this->table_name;
        if($orderby) {
            $query .= " ORDER BY " . $orderby;
        }
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // OBTENER UNO (Para editar)
    public function getOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        // Mapeamos los resultados a las propiedades del objeto
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->id = $row['id'];
            $this->isbn = $row['isbn'];
            $this->title = $row['title'];
            $this->author = $row['author'];
            $this->publisher = $row['publisher'];
            $this->pages = $row['pages'];
            return $row; // Devolvemos el array para la vista
        }
        return null;
    }

    // CREAR
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET isbn=:isbn, title=:title, author=:author, publisher=:publisher, pages=:pages";
        
        $stmt = $this->conn->prepare($query);

        // Limpieza de datos
        $this->isbn = htmlspecialchars(strip_tags($this->isbn));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->author = htmlspecialchars(strip_tags($this->author));
        $this->publisher = htmlspecialchars(strip_tags($this->publisher));
        $this->pages = htmlspecialchars(strip_tags($this->pages));

        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":publisher", $this->publisher);
        $stmt->bindParam(":pages", $this->pages);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // ACTUALIZAR
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET isbn=:isbn, title=:title, author=:author, publisher=:publisher, pages=:pages 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);

        $this->isbn = htmlspecialchars(strip_tags($this->isbn));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->author = htmlspecialchars(strip_tags($this->author));
        $this->publisher = htmlspecialchars(strip_tags($this->publisher));
        $this->pages = htmlspecialchars(strip_tags($this->pages));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":author", $this->author);
        $stmt->bindParam(":publisher", $this->publisher);
        $stmt->bindParam(":pages", $this->pages);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // BORRAR
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        if($stmt->execute()) return true;
        return false;
    }
}
?>