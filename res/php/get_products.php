<?php

    $file = fopen("shopify_listings.csv","w");
    $baseUrl = 'https://b9a8f1d51671bebe0e5d8ff9affa7c88:2195696f4ae75c24e5289ee516936da9@headcasedesigns.myshopify.com/admin/';

    if(empty($argv[1])){
        die("Choose from 1 and 2:\n[1] Get all products\n[2] Get products' variants");
    }
    
    if ($argv[1] == 1) { //Get all products
        
        $response = json_decode(file_get_contents($baseUrl.'products/count.json')); //request it from the shopify api
        $productCount = $response->count; //get the count parameter
        $pages = ceil($productCount/250); //get the amount of pages with max 250 products per page

        $current_page = 1;
        while ($current_page <= $pages) {
            $response = json_decode(file_get_contents($baseUrl.'products.json?fields=id,handle,title&limit=250&page='.$current_page));
            foreach ($response->products as $product) {
                var_dump($product);
                fputcsv($file, (array)$product);
            }
            $current_page++;
        }
        
    }
    
    elseif ($argv[1] ==2) { //Get products' variants
        
        $file = fopen($csv,'r');

        if(is_resource($file)) {
            
            while($row = fgetcsv($file)) {
                if($row[0] == 'ProductID') {
                    continue;
                }
                getProductVariants($row);
            }
        }
        else {
            echo 'n/a'.PHP_EOL;
        }
    
    }
    
    else {
        echo "Note: Choose from 1 and 2 only.".PHP_EOL;
    }
    
    
    function getProductVariants($row) {
        
        $productid = $row[0];
        $ch = curl_init($baseUrl."products/{$productid}/variants.json?fields=id,sku,title"); //https://headcasedesigns.myshopify.com/admin/products/7149621703/variants.xml?fields=id,sku,title
        
    }

    