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

    $txt = $argv[1];
    $file = fopen($txt,'r');

    if(is_resource($file)) {
        while($row = fgetcsv($file)) {
            if($row[0] == 'f_custom_label' || $row[0] == 'Custom Label'){
                continue;
            }
            generate_listing($row[0],$txt);
        }
    }
    else {
        echo 'N/A'.PHP_EOL;
    }

    /* ========================================== FUNCTIONS ========================================== */

    function generate_listing($cl,$txt) {

        $logger = fopen("logs/".$txt,'a');
        $dbase = new PDO_Database("live","cfxb2b_db");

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

            $images = Pictures::GenerateVariationListingPictureDetails($clinfo,$channel,$variations);
            $imgs = explode(";",$images);
            foreach ($imgs as $key => $img) {
                if(empty($img)){
                    continue;
                }
                if(!Pictures::IsATGImageURL($img)){
                    echo "Image not available | ".$cl." | ".$img.PHP_EOL;
                    return false;
                }
                $imagesource[] = array(
                    "filename" => "img".($key+1).".jpg",
                    'attachment' => base64_encode(file_get_contents($img))
                );
            }

            foreach($variations as $var) {
                if(!isset($var->Units)){continue;}
                foreach($var->Units as $unit) {
                    $child_cl = new CustomLabelInfo($unit->SKU);
                    $vprice = Prices::GetPrice($child_cl,$channel);
                    $variants[] =
                        array(
                            'title' => $var->DesignName,
                            'option1' => $var->DesignName,
                            'price' => $vprice ->Price,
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
            $headers = get_headers($baseUrl.'shop.json', 1);
            $tries = 3;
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
            $response = json_decode(file_get_contents($baseUrl.'products/count.json')); 
            $productCount = $response->count;
            $pages = ceil($productCount/250);
            fwrite($logger,$cl." API Limit: ".$apiLimit.", ProductCount: ".$productCount.", Page: ".$pages.PHP_EOL);

                // 1ST API CALL
                $ch = curl_init($baseUrl.'products.json');
                $data_string = json_encode(array('product'=>$products));
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($data_string))
                );

                curl_setopt ($ch, CURLOPT_CAINFO, "C:/Server/cacert.pem");
                $server_output = curl_exec ($ch);
                curl_close ($ch);

                if(strpos($server_output,"Something went wrong.") !== false) {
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
                    curl_close ($ch2);

                    //insert product details to dbase
                    $sql = "INSERT INTO shopify_listings
                            (ProductID,Handle,Title,DateInserted)
                            VALUES (:productid,:handle,:title,NOW())";

                    if($prep = $dbase->prepare($sql)) {
                        $productid = $product_output->product->id;
                        $handle = $cl;
                        $prodtitle = $title;

                        $prep->bindParam(":productid", $productid, PDO::PARAM_INT);
                        $prep->bindParam(":handle", $handle, PDO::PARAM_INT);
                        $prep->bindParam(":title", $prodtitle, PDO::PARAM_INT);

                        if($prep->execute()) {
                            echo "Item successfully inserted to DB!".PHP_EOL;
                            $prep->closeCursor();
                        }
                        else {
                            throw new Exception("Failed to insert {$handle} in the database!", $code, $previous);
                        }
                    }

                }
                else {
                    throw new Exception("Failed to upload ".$cl.", ServerOutput:".$server_output.", ProductOutput:".$product_output);
                }
            }
            catch(Exception $e) {
                $l = fopen("shopify_exception_".$txt,'a');
                if(flock($l,LOCK_EX)){
                    fputcsv($l,array(
                        date("Y-m-d H:i:s"),
                        $cl,
                        json_encode($e->getMessage()),
                        json_encode($e->getTraceAsString())
                        )
                    );
                }
                fclose($l);
            }
            $dbase = null;
    }

    function get_image_id($variant,$images){
        foreach($images as $image){
            if(strpos($image->src,$variant->sku) !== false){
                return $image->id;
            }
        }
    }