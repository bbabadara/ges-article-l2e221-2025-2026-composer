<?php
namespace App\core;

use PDO;

class Model{
    protected \PDO|null $pdo = null;
    protected string $table ;
    protected string $primaire;

    public function __construct()
    {
        if ($this->pdo == null){
           $this->pdo = new PDO(
                    "pgsql:host='127.0.0.1';dbname='gestionarticle';port='5432'",'postgres','admin',
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );

        }

    }

    public function getAll(){
        return $this->pdo->query("Select * FROM $this->table")->fetchAll();
    }
}