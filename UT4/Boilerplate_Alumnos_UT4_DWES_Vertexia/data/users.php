<?php

declare(strict_types=1);

return [
    [
        'id' => 1,
        'name' => 'Marta Sánchez',
        'email' => 'marta.manager@vertexia.local',
        'password_hash' => '$2y$12$XJFwliOa.CaeOWLJOCY8g.Le/p2pSZWNQpONBSAYCF5ZBJzgQXCna',
        'role' => 'manager',
        'project_ids' => [101, 102, 103],
    ],
    [
        'id' => 2,
        'name' => 'Laura Martín',
        'email' => 'laura.consultant@vertexia.local',
        'password_hash' => '$2y$12$OnsxOTgzONDt34N2.gZTD.QWhVfuIQOh7XLG2LAa/qONK5MuAbZmS',
        'role' => 'consultant',
        'project_ids' => [101, 103],
    ],
    [
        'id' => 3,
        'name' => 'Diego Ruiz',
        'email' => 'diego.consultant@vertexia.local',
        'password_hash' => '$2y$12$dw2hNStCCXhzdAi9Z69iUuJehjZxl.n3RWKQkXUW6GHcoXXUixIx2',
        'role' => 'consultant',
        'project_ids' => [102],
    ],
];
