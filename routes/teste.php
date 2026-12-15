<?php

route::get('/teste', function () {
    return response()->json(['message' => 'Hello, World!']);
});

route::post('/teste', function () {
    return response()->json(['message' => 'This is a POST request!']);
});