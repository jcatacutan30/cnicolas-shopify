<?php
/**
 * Created by PhpStorm.
 * User: c.vital
 * Date: 5/4/2016
 * Time: 3:57 PM
 */
$required_classes = array(
    "headcasecustomlabel",
    "customlabelinfo",
    "pdo_database",
    "itemspecifics",
    "unitvariations",
    "units",
    "variations",
    "channelfactory",
    "channel",
    "pictures",
    "quantities",
    "barcodes",
    "prices",
    "settings",
    "brands",
    "ebaylisting",
    "languages",
    "utilities",
    "accounts",
    "countries",
    "imageurl",
    "titles",
    "filtering",
    "copyrightsdisclaimers",
    "descriptionlistingdata",
    "ebaydescription",
);

foreach($required_classes as $geon_class){
    require_once('C:/Server/htdocs/geon/res/classes/'.$geon_class.".class.php");
}