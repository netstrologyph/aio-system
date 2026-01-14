<?php
    include("./config.php");
    $token = $_POST["stripeToken"];
    $contact_name = $_POST["c_name"];
    $token_card_type = $_POST["stripeTokenType"];
    $phone           = $_POST["phone"];
    $email           = $_POST["stripeEmail"];
    $address         = $_POST["address"];
    $amount          = $_POST["amount"]; 
    $desc            = $_POST["product_name"];
    $charge = \Stripe\Charge::create([
      "amount" => str_replace(",","",$amount) * 100,
      "currency" => 'USD',
      "description"=>$desc,
      "source"=> $token,
    ]);

    //start: save to database for admin reporting
    //end
    
    if($charge){
      header("Location: ./?page=br__billing&action=success&id=".$_REQUEST["id"]."&order_number=".$_REQUEST['order_number']);
    }
?>