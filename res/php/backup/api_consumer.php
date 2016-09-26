<?php

error_reporting(E_ALL);
set_time_limit(0);

require_once("C:/Server/htdocs/php-amqplib/vendor/autoload.php");
require_once('settings.php');
require_once('description.php');

use PhpAmqpLib\Connection\AMQPConnection;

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

if(empty($argv[1])){
    die("no brand provided.");
}

$brand = $argv[1];

$mq_credentials = getQueueDetails($brand);

$consumer_tag = 'consumer';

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
$ch->queue_declare($mq_credentials['queuename'], false, true, false, false);

/*
    name: $exchange
    type: direct
    passive: false
    durable: true // the exchange will survive server restarts
    auto_delete: false //the exchange won't be deleted once the channel is closed.
*/

$ch->exchange_declare(SHOPIFY_EXCHANGE, 'topic', false, true, false);

$ch->queue_bind($mq_credentials['queuename'], SHOPIFY_EXCHANGE, $mq_credentials['routingkey']);

/*
    queue: Queue from where to get the messages
    consumer_tag: Consumer identifier
    no_local: Don't receive messages published by this consumer.
    no_ack: Tells the server if the consumer will acknowledge the messages.
    exclusive: Request exclusive consumer access, meaning only this consumer can access the queue
    nowait:
    callback: A PHP Callback
*/
$ch->basic_qos(null, 1, null);
$ch->basic_consume($mq_credentials['queuename'], $consumer_tag, false, false, false, false, 'generate_listing');

/**
 * @param \PhpAmqpLib\Channel\AMQPChannel $ch
 * @param \PhpAmqpLib\Connection\AbstractConnection $conn
 */
function shutdown($ch, $conn)
{
    $ch->close();
    $conn->close();
}

register_shutdown_function('shutdown', $ch, $conn);

// Loop as long as the channel has callbacks registered
while (count($ch->callbacks)) {
    $ch->wait();
}

/**
 * @todo logging if success/failed
 * @todo proper exception handling
 */
