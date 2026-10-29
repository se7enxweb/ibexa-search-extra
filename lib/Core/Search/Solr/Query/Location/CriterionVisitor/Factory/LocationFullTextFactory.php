<?php

declare(strict_types=1);

namespace Netgen\IbexaSearchExtra\Core\Search\Solr\Query\Location\CriterionVisitor\Factory;

use Ibexa\Contracts\Core\Persistence\Content\Type\Handler;
use Netgen\IbexaSearchExtra\Core\Search\Solr\Query\Content\CriterionVisitor\FullText as ContentFullText;
use Netgen\IbexaSearchExtra\Core\Search\Solr\Query\Location\CriterionVisitor\FullText;
use Ibexa\Contracts\Solr\Query\CriterionVisitor;
use QueryTranslator\Languages\Galach\Generators\ExtendedDisMax;
use QueryTranslator\Languages\Galach\Parser;
use QueryTranslator\Languages\Galach\Tokenizer;

final class LocationFullTextFactory
{
    public function __construct(
        /**
         * @readonly
         */
        private Tokenizer $tokenizer,
        /**
         * @readonly
         */
        private Parser $parser,
        /**
         * @readonly
         */
        private ExtendedDisMax $generator,
        /**
         * @readonly
         */
        private Handler $contentTypeHandler,
    ) {}

    public function createCriterionVisitor(): CriterionVisitor
    {
        return new FullText(
            new ContentFullText(
                $this->tokenizer,
                $this->parser,
                $this->generator,
                $this->contentTypeHandler,
            ),
        );
    }
}
