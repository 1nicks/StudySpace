<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Espaço para documentos pessoais
    |--------------------------------------------------------------------------
    |
    | Quantos megabytes cada conta pode ocupar com os documentos enviados em
    | "Meus materiais". Os itens removidos contam, porque o arquivo continua
    | guardado. Reduzir o valor não apaga nada, só impede envios novos.
    |
    */

    'study_storage_quota_mb' => (int) env('STUDY_STORAGE_QUOTA_MB', 500),

];
