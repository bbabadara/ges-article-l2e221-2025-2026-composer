<?php
namespace App\Model;

use App\core\Model;

class ClientModel extends Model{
    protected string $table = "clients";
    protected string $primaire = "id";

    public function __construct(){
        parent::__construct();
    }

    public function getAllClient():array{
     return ["cl1","cl2","cl3"];
    }
    
}

