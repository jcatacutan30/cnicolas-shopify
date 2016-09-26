<?php

    error_reporting(E_ALL);
    set_time_limit(0);

    require_once("C:/Server/htdocs/php-amqplib/vendor/autoload.php");

    use PhpAmqpLib\Connection\AMQPConnection;
    use PhpAmqpLib\Message\AMQPMessage;

    define('HOST', '192.168.21.67');
    define('PORT', 5672);
    define('USER', 'elcell');
    define('PASS', 'elcell123$%^');
    define('VHOST', '/');
    define('AMQP_DEBUG', false);

    define('SHOPIFY_EXCHANGE','shopify.listings');

    function getQueueDetails($brand){
        $queuedetails = array(
            'sbs' => array(
                'queuename'=>'shopify.listings.licensed.sbs',
                'routingkey'=>'licensed.sbs'
            ),
            '1d' => array(
                'queuename'=>'shopify.listings.licensed.1d',
                'routingkey'=>'licensed.1d'
            ),
            'lfc' => array(
                'queuename'=>'shopify.listings.licensed.lfc',
                'routingkey'=>'licensed.lfc'
            ),
            'bt' => array(
                'queuename'=>'shopify.listings.licensed.bt',
                'routingkey'=>'licensed.bt'
            ),
            'csp' => array(
                'queuename'=>'shopify.listings.licensed.csp',
                'routingkey'=>'licensed.csp'
            ),
            'ag' => array(
                'queuename'=>'shopify.listings.licensed.ag',
                'routingkey'=>'licensed.ag'
            ),
            '5sos' => array(
                'queuename'=>'shopify.listings.licensed.5sos',
                'routingkey'=>'licensed.5sos'
            ),
            'br' => array(
                'queuename'=>'shopify.listings.licensed.br',
                'routingkey'=>'licensed.br'
            ),
            'mc' => array(
                'queuename'=>'shopify.listings.licensed.mc',
                'routingkey'=>'licensed.mc'
            ),
            'fk' => array(
                'queuename'=>'shopify.listings.licensed.fk',
                'routingkey'=>'licensed.fk'
            ),
            'as' => array(
                'queuename'=>'shopify.listings.licensed.as',
                'routingkey'=>'licensed.as'
            ),
            'gb' => array(
                'queuename'=>'shopify.listings.licensed.gb',
                'routingkey'=>'licensed.gb'
            ),
            'twd' => array(
                'queuename'=>'shopify.listings.licensed.twd',
                'routingkey'=>'licensed.twd'
            ),
            'bvjb' => array(
                'queuename'=>'shopify.listings.licensed.bvjb',
                'routingkey'=>'licensed.bvjb'
            ),
            'biow' => array(
                'queuename'=>'shopify.listings.licensed.biow',
                'routingkey'=>'licensed.biow'
            ),
            'wmin' => array(
                'queuename'=>'shopify.listings.licensed.wmin',
                'routingkey'=>'licensed.wmin'
            ),
            'nufc' => array(
                'queuename'=>'shopify.listings.licensed.nufc',
                'routingkey'=>'licensed.nufc'
            ),
            'tvb' => array(
                'queuename'=>'shopify.listings.licensed.tvb',
                'routingkey'=>'licensed.tvb'
            ),
            'emoj' => array(
                'queuename'=>'shopify.listings.licensed.emoj',
                'routingkey'=>'licensed.emoj'
            ),
            'gt' => array(
                'queuename'=>'shopify.listings.licensed.gt',
                'routingkey'=>'licensed.gt'
            )
        );

        if(isset($queuedetails[$brand])){
            return $queuedetails[$brand];
        }
        throw new Exception ("Failed to get Queue Details of ".$brand);
    }

    $upload = filter_input(INPUT_POST, 'btn-uploadfile');

    if(isset($upload)) {
        try
        {
            $brand = filter_input(INPUT_POST, 'select-brand');

            $queue_details = getQueueDetails($brand);

            $conn = new AMQPConnection(HOST, PORT, USER, PASS, VHOST);
            $ch = $conn->channel();

            /*
                The following code is the same both in the consumer and the producer.
                In this way we are sure we always have a queue to consume from and an
                    exchange where to publish messages.
            */

            /*
                name: $queue
                passive: false
                durable: true // the queue will survive server restarts
                exclusive: false // the queue can be accessed in other channels
                auto_delete: false //the queue won't be deleted once the channel is closed.
            */
            $ch->queue_declare($queue_details['queuename'], false, true, false, false);

            /*
                name: $exchange
                type: topic
                passive: false
                durable: true // the exchange will survive server restarts
                auto_delete: false //the exchange won't be deleted once the channel is closed.
            */
            $ch->exchange_declare(SHOPIFY_EXCHANGE, 'topic', false, true, false);

            $ch->queue_bind($queue_details['queuename'], SHOPIFY_EXCHANGE,$queue_details['routingkey']);


            $body = null;
            $properties = array('content_type' => 'text/plain', 'delivery_mode' => 2);
            $msg = new AMQPMessage($body, $properties);

            $filetype = "txt";
            $fileext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);

            if($fileext == $filetype) {
                copy($_FILES["file"]["tmp_name"], "res/upload/" . $_FILES["file"]["name"]);
                $txt = "res/upload/" . $_FILES["file"]["name"];
                echo 'File successfuly uploaded.<br/><br/>';
            }
            else {
                throw new Exception('Invalid file, .txt format required!.');
            }

            $file = fopen($txt,'r');

            if(is_resource($file)) {
                $published=0;
                while($row = fgetcsv($file)){

                    if($row[0] == 'f_custom_label' || $row[0] == 'Custom Label'){
                        continue;
                    }

                    $msg_body = json_encode(
                        array(
                            "f_custom_label" => $row[0],
                            "file_name" => $_FILES["file"]["name"]
                        )
                    );

                    $msg->setBody($msg_body);
                    $ch->basic_publish($msg, SHOPIFY_EXCHANGE,$queue_details['routingkey']);
                    $published++;
                }
                fclose($file);
                echo "Items published: $published<br/>";
            }
            else
            {
                throw new Exception('Invalid File Provided');
            }

            $ch->close();
            $conn->close();
        }
        catch(Exception $e)
        {
            var_dump($e);
            exit;
        }
    }
