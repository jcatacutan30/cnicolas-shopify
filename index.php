<!DOCTYPE html>
<html>
    
<head>
    <title>shopify api</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!--    <link rel="icon" href="includes/icon.png"/>
    <link rel="stylesheet" type="text/css" href="includes/css/bootstrap-theme.css" />
    <link rel="stylesheet" type="text/css" href="includes/css/font-awesome.css" />-->
    <link rel="stylesheet" type="text/css" href="res/css/style.css" />
    <!--<link rel="stylesheet" type="text/css" href="includes/css/dataTables.bootstrap.css" />-->
</head>

<body>
    
    <form id="" class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
        Choose Brand : 
        <select name="select-brand">
            <option> - Select - </option>
            <option value="1">Headcase Designs</option>
            <option value="2">Ecell - Licensed Products</option>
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
