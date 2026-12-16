<?php

/*
|--------------------------------------------------------------------------
| Menu lateral
|--------------------------------------------------------------------------
|
| Cada seção tem um título e itens. Um item só aparece se a rota existir,
| então dá para cadastrar o menu antes de o módulo ficar pronto.
| "active" é o padrão de nome de rota que marca o item como atual
| (padrão: "<route>*"). "local" => true mostra a seção só em ambiente local.
|
*/

return [
    [
        'title' => 'Menu',
        'items' => [
            ['label' => 'Painel', 'icon' => 'bi-grid-fill', 'route' => 'home', 'active' => 'home'],
        ],
    ],
    [
        'title' => 'Atendimento',
        'items' => [
            ['label' => 'Ordens de serviço', 'icon' => 'bi-clipboard-check', 'route' => 'service-orders.index', 'active' => 'service-orders.*'],
            ['label' => 'Clientes', 'icon' => 'bi-people', 'route' => 'customers.index', 'active' => 'customers.*'],
            ['label' => 'Aparelhos', 'icon' => 'bi-phone', 'route' => 'devices.index', 'active' => 'devices.*'],
            ['label' => 'Estoque de peças', 'icon' => 'bi-box-seam', 'route' => 'parts.index', 'active' => 'parts.*'],
        ],
    ],
    [
        'title' => 'Administração',
        'items' => [
            ['label' => 'Usuários', 'icon' => 'bi-person-gear', 'route' => 'users.index', 'active' => 'users.*'],
        ],
    ],
    [
        'title' => 'Desenvolvimento',
        'local' => true,
        'items' => [
            ['label' => 'Design system', 'icon' => 'bi-palette', 'route' => 'design-system', 'active' => 'design-system*'],
        ],
    ],
];
