<?php
return [
    "~^login$~"                       => [\Controllers\AuthController::class, "Login"],
    "~^logout$~"                      => [\Controllers\AuthController::class, "Logout"],
    "~^products$~"                    => [\Controllers\ProductsController::class, "GetAll"],
    "~^products/add$~"                => [\Controllers\ProductsController::class, "Add"],
    "~^products/(\d+)/edit$~"         => [\Controllers\ProductsController::class, "Edit"],
    "~^products/(\d+)/delete$~"       => [\Controllers\ProductsController::class, "Delete"],
    "~^movements$~"                   => [\Controllers\MovementsController::class, "GetAll"],
    "~^products/(\d+)/movement$~"     => [\Controllers\MovementsController::class, "Add"],
];