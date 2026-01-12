<?php

namespace App\Lender\Interface;

use App\Entity\Applicant;
use App\Result\ValidationResult;
use App\Result\SubmissionResult;
use App\Result\QuoteResult;

/**
 * Interface that all lender adapters need to implement.
 * 
 * Keeps things consistent - every lender has to handle validation,
 * submission, and quote retrieval, but they can do it however they want.
 * 
 */
interface LenderInterface
{
    /**
     * Returns the lender's unique ID.
     * 
     * The factory uses this to figure out which adapter to create.
     *
     * @return string
     */
    public function getLenderId(): string;

    /**
     * Returns the lender's display name.
     *
     * @return string
     */
    public function getLenderName(): string;

    /**
     * Checks if an applicant meets this lender's requirements.
     * 
     * Every lender has different rules - some want everything filled out,
     * others just need basic info, and some have weird requirements like
     * minimum income or age limits. This is where all that logic lives.
     *
     * @param Applicant $applicant
     * @return ValidationResult
     */
    public function validate(Applicant $applicant): ValidationResult;

    /**
     * Sends applicant data to the lender.
     * 
     * How it gets there depends on the lender - REST, SOAP, FTP, queues,
     * whatever. The service layer doesn't need to care about the details.
     * 
     * Make sure you validate first, otherwise you're just wasting API calls.
     *
     * @param Applicant $applicant
     * @return SubmissionResult Should include a reference ID if successful
     * @throws \RuntimeException If something goes wrong with the transport
     */
    public function submit(Applicant $applicant): SubmissionResult;

    /**
     * Gets quotes from the lender.
     * 
     * Some lenders give you quotes right away, others make you poll with
     * a reference ID, and some use callbacks. The format varies too.
     * This method hides all that complexity.
     * 
     * You'll usually need a reference ID from submit() first, but some
     * lenders let you get quotes without submitting.
     *
     * @param string|null $referenceId Usually from a previous submission
     * @return QuoteResult
     * @throws \RuntimeException If the request fails
     */
    public function getQuote(?string $referenceId = null): QuoteResult;
}

