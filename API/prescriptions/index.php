<?php
declare(strict_types=1);

spl_autoload_register(function($class){
   require __DIR__ ."/src/$class.php";
});

header("Access-Control-Allow-Origin: *");
header("Content-type:application/json;charset=UTF-8");

set_error_handler("ErrorHandler::handleException");

$parts=explode("/",$_SERVER['REQUEST_URI']);

// print_r($parts);

if($parts[5]!="prescription"){
   http_response_code(404);
   exit;
}

 $lastUpdatedOn=$parts[6];
//creating an object of database
$database=new Database("localhost","database","root","");

$gateway=new PrescriptionGateway($database);

$prescription=new PrescriptionController($gateway);

$prescription->processRequest($_SERVER["REQUEST_METHOD"],$lastUpdatedOn);










 