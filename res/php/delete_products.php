<?php

    error_reporting(E_ALL);
    set_time_limit(0);

    define('SERVER_ID',3);
    define('RES', 'C:/Server/htdocs/geon/res/');
    define('CLASSES', RES . 'classes/');
    define('MAINSERVER', 'http://localhost/geon/index.php');
    require_once 'description.php';

    function __autoload($class_name) {
        require_once(CLASSES . strtolower($class_name) . '.class.php');
    }

    if(empty($argv[1])){
        die("no file provided.");
    }

    $csv = $argv[1];
    $file = fopen($csv,'r');

    if(is_resource($file)) {
        while($row = fgetcsv($file)) {
            if($row[0] == 'ProductID') {
                continue;
            }
            deleteProducts($row);
        }
    }
    else {
        echo 'N/A'.PHP_EOL;
    }


    function deleteProducts($row) {

        $dbase = new PDO_Database("live","cfxb2b_db");
        $productid = $row[0];

        $baseUrl = 'https://b9a8f1d51671bebe0e5d8ff9affa7c88:2195696f4ae75c24e5289ee516936da9@headcasedesigns.myshopify.com/admin/';
        $ch = curl_init($baseUrl."products/{$productid}.json"); //set the url

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");  //specify the DELETE verb for update
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); //set return as string true
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); //set the header as JSON
        $server_output = curl_exec ($ch); //execute and store server output
        curl_close ($ch); //close the connection

        if($server_output == "{}"){
            echo $productid." - product is successfully deleted.".PHP_EOL;

            //delete product in the database
            $sql = "DELETE FROM shopify_listings WHERE ProductID = :productid";

            if($prep = $dbase->prepare($sql)) {

                $prep->bindParam(":productid", $productid, PDO::PARAM_INT);

                if($prep->execute()) {
                    $count = $prep->rowCount();
                    if($count > 0) {
                        echo "Item successfully deleted in the database!".PHP_EOL;
                    }
                    
                    $prep->closeCursor();
                }
                else {
                    echo "Failed to delete {$productid} in the database!".PHP_EOL;
                }
            }
        }
        else {
            echo "Failed to delete OR Product doesn't exist.".PHP_EOL;
        }
    }