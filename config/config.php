<?php

return [
    'db' => [
        'host' => 'localhost',
        'name' => 'blog_mvc',
        'user' => 'root',
        'pass' => '',
    ],

    'apis' => [
        'jsonplaceholder' => [
            'base_url' => 'https://jsonplaceholder.typicode.com',
            'timeout' => 10,
        ]
    ],

    'app' => [
        'name' => 'Blog MVC',
        'url' => 'http://localhost/blog-mvc',
        'log_level' => 'DEBUG',
    ],

];