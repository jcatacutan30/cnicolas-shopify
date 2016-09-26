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
            if($row[0] == 'ProductID' && $row[1] == 'Title' && $row[2] == 'Handle'){
                continue;
            }
            insertToDB($row);
        }
    }
    else {
        echo 'N/A'.PHP_EOL;
    }


    function insertToDB($row) {

        $dbase = new PDO_Database("live","cfxb2b_db");

        $productid = $row[0];
        $title = $row[1];
        $handle = strtoupper($row[2])."-";

        //echo $id.$title.$handle;

        $sql = "INSERT IGNORE INTO shopify_listings
                (ProductID,Handle,Title,DateInserted)
                VALUES (:productid,:handle,:title,NOW())";

        if($prep = $dbase->prepare($sql)) {

            $prep->bindParam(":productid", $productid, PDO::PARAM_INT);
            $prep->bindParam(":handle", $handle, PDO::PARAM_INT);
            $prep->bindParam(":title", $title, PDO::PARAM_INT);

            if($prep->execute()) {
                echo "Item successfully inserted to database!".PHP_EOL;
                $prep->closeCursor();
            }
            else {
                throw new Exception("Failed to insert {$handle} in the database!", $code, $previous);
            }
        }
    }