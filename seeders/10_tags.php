<?php

use App\Models\Taggable;
use App\Models\Tag;
use App\Models\Tutorial;

return [
    Tag::class => [
        'tag' => "php",
        'label' => 'PHP',
    ],
    Taggable::class => [
        'tag_id' => 1,
        'taggable_id' => 1,
        'taggable_type' => Tutorial::class,
    ],
];
