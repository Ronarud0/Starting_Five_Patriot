<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Nama Tim Basket Sendiri
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk mengenali blok tim sendiri pada saat parsing file box score
    | FIBA / Genius Sports, memastikan statistik pemain tim lawan diabaikan.
    |
    */
    'nama' => env('TIM_NAMA', 'SCU'),
];
