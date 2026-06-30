<?php
namespace App\Controller;

use App\Model\ClientModel;
class ClientController{
    private ClientModel $cl ;
    public function __construct(){
        $this->cl = new ClientModel();
    }
    public function index(){
        $clients = $this->cl->getAllClient();
        require_once '../view/clients/index.php';
    }
}