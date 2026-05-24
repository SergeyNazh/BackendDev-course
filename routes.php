<?php
    return [
        "~^articles$~" => [Controllers\ArticlesController::class, "GetAll"],
        "~^articles/([0-9]+)$~" => [Controllers\ArticlesController::class, "Get"],
        "~^articles/([0-9]+)/edit$~" => [Controllers\ArticlesController::class, "Edit"],
        "~^articles/add$~" => [Controllers\ArticlesController::class, "Add"],
        "~^articles/([0-9]+)/delete$~" => [Controllers\ArticlesController::class, "Delete"]
    ]
?>