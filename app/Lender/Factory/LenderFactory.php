<?php

namespace App\Lender\Factory;

use App\Lender\Interface\LenderInterface;
use App\Lender\Adapter\XyZLennderAdapter;
use App\Exception\LenderNotFoundException;

/**
 * Creates lender adapter instances.
 * 
 * Handles all the messy stuff around instantiating the right adapter
 * based on a lender ID. Keeps the creation logic in one place so you
 * don't have to scatter it everywhere.
 * 
 * TODO: Load configs from a file or database, add caching
 */
class LenderFactory
{
    /**
     * @var array<string, array{class: string, name: string, config: array<string, mixed>}>
     */
    private array $lenderRegistry;

    /**
     * @param array<string, array{class: string, name: string, config: array<string, mixed>}>|null $lenderRegistry
     *     Pass null to use the default registry. Useful for testing or if you
     *     want to load lenders from somewhere else.
     */
    public function __construct(?array $lenderRegistry = null)
    {
        $this->lenderRegistry = $lenderRegistry ?? $this->getDefaultRegistry();
    }

    /**
     * Creates a lender adapter for the given lender ID.
     * 
     * Looks up the config, instantiates the right class, and passes in
     * the config. Pretty straightforward. Add new lenders by adding them
     * to the registry - no need to touch this method.
     *
     * @param string $lenderId
     * @return LenderInterface
     * @throws LenderNotFoundException If the lender doesn't exist
     */
    public function create(string $lenderId): LenderInterface
    {
        if (!isset($this->lenderRegistry[$lenderId])) {
            throw new LenderNotFoundException($lenderId);
        }

        $lenderConfig = $this->lenderRegistry[$lenderId];
        $className = $lenderConfig['class'];
        $lenderName = $lenderConfig['name'];
        $config = $lenderConfig['config'] ?? [];

        if (!class_exists($className)) {
            throw new LenderNotFoundException($lenderId);
        }

        return new $className($lenderId, $lenderName, $config);
    }

    /**
     * Returns all lender IDs in the registry.
     * 
     * Handy for populating dropdowns or checking what's available.
     *
     * @return array<string>
     */
    public function getAvailableLenderIds(): array
    {
        return array_keys($this->lenderRegistry);
    }

    /**
     * Checks if a lender exists in the registry.
     *
     * @param string $lenderId
     * @return bool
     */
    public function hasLender(string $lenderId): bool
    {
        return isset($this->lenderRegistry[$lenderId]);
    }

    /**
     * Returns the default lender registry.
     * 
     * Just some example lenders. In production you'd probably
     * load this from a config file or database instead of hardcoding it.
     *
     * @return array<string, array{class: string, name: string, config: array<string, mixed>}>
     */
    private function getDefaultRegistry(): array
    {
        return [
            'lender-xyz' => [
                'class' => XyZLennderAdapter::class,
                'name' => 'XYZ Lender',
                'config' => [],
            ], 

            //Examples of using different transport methods such as REST, SOAP, and File Transfer

            // 'lender-rest-api' => [
            //     'class' => RestApiLenderAdapter::class,
            //     'name' => 'REST API Lender',
            //     'config' => [
            //         'api_endpoint' => 'https://api.lender-rest.com/submit',
            //         'quote_endpoint' => 'https://api.lender-rest.com/quote',
            //         'api_key' => 'api-key-here',
            //     ],
            // ],
            // 'lender-soap' => [
            //     'class' => SoapLenderAdapter::class,
            //     'name' => 'SOAP Lender',
            //     'config' => [
            //         'wsdl_url' => 'https://api.lender-soap.com/service?wsdl',
            //         'username' => 'username',
            //         'password' => 'password',
            //     ],
            // ],
            // 'lender-file-transfer' => [
            //     'class' => FileTransferLenderAdapter::class,
            //     'name' => 'File Transfer Lender',
            //     'config' => [
            //         'host' => 'ftp.lender-file.com',
            //         'username' => 'username',
            //         'password' => 'password',
            //         'upload_path' => '/incoming/applications',
            //         'download_path' => '/outgoing/quotes',
            //     ],
            // ],
        ];
    }
}

