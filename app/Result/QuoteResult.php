<?php

namespace App\Result;

/**
 * Example Quote Result
 * 
 * Represents a loan quote offer returned from a lender.
 * Contains the quote details including interest rate, monthly payment,
 * and total repayment amount.
 * 
 */
class QuoteResult
{
    /**
     * @var string|null Lender reference ID for this quote
     */
    private ?string $referenceId = null;

    /**
     * @var float|null Annual Percentage Rate (APR)
     */
    private ?float $apr = null;

    /**
     * @var float|null Monthly payment amount
     */
    private ?float $monthlyPayment = null;

    /**
     * @var float|null Total amount to be repaid over the loan term
     */
    private ?float $totalRepayment = null;

    /**
     * @var string|null Quote expiry date (format: YYYY-MM-DD)
     */
    private ?string $expiryDate = null;

    /**
     * @var bool Whether the quote is still valid
     */
    private bool $isValid = true;

    /**
     * @var string|null Error message if quote retrieval failed
     */
    private ?string $errorMessage = null;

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
     * Set lender reference ID
     *
     * @param string|null $referenceId
     * @return self
     */
    public function setReferenceId(?string $referenceId): self
    {
        $this->referenceId = $referenceId;
        return $this;
    }

    /**
     * Get APR
     *
     * @return float|null
     */
    public function getApr(): ?float
    {
        return $this->apr;
    }

    /**
     * Set APR
     *
     * @param float|null $apr
     * @return self
     */
    public function setApr(?float $apr): self
    {
        $this->apr = $apr;
        return $this;
    }

    /**
     * Get monthly payment amount
     *
     * @return float|null
     */
    public function getMonthlyPayment(): ?float
    {
        return $this->monthlyPayment;
    }

    /**
     * Set monthly payment amount
     *
     * @param float|null $monthlyPayment
     * @return self
     */
    public function setMonthlyPayment(?float $monthlyPayment): self
    {
        $this->monthlyPayment = $monthlyPayment;
        return $this;
    }

    /**
     * Get total repayment amount
     *
     * @return float|null
     */
    public function getTotalRepayment(): ?float
    {
        return $this->totalRepayment;
    }

    /**
     * Set total repayment amount
     *
     * @param float|null $totalRepayment
     * @return self
     */
    public function setTotalRepayment(?float $totalRepayment): self
    {
        $this->totalRepayment = $totalRepayment;
        return $this;
    }

    /**
     * Get quote expiry date
     *
     * @return string|null
     */
    public function getExpiryDate(): ?string
    {
        return $this->expiryDate;
    }

    /**
     * Set quote expiry date
     *
     * @param string|null $expiryDate
     * @return self
     */
    public function setExpiryDate(?string $expiryDate): self
    {
        $this->expiryDate = $expiryDate;
        return $this;
    }

    /**
     * Check if quote is valid
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return $this->isValid;
    }

    /**
     * Set quote validity
     *
     * @param bool $isValid
     * @return self
     */
    public function setIsValid(bool $isValid): self
    {
        $this->isValid = $isValid;
        return $this;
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

    /**
     * Set error message
     *
     * @param string|null $errorMessage
     * @return self
     */
    public function setErrorMessage(?string $errorMessage): self
    {
        $this->errorMessage = $errorMessage;
        return $this;
    }
}

