<?php

namespace App\Service;

use App\Entity\Applicant;
use App\Lender\Interface\LenderInterface;
use App\Lender\Factory\LenderFactory;
use App\Result\ValidationResult;
use App\Result\SubmissionResult;
use App\Result\QuoteResult;
use App\Exception\ValidationException;

/**
 * Main service for processing loan applications.
 * 
 * This is where you validate applicants, submit them to lenders, and pull quotes.
 * Pretty straightforward - each lender has different rules so we use adapters.
 * 
 * The factory handles creating the right lender adapter.
 */
class ApplicantProcessingService
{
    /**
     * @var LenderFactory
     */
    private LenderFactory $lenderFactory;

    /**
     * @param LenderFactory|null $lenderFactory Pass null to use the default factory.
     *     Useful for testing - you can inject a mock factory instead.
     */
    public function __construct(?LenderFactory $lenderFactory = null)
    {
        $this->lenderFactory = $lenderFactory ?? new LenderFactory();
    }

    /**
     * Checks if an applicant meets a lender's requirements.
     * 
     * Each lender has their own rules, so we just pass it through to the
     * lender adapter. You can call this on its own to check eligibility
     * before bothering with a full submission.
     *
     * @param Applicant $applicant
     * @param string $lenderId
     * @return ValidationResult
     * @throws \iDeal\Exception\LenderNotFoundException
     */
    public function validateSubmission(Applicant $applicant, string $lenderId): ValidationResult
    {
        $lender = $this->lenderFactory->create($lenderId);
        return $lender->validate($applicant);
    }

    /**
     * Submits an applicant to a lender.
     * 
     * Validates first (unless you set skipValidation to true, which you probably
     * shouldn't). Then sends it off using whatever transport the lender uses - could
     * be REST, SOAP, FTP, carrier pigeon, who knows. The adapter handles all that.
     * 
     * Returns a reference ID you'll need if you want to get quotes later.
     * 
     * TODO: Add logging, database persistence, retry logic, etc.
     *
     * @param Applicant $applicant
     * @param string $lenderId
     * @param bool $skipValidation Set to true to skip validation (probably a bad idea)
     * @return SubmissionResult
     * @throws ValidationException
     * @throws \iDeal\Exception\LenderNotFoundException
     * @throws \RuntimeException
     */
    public function submitToLender(
        Applicant $applicant, 
        string $lenderId, 
        bool $skipValidation = false
    ): SubmissionResult {
        $lender = $this->lenderFactory->create($lenderId);
        
        // Validate first (unless you're being reckless)
        if (!$skipValidation) {
            $validationResult = $lender->validate($applicant);
            if (!$validationResult->isValid()) {
                throw new ValidationException(
                    $validationResult->getErrors(),
                    sprintf('Validation failed for lender "%s"', $lender->getLenderName())
                );
            }
        }
        
        return $lender->submit($applicant);
    }

    /**
     * Gets quotes from a lender.
     * 
     * How this works depends on the lender - some give you quotes right away,
     * others need you to poll with a reference ID, and some use callbacks.
     * Most of the time you'll have a reference ID from submitToLender(), but
     * some lenders let you get quotes without submitting first.
     * 
     * TODO: Add polling support, caching, expiry handling, etc.
     *
     * @param string $lenderId
     * @param string|null $referenceId Usually from a previous submission
     * @return QuoteResult
     * @throws \iDeal\Exception\LenderNotFoundException
     * @throws \RuntimeException
     */
    public function obtainQuotes(string $lenderId, ?string $referenceId = null): QuoteResult
    {
        $lender = $this->lenderFactory->create($lenderId);
        return $lender->getQuote($referenceId);
    }

    /**
     * Runs the full workflow for a single lender: validate, submit, get quotes.
     * 
     * Handy when you want to do everything in one go. Returns all three results
     * so you can see what happened at each step. If validation fails, submission
     * and quote will be null.
     *
     * @param Applicant $applicant
     * @param string $lenderId
     * @return array{
     *     validation: ValidationResult,
     *     submission: SubmissionResult|null,
     *     quote: QuoteResult|null
     * }
     * @throws \iDeal\Exception\LenderNotFoundException
     * @throws \RuntimeException
     */
    public function processApplicant(Applicant $applicant, string $lenderId): array
    {
        $lender = $this->lenderFactory->create($lenderId);
        
        $validationResult = $lender->validate($applicant);
        
        $submissionResult = null;
        $quoteResult = null;
        
        if ($validationResult->isValid()) {
            $submissionResult = $lender->submit($applicant);
            
            // Get quotes if we got a reference ID back
            if ($submissionResult->isSuccess() && $submissionResult->getReferenceId() !== null) {
                $quoteResult = $lender->getQuote($submissionResult->getReferenceId());
            }
        }
        
        return [
            'validation' => $validationResult,
            'submission' => $submissionResult,
            'quote' => $quoteResult,
        ];
    }

    /**
     * Processes an applicant through multiple lenders and collects all the quotes.
     * 
     * Useful for comparing rates or showing multiple options. Currently runs
     * sequentially, but we should probably make this parallel at some point.
     * 
     * If one lender fails, we catch it and continue with the others. The failed
     * lender gets a validation result with the error message.
     *
     * @param Applicant $applicant
     * @param array<string> $lenderIds
     * @return array<string, array{
     *     validation: ValidationResult,
     *     submission: SubmissionResult|null,
     *     quote: QuoteResult|null
     * }> Results keyed by lender ID
     */
    public function processApplicantForMultipleLenders(Applicant $applicant, array $lenderIds): array
    {
        $results = [];
        
        foreach ($lenderIds as $lenderId) {
            try {
                $results[$lenderId] = $this->processApplicant($applicant, $lenderId);
            } catch (\Exception $e) {
                // Log this somewhere eventually, but keep going with other lenders
                $results[$lenderId] = [
                    'validation' => new ValidationResult(false, [$e->getMessage()]),
                    'submission' => null,
                    'quote' => null,
                ];
            }
        }
        
        return $results;
    }

    /**
     * Returns all available lender IDs.
     * 
     * Handy for populating dropdowns or checking if a lender exists.
     *
     * @return array<string>
     */
    public function getAvailableLenders(): array
    {
        return $this->lenderFactory->getAvailableLenderIds();
    }
}

