<?php

function set_brand_description($cl) {

    $casetypelist = array (
        "Hard Back Case"=>"BC",
        "Hybrid Case"=>"HY",
        "Soft Gel Case"=>"TP",
        "Replacement Battery Cover"=>"RB",
        "Aluminium Bumper Slider Case"=>"11",
        "Leather Book Wallet Case Cover"=>"LB",

        "Liquid Glitter Case Cover"=>"06",
        "Leather Back Case Cover"=>"08",
        "Synthetic Leather Strap"=>"34",
        "Wooden Back Case Cover"=>"10",
        "Sports Armband Case Cover"=>"29",
        "Leather Textured Wallet Case Cover"=>"41",
        "Premium Leather Wallet Case Cover"=>"42",
        "Leather Pouch Case"=>"44",
        "Leather Wallet Pouch Case"=>"45",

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
            break;

        case "OB":
            $brand = "Official Orphan Black product";
            break;

        case "ACDC":
            $brand = "Official AC/DC product";
            break;

        case "BVGUN":
            $brand = "Official Guns N' Roses product";
            break;

        case "BVQUEE":
            $brand = "Official Queen product";
            break;

        case "BVRS":
            $brand = "Official The Rolling Stones product";
            break;

        case "BVRIT":
            $brand = "Official Rita Ora product";
            break;

        case "MSTR":
            $brand = "Official Monika Strigel product";
            break;

        case "AMYS":
            $brand = "Official Amy Sia product";
            break;

        case "ANGC":
            $brand = "Official Angelo Cerantola product";
            break;

        case "ARTP":
            $brand = "Official ArtPopTart product";
            break;

        case "CSCH":
            $brand = "Official Carrie Schmitt product";
            break;

        case "DAWG":
            $brand = "Official DawgArt product";
            break;

        case "DEAN":
            $brand = "Official Dean Russo product";
            break;

        case "GRAH":
            $brand = "Official Graham Bradshaw product";
            break;

        case "MARC":
            $brand = "Official Marc Allante product";
            break;

        case "MASH":
            $brand = "Official Mark Ashkenazi product";
            break;

        case "MFEU":
            $brand = "Official Micklyn Le Feuvre product";
            break;

        case "NATW":
            $brand = "Official Natasha Wescoat product";
            break;

        case "NTHO":
            $brand = "Official Nene Thomas product";
            break;

        case "PFUE":
            $brand = "Official Paul Fuentes product";
            break;

        case "SFEN":
            $brand = "Official Selina Fenech product";
            break;

        case "SHANM":
            $brand = "Official Shannon Maer product";
            break;

        case "SLAW":
            $brand = "Official Stephanie Law product";
            break;

        case "THOB":
            $brand = "Official Thomas Barbey product";
            break;

        case "TFON":
            $brand = "Official Tobe Fonseca product";
            break;

        case "TRAC":
            $brand = "Official Tracie Andrews product";
            break;

        case "BVMONP":
            $brand = "Official Monty Python product";
            break;

        case "BVRAM":
            $brand = "Official Ramones product";
            break;

        case "BVCBO":
            $brand = "Official Catfish and the Bottlemen product";
            break;

        case "STREK":
            $brand = "Official Star Trek product";
            break;

        case "BVRUN":
            $brand = "Official Run-D.M.C. product";
            break;

        case "BVARI":
            $brand = "Official Ariana Grande product";
            break;

        case "NFL":
            $brand = "Official National Football League product";
            break;

        case "JLEN":
            $brand = "Official John Lennon product";
            break;

        case "BVGD":
            $brand = "Official Green Day product";
            break;

        case "BVSK":
            $brand = "Official Slipknot product";
            break;

        case "BVTJ":
            $brand = "Official The Jam product";
            break;

        case "BVBH":
            $brand = "Official Bring Me the Horizon product";
            break;
		
		case "AMYS":
            $brand = "Official Amy Sia product";
            break;
		
		case "BVBB":
            $brand = "Official The Beach Boys product";
            break;		
			
		case "MFEU":
            $brand = "Official Micklyn Le Feuvre product";
            break;		
		
		case "PFUE":
            $brand = "Official Paul Fuentes product";
            break;	

		case "DDRE":
            $brand = "Official Demian Dressler product";
            break;	
			
		case "MHRI":
            $brand = "Official Magdalena Hristova product";
            break;			
			
		case "FBOD":
            $brand = "Official Florent Bodart product";
            break;	
			
		case "OJST":
            $brand = "Official Olivia Joy St. Claire product";
            break;	
					
		case "JMIS":
            $brand = "Official Julien Missaire product";
            break;						
				
		case "STWA":
            $brand = "Official Steve Wade product";
            break;	
					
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

        case "11": //Alubumper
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

        case "06": //Glitter
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Stylish, scratch resistant, high resolution printed graphics</span></li>"
                    . "<li><span style='line-height: 1.5;'>Vibrant flowing liquid glitter</span></li>"
                    . "<li><span style='line-height: 1.5;'>Hard-shell polycarbonate material protects from scuffs, bumps and dust</span></li>"
                    . "<li><span style='line-height: 1.5;'>Slim, lightweight construction easily slides in and out of pockets</span></li>"
                    . "<li><span style='line-height: 1.5;'>Raised front edge helps protect against screen scrapes when mobile device is placed facedown</span></li>"
                    . "<li><span style='line-height: 1.5;'>Full access to all device ports, controls and speakers</span></li>"
                    . "<li><span style='line-height: 1.5;'>One-piece construction locks in protection with a single snap</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "08": //Leather Back
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Slim lightweight/leather finish</span></li>"
                    . "<li><span style='line-height: 1.5;'>Smooth microfibre inner lining </span></li>"
                    . "<li><span style='line-height: 1.5;'>Outlined buttons and full access to device ports</span></li>"
                    . "<li><span style='line-height: 1.5;'>Raised front edge helps protect against screen scrapes if you place your device facedown</span></li>"
                    . "<li><span style='line-height: 1.5;'>Snug fit simple installation and removal</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "34": //Watch Strap
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>High-performance & durable synthetic leather </span></li>"
                    . "<li><span style='line-height: 1.5;'>Comfortable fit</span></li>"
                    . "<li><span style='line-height: 1.5;'>Stainless steel buckle</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "10": //Wood
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>100% real wood rear panel</span></li>"
                    . "<li><span style='line-height: 1.5;'>Durable polycarbonate & TPU case base materials</span></li>"
                    . "<li><span style='line-height: 1.5;'>Precise cut outs for ports and controls</span></li>"
                    . "<li><span style='line-height: 1.5;'>Full access to device ports</span></li>"
                    . "<li><span style='line-height: 1.5;'>Single snap installation</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "29": //Armband
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Touch-sensitive screen cover delivers sweat-proof protection (full access to screen)</span></li>"
                    . "<li><span style='line-height: 1.5;'>Reflective trim for safety at nighttime</span></li>"
                    . "<li><span style='line-height: 1.5;'>2-way stretchable Velcro strap for maximum size range and comfort</span></li>"
                    . "<li><span style='line-height: 1.5;'>Washable, lightweight neoprene material</span></li>"
                    . "<li><span style='line-height: 1.5;'>Utility Pouch for valuables</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "41": //Leather textured wallet
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Handcrafted leather construction</span></li>"
                    . "<li><span style='line-height: 1.5;'>Diamond textured style leather inlay </span></li>"
                    . "<li><span style='line-height: 1.5;'>Two credit cards slots</span></li>"
                    . "<li><span style='line-height: 1.5;'>Multi-view stand. Ideal for watching movies</span></li>"
                    . "<li><span style='line-height: 1.5;'>Magnetic closure system</span></li>"
                    . "<li><span style='line-height: 1.5;'>Full access to all ports and speakers</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "42": //Premium Leather
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Handcrafted premium leather construction</span></li>"
                    . "<li><span style='line-height: 1.5;'>Multiple slots for credit cards, ID and cash</span></li>"
                    . "<li><span style='line-height: 1.5;'>Multi-view stand. Ideal for watching movies</span></li>"
                    . "<li><span style='line-height: 1.5;'>Magnetic closure system</span></li>"
                    . "<li><span style='line-height: 1.5;'>Full access to all ports and speakers</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "44": //Leather Pouch
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Hi-resolution with brilliant colour reproduction</span></li>"
                    . "<li><span style='line-height: 1.5;'>UV cured, high scratch resistant print</span></li>"
                    . "<li><span style='line-height: 1.5;'>Magnetic closing strap</span></li>"
                    . "<li><span style='line-height: 1.5;'>Sleek, slim and minimalistic</span></li>"
                    . "<li><span style='line-height: 1.5;'>Handcrafted leather finish</span></li>"
                    . "<li><span style='line-height: 1.5;'>Elastic strap for easy phone removal</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;

        case "45": //Leather Wallet Pouch
            $casetype = array_search($ctype,$casetypelist);
            $desc = "<div style='padding-left: 30px;'>"
                    . "<ul>"
                    . "<li><span style='line-height: 1.5;'>{$brand}</span></li>"
                    . "<li><span style='line-height: 1.5;'>Hi-resolution with brilliant colour reproduction</span></li>"
                    . "<li><span style='line-height: 1.5;'>UV cured, high scratch resistant print</span></li>"
                    . "<li><span style='line-height: 1.5;'>Sleek, slim and minimalistic</span></li>"
                    . "<li><span style='line-height: 1.5;'>Elastic strap for easy phone removal</span></li>"
                    . "<li><span style='line-height: 1.5;'>Multiple card slots for ID or credit cards</span></li>"
                    . "<li><span style='line-height: 1.5;'>Handcrafted leather finish</span></li>"
                    . "</ul>"
                    . "</div>"
                    . "<ul><ul></ul></ul>";
            break;
    }

    return array($casetype,$desc);
}