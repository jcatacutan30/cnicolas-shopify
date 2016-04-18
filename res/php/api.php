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

                $cls= explode("\n",trim($row[0]));
                generate_listing($cls);
                //break;
            }
        }
        
        else {
            echo 'n/a';
        }
    }
    
    
    /* ===================== ===================== FUNCTIONS ===================== ===================== */
    
    function generate_listing($cls) {
        $brand = filter_input(INPUT_POST, 'select-brand');
                
        $customlabels = array();
        $channel = ChannelFactory::create(4); //Amazon UK1 - UK
        
        
        foreach($cls as $cl) {
            
            $customlabels[] = $cl;
            $clinfo = new CustomLabelInfo($cl);
            $description = set_brand_description($cl);
            
            $variants = array();
            $imagesource = array();
            $skus = array();
            
            $variations = Variations::GetLineupLabels($clinfo->getDesignIDs());
            $units = array();

            $unit = Units::GetUnit($clinfo->getUnitID());
            $units[$unit->UnitID] = $unit;
            
            $skus = array();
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


            $language = Languages::GetLanguage($channel->language_id);

            $images = Pictures::GenerateVariationListingPictureDetails(
                    $clinfo->getMainUnitLabel(),
                    null,
                    $variations,
                    $clinfo->brandName(),
                    $clinfo->getProductType(),
                    $clinfo->productColor(),
                    $clinfo->getStaticUnitLabel(),
                    $language->Code,
                    $clinfo->getUnitTypeID(),
                    $cl
            );
            
            $imgs = explode(";",$images);   
            foreach ($imgs as $key => $img) {
                $imagesource[] = array(
                    'src' => $img
                    );
            }
            $fpcount = count($imgs);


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

                    $imagesource[] = array(
                            'src' => $unit->ImgURL
                        );
                }
            }

            $lineup     = $clinfo->familyCode();
            $unit_id    = $clinfo->getUnitID();
            
            try {

                $lineup_titles  = Titles::GetLineupTitle($lineup, $channel->language_id);
                $lineup_title = ucwords(strtolower($lineup_titles[0]));
                $title = Titles::GenerateTitle($clinfo,$channel);
                $unit_title = Titles::GetUnitTitles($unit_id,$channel);
                
                
            }
            catch(Exception $e) {
                echo $e->getMessage();
            }
            
            // -------------------------
            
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
            
//            echo "<hr> <pre style='background-color:#ccc;'";
//            var_dump($products);
//            echo "</pre>";
            
            
            //require_once 'api_call.php';  ------------------------------------

            echo exec('curl -k -s https://URL');
            
            if($brand == 1) {
                //$baseUrl = 'https://b9a8f1d51671bebe0e5d8ff9affa7c88:2195696f4ae75c24e5289ee516936da9@headcasedesigns.myshopify.com/admin/';
                echo 'Head Case Designs';
            }
            else {
                $baseUrl = 'https://b9a8f1d51671bebe0e5d8ff9affa7c88:2195696f4ae75c24e5289ee516936da9@headcasedesigns.myshopify.com/admin/';
                echo 'Ecell - Licensed Products';
            }
            
            $headers = get_headers($baseUrl.'shop.json', 1);
            $apiLimit = $headers['HTTP_X_SHOPIFY_SHOP_API_CALL_LIMIT'];
            $response = json_decode(file_get_contents($baseUrl.'products/count.json')); //request from the shopify api
            $productCount = $response->count; //get the count parameter
            $pages = ceil($productCount/250); //get the amount of pages with max 250 products per page
            var_dump($apiLimit,$productCount,$pages);

           try {
                $ch = curl_init($baseUrl.'products.json'); //set the url
                $data_string = json_encode(array('product'=>$products)); //encode the product as json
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
                
                if(strpos($server_output,"Something went wrong.") !== false) {
                    var_dump($server_output);
                    die("Oooops.. Shopify error."); 
                }
                else {
                    $product_output = json_decode($server_output);
                    var_dump($server_output,$product_output);
                }
            $variantids = array();
            foreach($product_output->product->variants as $vid => $variant){
                $variantids[] = 
                        array(
                            'id'=>$variant->id, 
                            'product_id' =>$variant->product_id,
                            'image_id'=> $product_output->product->images[$vid+$fpcount]->id
                    );
            }
            $product_update = array(
                'id' => $product_output->product->id,
                'variants' => $variantids
            );

            //var_dump($product_update,json_encode(array('product'=>$product_update)));
            curl_close ($ch); //close the connection

            // --------------------------------------------------------------------------

            $ch2 = curl_init($baseUrl.'products/'.$product_output->product->id.'.json');
            //echo $baseUrl.'products/'.$product_output->product->id.'.json'."<br/>";
            $data_update = json_encode(array('product'=>$product_update));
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

                var_dump($server_output_update);
                curl_close ($ch2); //close the connection
                echo "<hr>";

            }
            catch(Exception $e) {
                trigger_error(sprintf(
                'Curl failed with error #%d: %s',
                $e->getCode(), $e->getMessage()),
                E_USER_ERROR);
            }//*/

            
        }
   
    }
    