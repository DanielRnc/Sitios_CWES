<?php

class Pelicula
{
    private $conn;

    public $id;
    public $nombre;
    public $imagen;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function crear()
    {
        $stmt = $this->conn->prepare("INSERT INTO peliculas (nombre, imagen) VALUES (:nombre, :imagen)");
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':imagen', $this->imagen);
        return $stmt->execute();
    }
}
?>