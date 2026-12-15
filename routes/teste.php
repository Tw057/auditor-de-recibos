<?php

route::get('/teste', function () {
    return response()->json(['message' => 'Hello, World!']);
});