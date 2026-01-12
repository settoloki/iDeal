# iDeal - Loan Application Service

Simple service for processing loan applications through different lenders. Each lender has their own adapter that handles validation, submission, and quote retrieval.

## Quick Start

```php
use App\Entity\Applicant;
use App\Service\ApplicantProcessingService;

$applicant = new Applicant();
$applicant->setFirstName('John')
          ->setLastName('Doe')
          ->setEmail('john@example.com');

$service = new ApplicantProcessingService();
$results = $service->processApplicant($applicant, 'lender-rest-api');
```

See `example.php` for more details.

## Structure

- `ApplicantProcessingService` - Main service, handles the workflow
- `LenderFactory` - Creates lender adapters
- `LenderInterface` - Contract all lenders implement
- `AbstractLenderAdapter` - Base class with common helpers
- Adapters in `app/Lender/Adapter/` - One per lender

## Adding a New Lender

1. Create an adapter class extending `AbstractLenderAdapter`:

```php
class MyLenderAdapter extends AbstractLenderAdapter
{
    public function validate(Applicant $applicant): ValidationResult
    {
        // validation logic
    }

    public function submit(Applicant $applicant): SubmissionResult
    {
        // Send to lender API
    }

    public function getQuote(?string $referenceId = null): QuoteResult
    {
        // Get quote from lender
    }
}
```

2. Add it to the registry in `LenderFactory::getDefaultRegistry()`:

```php
'my-lender' => [
    'class' => MyLenderAdapter::class,
    'name' => 'My Lender',
    'config' => [
        // Your config
    ],
],
```

That's it. The service will pick it up automatically.

## Notes

- I've included TODO comments in the code for other stuff that I would do if this was a real project.
