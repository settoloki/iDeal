<?php

namespace App\Exception;

/**
 * Lender Not Found Exception
 * 
 * Thrown when attempting to create a lender adapter for a lender ID
 * that is not registered or does not exist.
 * 
 * @package App\Exception
 */
class LenderNotFoundException extends \RuntimeException
{
    /**
     * @param string $lenderId The lender ID that was not found
     */
    public function __construct(string $lenderId)
    {
        parent::__construct(sprintf('Lender with ID "%s" not found', $lenderId));
    }
}

