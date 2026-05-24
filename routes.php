<?php
    return [
        "~^articles$~" => [Controllers\ArticlesController::class, "GetAll"],
        "~^articles/([1-9]+)$~" => [Controllers\ArticlesController::class, "Get"]
    ]
?>