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
    
    $upload = filter_input(INPUT_POST, 'btn-uploadfile');
    $brand = filter_input(INPUT_POST, 'select-brand');
    
    if(isset($upload)) {
        
        $filetype = "txt";
        $fileext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
        
        if($fileext == $filetype) {
            copy($_FILES["file"]["tmp_name"], "res/upload/" . $_FILES["file"]["name"]);
            $txt = "res/upload/" . $_FILES["file"]["name"];
            echo 'File successfuly uploaded.<br/><br/>';
        }
        else {
           echo 'Invalid file, <b>.txt</b> format required!.<br/><br/>';
        }
        
        $file = fopen($txt,'r');
        
        if(is_resource($file)) {
            while($row = fgetcsv($file)) {

                generate_listing($row[0],$brand);
                //break;
            }
        }

        else {
            echo 'N/A<br/>';
        }
        
        /* Create a connection using all default credentials: */
        // set the login details
        $connection = new AMQPConnection(
            array(
                    'host' => '192.168.21.67',
                    'port' => '5672',
                    'login' => 'elcell',
                    'vhost' => '/',
                    'password' => 'elcell123$%^'
            )
        );
        
        $queuedetails = array(
            'sbs' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.sbs'
            ),
            '1d' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.1d'
            ),
            'lfc' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.lfc'
            ),
            'bt' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.bt'
            ),
            'csp' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.csp'
            ),
            'ag' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.ag'
            ),
            '5sos' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.5sos'
            ),
            'br' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.br'
            ),
            'mc' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.mc'
            ),
            'fk' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.fk'
            ),
            'as' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.as'
            ),
            'gb' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.gb'
            ),
            'twd' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.twd'
            ),
            'bvjb' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.bvjb'
            ),
            'biow' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.biow'
            ),
            'wmin' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.wmin'
            ),
            'nufc' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.nufc'
            ),
            'tvb' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.tvb'
            ),
            'emoj' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.emoj'
            ),
            'gt' => array(
                'queuename'=>'shopify.listings.licensed',
                'routingkey'=>'licensed.gt'
            )
        );
        
        $connection->connect();

        if ($connection->isConnected()) {
            $ret = "Connected";
        } 
        else{
            die("Cannot connect to MQ.");
        }

        $channel = new AMQPChannel($connection);
        $exchange = new AMQPExchange($channel);
        $exchange->setName('shopify.listings');
        $exchange->setType(AMQP_EX_TYPE_TOPIC);
        $exchange->setFlags(AMQP_DURABLE);
        $exchange->declareExchange();
        
        
        
    }
    