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
    private Tokenizer $tokenizer;
    private Parser $parser;
    private ExtendedDisMax $generator;
    private Handler $contentTypeHandler;
    public function __construct(Tokenizer $tokenizer, Parser $parser, ExtendedDisMax $generator, Handler $contentTypeHandler)
    {
        /**
         * @readonly
         */
        $this->tokenizer = $tokenizer;
        /**
         * @readonly
         */
        $this->parser = $parser;
        /**
         * @readonly
         */
        $this->generator = $generator;
        /**
         * @readonly
         */
        $this->contentTypeHandler = $contentTypeHandler;
    }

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
