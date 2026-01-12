<?php

// Quick example of how to use the service

require_once __DIR__ . '/vendor/autoload.php';

use App\Entity\Applicant;
use App\Service\ApplicantProcessingService;

// Set up an applicant
$applicant = new Applicant();
$applicant->setFirstName('John')
          ->setLastName('Doe')
          ->setEmail('john.doe@example.com')
          ->setPhone('01234567890');

$service = new ApplicantProcessingService();

// Check what lenders are available
echo "Available lenders:\n";
foreach ($service->getAvailableLenders() as $lenderId) {
    echo "  - $lenderId\n";
}
echo "\n";

// Process through one lender
echo "Processing with lender-rest-api...\n";
$results = $service->processApplicant($applicant, 'lender-rest-api');

if ($results['validation']->isValid()) {
    echo "Validation passed\n";
    
    if ($results['submission'] && $results['submission']->isSuccess()) {
        echo "Submitted successfully\n";
        echo "Reference: " . $results['submission']->getReferenceId() . "\n";
        
        if ($results['quote']) {
            echo "Quote received:\n";
            echo "  APR: " . $results['quote']->getApr() . "%\n";
            echo "  Monthly: £" . number_format($results['quote']->getMonthlyPayment(), 2) . "\n";
        }
    }
} else {
    echo "Validation failed:\n";
    foreach ($results['validation']->getErrors() as $error) {
        echo "  - $error\n";
    }
}
