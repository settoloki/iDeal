<?php

namespace App\Exception;

/**
 * Validation Exception
 * 
 * Thrown when validation fails during the applicant processing workflow.
 * Contains the validation errors that occurred.
 * 
 * @package App\Exception
 */
class ValidationException extends \RuntimeException
{
    /**
     * @var array<string> Validation error messages
     */
    private array $errors;

    /**
     * @param array<string> $errors Validation error messages
     * @param string $message Exception message
     */
    public function __construct(array $errors, string $message = 'Validation failed')
    {
        parent::__construct($message);
        $this->errors = $errors;
    }

    /**
     * Get validation errors
     *
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}

