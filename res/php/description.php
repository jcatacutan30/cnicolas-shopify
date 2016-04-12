<?php

function set_brand_description($cl) {
    
    $casetypelist = array (
        "Hard Back Case"=>"BC",
        "Hybrid Case"=>"HY",
        "Soft Gel Case"=>"TP",
        "Replacement Battery Cover"=>"RB",
        "Aluminium Bumper Slider Case"=>"11",
        
        "Leather Book Wallet Case Cover"=>"LB",
        "Liquid Glitter Case Cover"=>"06"
    );
    
    $clinfo = new CustomLabelInfo($cl);         
    $ctype = $clinfo->productCode();
    $brandlabel = strtoupper($clinfo->brandName());
    
    switch($brandlabel) {
        case "SBS":
            $brand = "Official Support British Soldiers merchandise";
            break;
        
        case "1D":
            $brand = "Official licensed One Direction product";
            break;
        
        case "LFC":
            $brand = "Official licensed Liverpool Football Club product";
            break;
        
        case "BT":
            $brand = "Official licensed Been Trill product";
            break;
        
        case "CSP":
            $brand = "Official licensed Cosmopolitan product";
            break;
        
        case "AG":
            $brand = "Official licensed Andi GreyScale product";
            break;
        
        case "5SOS":
            $brand = "Official 5 Seconds of Summer product";
            break;
        
        case "BR":
            $brand = "Official Brandalised product";
            break;
        
        case "MC":
            $brand = "Official Manchester City Football Club product";
            break;
        
        case "FK":
            $brand = "Official Frida Kahlo product";
            break;
        
        case "AS":
            $brand = "Official Anne Stokes product";
            break;
        
        case "GB":
            $brand = "Official Team GB product";
            break;
        
        case "TWD":   
            $brand = "Official AMC’s The Walking Dead product";      
            break;
        
        case "BVJB":
            $brand = "Official Justin Bieber product";
            break;
        
        case "BIOW":            
            $brand = "Official Bioworkz product";
            break;
        
        case "WMIN":
            $brand = "Official City of Westminster product";
            break;
        
        case "NUFC":
            $brand = "Official Newcastle United Football Club product";
            break;
        
        case "TVB":
            $brand = "Official TVBOY product";
            break;
        
        case "EMOJ":
            $brand = "Official Emoji product";
            break; 
        
        case "GT":
            $brand = "Official HBO's Game of Thrones product";
        
        default:
            $brand = "Official Head Case Designs product";
    }
    
    switch($ctype) {
        case "BC":
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Stylish, scratch resistant, high resolution printed graphics</span></li>"
                    . "<li><span style='line-height: 1.5;'>Hard-Shell Polycarbonate Material protects from scratches, drops, and dust</span></li>"
                    . "<li><span style='line-height: 1.5;'>Slim, lightweight construction easily slides in and out of pockets</span></li>"
                    . "<li><span style='line-height: 1.5;'>Raised front edge helps protect against screen scrapes if you place your mobile device facedown</span></li>"
                    . "<li><span style='line-height: 1.5;'>Full access to all device ports and features</span></li>"
                    . "<li><span style='line-height: 1.5;'>One-piece construction locks in protection with a single snap</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "TP":
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Stylish, scratch resistant, high resolution printed graphics</span></li>"
                    . "<li><span style='line-height: 1.5;'>Durable soft gel material provides lightweight, cushioned protection from impact, scratches, and dust</span></li>"
                    . "<li><span style='line-height: 1.5;'>Raised front edges helps protect against screen scrapes if you place your mobile device facedown</span></li>"
                    . "<li><span style='line-height: 1.5;'>Provides a comfortable grip that won’t slip</span></li>"
                    . "<li><span style='line-height: 1.5;'>Sleek soft shell fits like a glove and easily slides in and out of pockets</span></li>"
                    . "<li><span style='line-height: 1.5;'>Full access to all device ports and features</span></li>"
                    . "<li><span style='line-height: 1.5;'>Easy Fit, form fitting installation to wrap your device in all over protection</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "HY":
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Stylish and attractive print</span></li>"
                    . "<li><span style='line-height: 1.5;'>Durable rubber gel body</span></li>"
                    . "<li><span style='line-height: 1.5;'>Polycarbonate back plate</span></li>"
                    . "<li><span style='line-height: 1.5;'>Provides ultimate grip</span></li>"
                    . "<li><span style='line-height: 1.5;'>Protection against back scratches</span></li>"
                    . "<li><span style='line-height: 1.5;'>Simple and easy installation</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "RB":
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Stylish and attractive print</span></li>"
                    . "<li><span style='line-height: 1.5;'>Hard-shell polycarbonate material</span></li>"
                    . "<li><span style='line-height: 1.5;'>Ultra-thin and lightweight</span></li>"
                    . "<li><span style='line-height: 1.5;'>Simple snap-on installation</span></li>"
                    . "<li><span style='line-height: 1.5;'>Ideal replacement part</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "11":
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Premium aluminium diamond cut frame</span></li>"
                    . "<li><span style='line-height: 1.5;'>Swappable polycarbonate back plate</span></li>"
                    . "<li><span style='line-height: 1.5;'>Stylish and attractive print</span></li>"
                    . "<li><span style='line-height: 1.5;'>Surround raised rim bumper frame</span></li>"
                    . "<li><span style='line-height: 1.5;'>Tactile responsive buttons and full access to device ports</span></li>"
                    . "<li><span style='line-height: 1.5;'>Easy installation and removal</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "LB":
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Handcrafted leather construction</span></li>"
                    . "<li><span style='line-height: 1.5;'>Multiple card slots for ID or credit cards</span></li>"
                    . "<li><span style='line-height: 1.5;'>Multi-view stand. Ideal for watching movies</span></li>"
                    . "<li><span style='line-height: 1.5;'>Magnetic closure system</span></li>"
                    . "<li><span style='line-height: 1.5;'>Full access to all ports and speakers</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

    }
    
    
    return array($casetype,$desc);
    
}