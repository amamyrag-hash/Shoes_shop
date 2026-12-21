<?php

return[
    'discount'=>[
        'driver'=>env("SHOESHUB_DISCOUNR_DRIVER", "percentage"),
        'percenage'=>[
            'percent'=>(int) env("SHOESHUB_DISCOUNT_PERCENTAGE_PERCENT", 10 )
        ],
        "fixed"=>[
            "amount"=>(int) env("SHOESHUB_DISCOUNT_FIXED_AMOUNT" , 20),
            "CURRENCY"=>env("SHOESHUB_DISCOUNT_FIXED_CURRENCY" , "USD")
        ]
    ]
];