<?php

namespace App\Exceptions;

// Тапсырыс кезінде қоймада тауар жетпесе лақтырылады → транзакция rollback болады
class InsufficientStockException extends \RuntimeException
{
}
