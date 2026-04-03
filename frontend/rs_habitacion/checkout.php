<?php

require __DIR__ . "/vendor/autoload.php";

$stripe_secret_key = getenv('STRIPE_SECRET_KEY');
\Stripe\Stripe::setApiKey($stripe_secret_key);

$checkut_session = \Stripe\Checkout\Session::create([
    
    "mode"=> "payment",
    "success_url" => "http://localhost:3000/frontend/success.php",
    "cancel_url"=>"http://localhost/index.php",
    "locale"=>"es",
    "line_items"=>[
        [
            "quantity"=>1,
            "price_data" =>[
                "currency"=> "usd",
                "unit_amount"=> 5000,
                "product_data" => [
                    "name" => "Monto"
                ]
            ]
        ]
    ]
                ]);

                http_response_code(303);
                header("Location:" .$checkut_session->url);
   
    
            

?>
