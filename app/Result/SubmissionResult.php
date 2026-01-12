<?php

namespace App\Result;

/**
 * Submission Result
 * 
 * Represents the result of submitting an applicant's data to a lender.
 * Contains information about whether the submission was successful and
 * any reference ID returned by the lender.
 * 
 * @package App\Result
 */
class SubmissionResult
{
    /**
     * @var bool Whether the submission was successful
     */
    private bool $isSuccess;

    /**
     * @var string|null Reference ID returned by the lender (if successful)
     */
    private ?string $referenceId = null;

    /**
     * @var string|null Error message (if submission failed)
     */
    private ?string $errorMessage = null;

    /**
     * @param bool $isSuccess Whether submission was successful
     * @param string|null $referenceId Lender reference ID
     * @param string|null $errorMessage Error message if failed
     */
    public function __construct(bool $isSuccess, ?string $referenceId = null, ?string $errorMessage = null)
    {
        $this->isSuccess = $isSuccess;
        $this->referenceId = $referenceId;
        $this->errorMessage = $errorMessage;
    }

    /**
     * Check if submission was successful
     *
     * @return bool
     */
    public function isSuccess(): bool
    {
        return $this->isSuccess;
    }

    /**
     * Get lender reference ID
     *
     * @return string|null
     */
    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }

    /**
     * Get error message
     *
     * @return string|null
     */
    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }
}

