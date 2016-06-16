<?php
    $h = fopen("shopify_listings.csv","w");

    $baseUrl = 'https://b9a8f1d51671bebe0e5d8ff9affa7c88:2195696f4ae75c24e5289ee516936da9@headcasedesigns.myshopify.com/admin/';

    $response = json_decode(file_get_contents($baseUrl.'products/count.json')); //request it from the shopify api
    $productCount = $response->count; //get the count parameter
    $pages = ceil($productCount/250); //get the amount of pages with max 250 products per page

    //Now we can easily loop through them:
    $current_page = 1;
    while ($current_page <= $pages) {
        $response = json_decode(file_get_contents($baseUrl.'products.json?fields=id,handle,title&limit=250&page='.$current_page));
        foreach ($response->products as $product) {
            var_dump($product);
            fputcsv($h, (array)$product);
        }
        $current_page++;
    }
