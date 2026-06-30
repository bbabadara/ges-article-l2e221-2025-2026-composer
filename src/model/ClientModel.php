<?php
namespace App\Model;
class ClientModel{
    private string $table = "client";
    private string $primaire = "id";

    public function __construct(){}

    public function getAllClient():array{
     return ["cl1","cl2","cl3"];
    }
}