function generate_listing($msg) {

    $amqp_msg = json_decode($msg->body);
    $cl = $amqp_msg->f_custom_label;

    $logger = fopen("logs/".$amqp_msg->file_name,'a');

    try {

    $channel = ChannelFactory::create(4); //Amazon UK1 - UK
    $clinfo = new CustomLabelInfo($cl);
    $description = set_brand_description($cl);

    $variants = array();
    $imagesource = array();
    $skus = array();

    $variations = Variations::GetLineupLabels($clinfo->getDesignIDs());
    $units = array();

    $unit = Units::GetUnit($clinfo->getUnitID());
    $units[$unit->UnitID] = $unit;

    foreach($variations as $d_id => &$d){

        foreach($units as $unit_id => $unit){
            if(!isset($variations[$d_id]->Units)){
                $variations[$d_id]->Units = array();
            }
            $obj = clone $unit;
            $cla = explode("-",$cl);
            $cla = $cla[0];
            $obj->SKU = $cla."-".$unit->UnitLabel . "-" . $d->LineupLabel . "-" . $d->DesignLabel;
            $obj->ImgURL = Pictures::GenerateATGImageURL($obj->SKU);
            $obj->UnqID = $unit_id.$clinfo->getProductColorID().$d_id;
            $obj->VarID = $unit_id.$d_id;
            $skus[] = $obj->SKU;
            $variations[$d_id]->Units[$unit_id] = $obj;
        }
    }

    //Setup Design Names
    $design_names = $clinfo->getDesignNames($channel->language_id);
    foreach($design_names as $design){
        $design = (object)$design;
        if(isset($variations[$design->DesignID])&& empty($variations[$design->DesignID]->DesignName)){
            $variations[$design->DesignID]->DesignName = $design->Title;
        }
    }

    //Setup Prices
    $prices = Prices::GetPrices(
        $clinfo->getBrandID(),
        $clinfo->getProductColorID(),
        $channel->country_id,
        array($unit->UnitID)
    );

    $variations['Price'] = array();
    foreach($prices as $price){
        $variations['Price'][$price['UnitLabel']] = $price;
    }

    $images = Pictures::GenerateVariationListingPictureDetails($clinfo,$channel,$variations);
    $imgs = explode(";",$images);
    foreach ($imgs as $key => $img) {
    	if(empty($img)){
    		continue;
    	}
        if(!Pictures::IsATGImageURL($img)){
            throw new Exception("Image not available | ".$cl." | ".$img);
        }
        $imagesource[] = array(
            "filename" => "img".($key+1).".jpg",
            'attachment' => base64_encode(file_get_contents($img))
        );
    }

    foreach($variations as $var) {
        if(!isset($var->Units)){continue;}
        foreach($var->Units as $unit) {

            $vprice = $variations['Price'][$unit->UnitLabel]['Price'];
            $variants[] =
                array(
                    'title' => $var->DesignName,
                    'option1' => $var->DesignName,
                    'price' => $vprice,
                    'sku' => $unit->SKU,
                    'inventory_policy' => 'deny',
                    'inventory_quantity' => '9999',
                    'inventory_management' => 'shopify',
                    'taxable' => false,
                    'requires_shipping' => true
                );

            if(!Pictures::IsATGImageURL($unit->ImgURL)){
                throw new Exception("Image not available | ".$unit->SKU." | ".$unit->ImgURL);
            }
            $imagesource[] = array(
                'filename' => $unit->SKU.".jpg",
                'attachment' => base64_encode(file_get_contents($unit->ImgURL))
            );
        }
    }

    $lineup     = $clinfo->familyCode();
    $unit_id    = $clinfo->getUnitID();



    $lineup_titles  = Titles::GetLineupTitle($lineup, $channel->language_id);
    $lineup_title = ucwords(strtolower($lineup_titles[0]));
    $title = Titles::GenerateTitle($clinfo,$channel);
    $unit_title = Titles::GetUnitTitles($unit_id,$channel);


    $products = array(
        'handle' => $cl,
        'title' => $title,
        'body_html' => $description[1],
        'vendor' => 'Ecell',
        'product_type' => $description[0],
        'tags' => [
            $lineup_title,
            $description[0],
            $unit_title[0]
        ],
        'published_status' => true,
        'variants' => $variants,
        'images' => $imagesource
    );

    $baseUrl = 'https://b9a8f1d51671bebe0e5d8ff9affa7c88:2195696f4ae75c24e5289ee516936da9@headcasedesigns.myshopify.com/admin/';
    //echo 'Ecell - Licensed Products'.PHP_EOL;

    $headers = get_headers($baseUrl.'shop.json', 1);
    $tries=3;
    while($tries-- > 0 && empty($headers)){
    	$headers = get_headers($baseUrl.'shop.json', 1);
    }
    if(empty($headers)){
    	throw new Exception("Failed to get shopify headers");
    }
    $apiLimit = $headers['HTTP_X_SHOPIFY_SHOP_API_CALL_LIMIT'];
    $tries = 3;
    
    do{
    	$response = file_get_contents($baseUrl.'products/count.json'); //request from the shopify api
    }
    while(empty($response) && $tries-- > 0 );
    if(empty($response)){
    	throw new Exception("Failed to get shopify response");
    }
    $response = json_decode($response); //request from the shopify api
    $productCount = $response->count; //get the count parameter
    $pages = ceil($productCount/250); //get the amount of pages with max 250 products per page
    fwrite($logger,$cl." API Limit: ".$apiLimit.", ProductCount: ".$productCount.", Page: ".$pages.PHP_EOL);


        // 1ST API CALL
        $ch = curl_init($baseUrl.'products.json'); //set the url
        $data_string = json_encode(array('product'=>$products)); //encode the product as json
        //fwrite($logger,$cl." DataString:".$data_string.PHP_EOL);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");  //specify this as a POST
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string); //set the POST string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); //specify return value as string
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data_string))
        ); //specify that this is a JSON call
        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); //disables all verification of SSL certificates
        curl_setopt ($ch, CURLOPT_CAINFO, "C:/Server/cacert.pem");
        $server_output = curl_exec ($ch); //get server output if you wish to error handle / debug
        curl_close ($ch);

        if(strpos($server_output,"Something went wrong.") !== false) {
            //var_dump($server_output);
            throw new Exception("Oooops.. Shopify error.. ".$cl.". ServerOutput:".$server_output);
        }
        else {
            $product_output = json_decode($server_output);
            fwrite($logger,$cl." ServerOutput:".$server_output.PHP_EOL);
        }

        if(!empty($server_output) && !empty($product_output)) {
            $variantids = array();
            foreach($product_output->product->variants as $vid => $variant){
                $image_id = get_image_id($variant, $product_output->product->images);

                $variantids[] =
                    array(
                        'id'=>$variant->id,
                        'product_id' =>$variant->product_id,
                        'image_id'=> $image_id
                    );
            }
            $product_update = array(
                'id' => $product_output->product->id,
                'variants' => $variantids
            );

            //2nd API CALL
            $ch2 = curl_init($baseUrl.'products/'.$product_output->product->id.'.json');
            $data_update = json_encode(array("product"=>$product_update));
            curl_setopt($ch2, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch2, CURLOPT_POSTFIELDS, $data_update);
            curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch2, CURLOPT_VERBOSE, true);
            curl_setopt($ch2, CURLOPT_HTTPHEADER, array(
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($data_update))
            );
            curl_setopt ($ch2, CURLOPT_CAINFO, "C:/Server/cacert.pem");
            $server_output_update = curl_exec ($ch2);

            fwrite($logger,$cl." UpdateOutput".$server_output_update.PHP_EOL);
            curl_close ($ch2); //close the connection
        }
        else {
            throw new Exception("Failed to upload ".$cl.", ServerOutput:".$server_output.", ProductOutput:".$product_output);
        }
    }
    catch(Exception $e) {
        $l = fopen("shopify_exception_".$amqp_msg->file_name,'a');
        $amqp_msg->date = date("Y-m-d H:i:s");
        $amqp_msg->error = $e->getMessage();
        $amqp_msg->trace = $e->getTraceAsString();
        if(flock($l,LOCK_EX)){
            fputcsv($l,(array)$amqp_msg);
        }
        fclose($l);

    }
    $msg->delivery_info['channel']->basic_ack($msg->delivery_info['delivery_tag']);
}

function get_image_id($variant,$images){

    foreach($images as $image){
        if(strpos($image->src,$variant->sku) !== false){
            return $image->id;
        }
    }
}