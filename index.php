<!DOCTYPE html>
<html>
    
<head>
    <title>Shopify API</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!--    <link rel="icon" href="includes/icon.png"/>
    <link rel="stylesheet" type="text/css" href="includes/css/bootstrap-theme.css" />
    <link rel="stylesheet" type="text/css" href="includes/css/font-awesome.css" />-->
    <link rel="stylesheet" type="text/css" href="res/css/style.css" />
    <!--<link rel="stylesheet" type="text/css" href="includes/css/dataTables.bootstrap.css" />-->
</head>

<body>
    <?php $brands_sel = array(
    'SBS - Support British Soldiers Official'=>'sbs',
    '1D - One Direction'=>'1d',
    'LFC - Liverpool Football Club'=>'lfc',
    'BT - Been Trill'=>'bt',
    'CSP - Cosmopolitan'=>'csp',
    /*'One Direction Custom'=>'1d',
    'One Direction Custom Christmas'=>'1d',
    'Liverpool Football Club Custom'=>'lfc',*/
    'AG - Andi GreyScale'=>'ag',
    '5SOS - 5 Seconds of Summer'=>'5sos',
    'BR - Brandalised'=>'br',
    'MCFC - Manchester City Football Club'=>'mc',
    'FK - Frida Kahlo'=>'fk',
    'AS - Anne Stokes'=>'as',
    'GB - Team GB'=>'gb',
    'GT - HBO Game of Thrones'=>'gt',
    'TWD - The Walking Dead'=>'twd',
    'NUFC - Newcastle United Football Club'=>'nufc',
    'BVJB - Bravado Justin Bieber'=>'bvjb',
    'BIOW - Bioworkz'=>'biow',
    'WMIN - Westminster City Council'=>'wmin',
    'AC/DC'=>'acdc',
    'Orphan Black'=>'ob',
    'EMOJ - Emoji'=>'emoj',
    'TV Boy'=>'tvb',
    'Nene Thomas'=>'ntho',
    'Bravado Rita Ora'=>'bvrit',
    'Selina Fenech'=>'sfen',
    'ArtPopTart'=>'artp',
    'Dean Russo'=>'dean',
    'Bravado Ariana Grande'=>'bvari',
    'Bravado The Rolling Stones'=>'bvrs',
    'Bravado Guns \'N Roses'=>'bvguns',
    'Carrie Schmitt'=>'csch',
    'Angelo Cerantola'=>'angc',
    'Marc Allante'=>'marc',
    'Thomas Barbey'=>'thob',
    'DawgArt'=>'dawg',
    'Natasha Wescoat'=>'natw',
    ); ?>
    <form id="" class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
        Choose Brand : 
        <select name="select-brand">
            <option> - Select - </option>
            <?php
            foreach($brands_sel as $brand_name => $brand_key){
                echo "<option value='$brand_key'>$brand_name</option>";
            }
            ?>
        </select><br/>

        <label for="" class="col-sm-2 control-label">Upload File :</label>
        <input type="file" id="file"  name="file" class="form-control" required/><br/>
        <button type="submit" name="btn-uploadfile" class="btn btn-default"> UPLOAD</button>
    </form>
    <br/><hr><br/>
    
    <?php require_once 'res/php/api.php';?>
    
</body>

<!--    <script type="text/javascript" src="includes/js/jquery-1.10.2.min.js"></script>
    <script type="text/javascript" src="includes/js/jquery-ui-1.10.3.custom.js"></script>
    <script type="text/javascript" src="includes/js/bootstrap.js"></script> 
    <script type="text/javascript" src="includes/js/jquery.dataTables.js"></script> 
    <script type="text/javascript" src="includes/js/dataTables.bootstrap.js"></script> 
    
    <script>
        $(document).ready(function() {

            
        });
    </script> -->
    
</html>    
