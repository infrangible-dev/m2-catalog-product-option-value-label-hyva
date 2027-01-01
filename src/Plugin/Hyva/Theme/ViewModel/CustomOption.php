<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabelHyva\Plugin\Hyva\Theme\ViewModel;

use Hyva\Theme\ViewModel\CustomOption as Subject;
use Infrangible\CatalogProductOptionValueLabel\Helper\Data;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;

/**
 * Adds the prefix and the suffix to the titles of the values while Hyvä renders a custom option.
 */
class CustomOption
{
    /**
     * @param Data $helper
     */
    public function __construct(protected Data $helper)
    {
    }

    /**
     * Renders the option with the texts in the titles, and restores the titles afterwards.
     *
     * @param Subject $subject
     * @param callable $proceed
     * @param Option $option
     * @param Product $product
     *
     * @return string
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function aroundGetOptionHtml(Subject $subject, callable $proceed, Option $option, Product $product): string
    {
        $titles = [];

        foreach ($option->getValues() ?? [] as $valueId => $value) {
            $texts = $value instanceof Value ? $this->helper->getValueLabels($value) : [];

            if ($texts === []) {
                continue;
            }

            $titles[$valueId] = [$value, $value->getTitle()];

            $value->setTitle(
                implode(
                    ' ',
                    array_filter(
                        [$texts['prefix'] ?? '', $value->getTitle(), $texts['suffix'] ?? ''],
                        static fn(string $text): bool => $text !== ''
                    )
                )
            );
        }

        try {
            return $proceed($option, $product);
        } finally {
            foreach ($titles as [$value, $title]) {
                $value->setTitle($title);
            }
        }
    }
}
