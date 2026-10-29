<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Common\PageIndexing;

final class Config
{
    private string $siteaccess;
    /**
     * @var string[]
     */
    private array $allowedContentTypes;
    /**
     * @var array<string, array<int, string>>
     */
    private array $fields;
    private ?string $host;
    /**
     * @param string[] $allowedContentTypes
     * @param array<string, array<int, string>> $fields
     */
    public function __construct(string $siteaccess, array $allowedContentTypes, array $fields, ?string $host)
    {
        /**
         * @readonly
         */
        $this->siteaccess = $siteaccess;
        /**
         * @readonly
         */
        $this->allowedContentTypes = $allowedContentTypes;
        /**
         * @readonly
         */
        $this->fields = $fields;
        /**
         * @readonly
         */
        $this->host = $host;
    }

    public function getSiteaccess(): string
    {
        return $this->siteaccess;
    }

    public function getAllowedContentTypes(): array
    {
        return $this->allowedContentTypes;
    }

    public function getFields(): array
    {
        return $this->fields;
    }

    public function getHost(): ?string
    {
        return $this->host;
    }

    public function hasHost(): bool
    {
        return $this->host !== null;
    }
}
