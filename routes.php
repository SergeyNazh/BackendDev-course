<?php
    return [
        "~^bye/([a-z|0-9]+)$~" => [Controllers\HomeController::class, "Bye"],
        "~^hello/([a-z|0-9]+)$~" => [Controllers\HomeController::class, "Hello"]
    ]
?>