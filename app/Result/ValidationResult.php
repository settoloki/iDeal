<?php

namespace App\Result;

/**
 * Validation Result
 * 
 * Represents the result of validating an applicant's data against
 * a lender's specific validation rules.
 * 
 * @package App\Result
 */
class ValidationResult
{
    /**
     * @var bool Whether the validation passed
     */
    private bool $isValid;

    /**
     * @var array<string> Array of validation error messages
     */
    private array $errors;

    /**
     * @param bool $isValid Whether validation passed
     * @param array<string> $errors Array of error messages
     */
    public function __construct(bool $isValid = true, array $errors = [])
    {
        $this->isValid = $isValid;
        $this->errors = $errors;
    }

    /**
     * Check if validation passed
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return $this->isValid;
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

    /**
     * Add a validation error
     *
     * @param string $error
     * @return self
     */
    public function addError(string $error): self
    {
        $this->errors[] = $error;
        $this->isValid = false;
        return $this;
    }
}

