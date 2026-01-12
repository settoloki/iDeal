<?php

namespace App\Lender\Adapter;

use App\Entity\Applicant;
use App\Result\ValidationResult;
use App\Result\SubmissionResult;
use App\Result\QuoteResult;

/**
 * Example lender adapter for XYZ Lender.
 * 
 * Just a basic implementation to show how it works. In reality you'd
 * probably make actual API calls or whatever, but this keeps it simple.
 */
class XyZLennderAdapter extends AbstractLenderAdapter
{
    /**
     * Checks if the applicant has the basic info we need.
     * 
     * XYZ only cares about name and email, so that's all we check.
     *
     * @param Applicant $applicant
     * @return ValidationResult
     */
    public function validate(Applicant $applicant): ValidationResult
    {
        $errors = $this->validateRequiredFields($applicant, ['firstName', 'lastName', 'email']);
        
        return new ValidationResult(empty($errors), $errors);
    }

    /**
     * Submits the applicant to XYZ.
     * 
     * In a real implementation this would make an API call or something.
     * For now we just return a fake reference ID.
     *
     * @param Applicant $applicant
     * @return SubmissionResult
     */
    public function submit(Applicant $applicant): SubmissionResult
    {
        // TODO: Actually send this to XYZ's API
        $referenceId = 'XYZ-' . uniqid();
        
        return new SubmissionResult(true, $referenceId);
    }

    /**
     * Gets a quote from XYZ.
     * 
     * Usually you'd use the reference ID to fetch the quote, but for
     * this example we just return some dummy data.
     *
     * @param string|null $referenceId
     * @return QuoteResult
     */
    public function getQuote(?string $referenceId = null): QuoteResult
    {
        $quote = new QuoteResult();
        $quote->setReferenceId($referenceId);
        $quote->setApr(5.5);
        $quote->setMonthlyPayment(250.00);
        $quote->setTotalRepayment(12000.00);
        
        return $quote;
    }
}
