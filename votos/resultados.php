<?php

require __DIR__ . '/template.php';
require __DIR__ . '/lib.php';

$data = get_current_poll();

render('results', [
    'title' => 'Resultados da Enquete',
    'hero' => 'Resultados da Enquete',
    'heroLead' => 'Veja os percentuais da enquete ativa.',
    'data' => $data,
    'withWidth' => false
]);
