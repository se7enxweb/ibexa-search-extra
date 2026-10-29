<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Elasticsearch\DocumentMapper;

use ArrayIterator;
use Ibexa\Contracts\Core\Persistence\Content;
use Ibexa\Contracts\Core\Persistence\Content\Handler as ContentHandler;
use Ibexa\Contracts\Core\Persistence\Content\Location;
use Ibexa\Elasticsearch\DocumentMapper\DocumentFactoryInterface;
use Iterator;

use function iterator_to_array;

class DocumentFactory implements DocumentFactoryInterface
{
    private DocumentFactoryInterface $innerDocumentFactory;
    private ContentHandler $contentHandler;
    private ContentFieldMapper $contentFieldMapper;
    private LocationFieldMapper $locationFieldMapper;
    private ContentTranslationFieldMapper $contentTranslationFieldMapper;
    private LocationTranslationFieldMapper $locationTranslationFieldMapper;
    private BlockFieldMapper $blockFieldMapper;
    private BlockTranslationFieldMapper $blockTranslationMapper;
    public function __construct(DocumentFactoryInterface $innerDocumentFactory, ContentHandler $contentHandler, ContentFieldMapper $contentFieldMapper, LocationFieldMapper $locationFieldMapper, ContentTranslationFieldMapper $contentTranslationFieldMapper, LocationTranslationFieldMapper $locationTranslationFieldMapper, BlockFieldMapper $blockFieldMapper, BlockTranslationFieldMapper $blockTranslationMapper)
    {
        /**
         * @readonly
         */
        $this->innerDocumentFactory = $innerDocumentFactory;
        /**
         * @readonly
         */
        $this->contentHandler = $contentHandler;
        /**
         * @readonly
         */
        $this->contentFieldMapper = $contentFieldMapper;
        /**
         * @readonly
         */
        $this->locationFieldMapper = $locationFieldMapper;
        /**
         * @readonly
         */
        $this->contentTranslationFieldMapper = $contentTranslationFieldMapper;
        /**
         * @readonly
         */
        $this->locationTranslationFieldMapper = $locationTranslationFieldMapper;
        /**
         * @readonly
         */
        $this->blockFieldMapper = $blockFieldMapper;
        /**
         * @readonly
         */
        $this->blockTranslationMapper = $blockTranslationMapper;
    }

    public function fromContent(Content $content): Iterator
    {
        $result = $this->innerDocumentFactory->fromContent($content);

        /** @var \Ibexa\Contracts\Elasticsearch\Mapping\ContentDocument[] $documents */
        $documents = iterator_to_array(is_array($result) ? new \ArrayIterator($result) : $result);

        foreach ($documents as $document) {
            $contentFields = $this->contentFieldMapper->mapFields($content);
            $contentTranslationDependentFields = $this->contentTranslationFieldMapper->mapFields($content, $document->languageCode);
            $blockFields = $this->blockFieldMapper->mapFields($content);
            $blockTranslationDependentFields = $this->blockTranslationMapper->mapFields($content, $document->languageCode);

            $document->fields = array_merge(is_array($document->fields) ? $document->fields : iterator_to_array($document->fields), $contentFields, $contentTranslationDependentFields, $blockFields, $blockTranslationDependentFields);
        }

        return new ArrayIterator($documents);
    }

    public function fromLocation(Location $location, ?Content $content = null): Iterator
    {
        if ($content === null) {
            $content = $this->contentHandler->load($location->contentId);
        }
        $result = $this->innerDocumentFactory->fromLocation($location, $content);

        /** @var \Ibexa\Contracts\Elasticsearch\Mapping\LocationDocument[] $documents */
        $documents = iterator_to_array(is_array($result) ? new \ArrayIterator($result) : $result);

        foreach ($documents as $document) {
            $locationFields = $this->locationFieldMapper->mapFields($location);
            $locationTranslationDependentFields = $this->locationTranslationFieldMapper->mapFields($location, $document->languageCode);
            $blockFields = $this->blockFieldMapper->mapFields($content);
            $blockTranslationDependentFields = $this->blockTranslationMapper->mapFields($content, $document->languageCode);

            $document->fields = array_merge(is_array($document->fields) ? $document->fields : iterator_to_array($document->fields), $locationFields, $locationTranslationDependentFields, $blockFields, $blockTranslationDependentFields);
        }

        return new ArrayIterator($documents);
    }
}
