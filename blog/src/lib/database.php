<?php

class DatabaseConnection
{
    public ?PDO $database = null;

    // on créer une function getConnection qui renvoie une instance de PDO
     public function getConnection(): PDO
    {
        // intitialise la connexion
        if($this->database === null){
        $this->database = new PDO('mysql:host=mysql;dbname=testdb;charset=utf8', 'root', 'root');
        }

        return $this->database;
    }
}