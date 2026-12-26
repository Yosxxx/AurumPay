<?php

namespace App\Enums;

/**
 * How the account card looks. The colours are in resources/css/cards.css.
 */
enum CardStyle: string
{
    case Black = 'black';
    case Bronze = 'bronze';
    case White = 'white';
    case Gold = 'gold';
}
