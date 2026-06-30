<?php

require '../../vendor/autoload.php';
use App\Controller\ClientController;
$faker = Faker\Factory::create();
echo $faker->name."\n";
echo $faker->text(100)."\n";
echo $faker->email;
 $cl = new ClientController();
 $cl->index();
