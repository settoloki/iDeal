<?php

declare(strict_types=1);

namespace App\Lender\Adapter;

use App\Lender\Interface\LenderInterface;
use App\Entity\Applicant;

/**
 * Base class for lender adapters.
 * 
 * Handles the common stuff that most lenders need - storing the lender ID,
 * name, and config. Subclasses just need to implement the actual validation,
 * submission, and quote retrieval logic.
 */
abstract class AbstractLenderAdapter implements LenderInterface
{
    /**
     * @var string
     */
    protected string $lenderId;

    /**
     * @var string
     */
    protected string $lenderName;

    /**
     * @var array<string, mixed>
     */
    protected array $config;

    /**
     * @param string $lenderId
     * @param string $lenderName
     * @param array<string, mixed> $config
     */
    public function __construct(string $lenderId, string $lenderName, array $config = [])
    {
        $this->lenderId = $lenderId;
        $this->lenderName = $lenderName;
        $this->config = $config;
    }

    /**
     * @return string
     */
    public function getLenderId(): string
    {
        return $this->lenderId;
    }

    /**
     * @return string
     */
    public function getLenderName(): string
    {
        return $this->lenderName;
    }

    /**
     * Checks if required fields are present.
     * 
     * Handy helper for subclasses - just pass in the fields you need and
     * it'll check if they're there. Returns an array of error messages
     * for anything that's missing.
     *
     * @param Applicant $applicant
     * @param array<string> $requiredFields
     * @return array<string>
     */
    protected function validateRequiredFields(Applicant $applicant, array $requiredFields): array
    {
        $errors = [];
        
        foreach ($requiredFields as $field) {
            $value = $this->getFieldValue($applicant, $field);
            if ($value === null || $value === '') {
                $errors[] = sprintf("Required field '%s' is missing or empty", $field);
            }
        }
        
        return $errors;
    }

    /**
     * Gets a field value from the applicant.
     * 
     * Tries to call the getter method (e.g., getFirstName for 'firstName').
     * Returns null if the method doesn't exist.
     *
     * @param Applicant $applicant
     * @param string $fieldName
     * @return mixed
     */
    protected function getFieldValue(Applicant $applicant, string $fieldName)
    {
        $methodName = 'get' . ucfirst($fieldName);
        if (method_exists($applicant, $methodName)) {
            return $applicant->$methodName();
        }
        
        return null;
    }
}

