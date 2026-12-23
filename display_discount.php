<?php
    // get the data from the form
    $product_description = $_POST['product_description'];
    $list_price = $_POST['list_price'];
    $discount_percent = $_POST['discount_percent'];

    // validate data
    if (empty($product_description)) {
        $error_message = 'Product description is a required field.';
    } else if (empty($list_price)) {
        $error_message = 'List price is a required field.';
    } else if (!is_numeric($list_price)) {
        $error_message = 'List price must be a valid number.';
    } else if ($list_price <= 0) {
        $error_message = 'List price must be greater than 0.';
    } else if (empty($discount_percent)) {
        $error_message = 'Discount percent is a required field.';
    } else if (!is_numeric($discount_percent)) {
        $error_message = 'Discount percent must be a valid number.';
    } else if ($discount_percent <= 0) {
        $error_message = 'Discount percent must be greater than 0.';
    }
    
    // if an error message exists, go to the index page
    if ($error_message != '') {
        include('index.php');
        exit();
    }

    // calculate the discount
    $discount = $list_price * $discount_percent * .01;
    $discount_price = $list_price - $discount;

    // calculate the sales tax
    $sales_tax_percent = 8;
    $sales_tax = $discount_price * $sales_tax_percent * .01;

    // apply currency formatting to the dollar and percent amounts
    $list_price_formatted = "$".number_format($list_price, 2);
    $discount_percent_formatted = $discount_percent."%";
    $discount_formatted = "$".number_format($discount, 2);
    $discount_price_formatted = "$".number_format($discount_price, 2);            
    $sales_tax_percent_formatted = $sales_tax_percent."%";
    $sales_tax_formatted = "$".number_format($sales_tax, 2);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Product Discount Calculator</title>
    <link rel="stylesheet" type="text/css" href="main.css" />
</head>
<body>
    <div id="content">
        <h1>Product Discount Calculator</h1>

        <label>Product Description:</label>
        <span><?php echo $product_description; ?></span><br />

        <label>List Price:</label>
        <span><?php echo $list_price_formatted; ?></span><br />

        <label>Standard Discount:</label>
        <span><?php echo $discount_percent_formatted; ?></span><br />

        <label>Discount Amount:</label>
        <span><?php echo $discount_formatted; ?></span><br />

        <label>Discount Price:</label>
        <span><?php echo $discount_price_formatted; ?></span><br />

        <br />

        <label>Sales Tax Rate:</label>
        <span><?php echo $sales_tax_percent_formatted; ?></span><br />

        <label>Sales Tax Amount:</label>
        <span><?php echo $sales_tax_formatted; ?></span>

    </div>
</body>
</html>
