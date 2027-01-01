<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabelHyva\Test\Unit\Plugin\Hyva\Theme\ViewModel;

use Hyva\Theme\ViewModel\CustomOption as Subject;
use Infrangible\CatalogProductOptionValueLabel\Helper\Data;
use Infrangible\CatalogProductOptionValueLabelHyva\Plugin\Hyva\Theme\ViewModel\CustomOption;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Tests the texts in the titles of the values.
 */
class CustomOptionTest extends TestCase
{
    /**
     * Returns the texts of the value and the titles that are set.
     *
     * @return array
     * @phpstan-return array<string, array{array<string, string>, string[]}>
     */
    public static function getTexts(): array
    {
        return [
            'both'   => [['prefix' => 'New', 'suffix' => '(2 weeks)'], ['New Blue (2 weeks)', 'Blue']],
            'prefix' => [['prefix' => 'New'], ['New Blue', 'Blue']],
            'suffix' => [['suffix' => '0'], ['Blue 0', 'Blue']],
            'none'   => [[], []]
        ];
    }

    /**
     * The value has the texts in its title while the option is rendered, and the original title afterwards.
     *
     * @param string[] $texts
     * @param string[] $titles
     *
     * @return void
     *
     * @dataProvider getTexts
     */
    #[DataProvider('getTexts')]
    public function testSetsAndRestoresTitle(array $texts, array $titles): void
    {
        $setTitles = [];
        $option = $this->createOption($setTitles);

        $result = $this->createPlugin($texts)->aroundGetOptionHtml(
            $this->createStub(Subject::class),
            static fn(): string => 'HTML',
            $option,
            $this->createStub(Product::class)
        );

        $this->assertSame('HTML', $result);
        $this->assertSame($titles, $setTitles);
    }

    /**
     * The title is restored if rendering fails.
     *
     * @return void
     */
    public function testRestoresTitleAfterException(): void
    {
        $setTitles = [];

        try {
            $this->createPlugin(['prefix' => 'New'])->aroundGetOptionHtml(
                $this->createStub(Subject::class),
                fn(): string => $this->failRendering(),
                $this->createOption($setTitles),
                $this->createStub(Product::class)
            );
            $this->fail('The exception was not passed on');
        } catch (RuntimeException $exception) {
            $this->assertSame('failed', $exception->getMessage());
        }

        $this->assertSame(['New Blue', 'Blue'], $setTitles);
    }

    /**
     * Options without values, for example text fields, are rendered as they are.
     *
     * @return void
     */
    public function testOptionWithoutValues(): void
    {
        $option = $this->createStub(Option::class);
        $option->method('getValues')->willReturn(null);

        $this->assertSame(
            'HTML',
            $this->createPlugin(['prefix' => 'New'])->aroundGetOptionHtml(
                $this->createStub(Subject::class),
                static fn(): string => 'HTML',
                $option,
                $this->createStub(Product::class)
            )
        );
    }

    /**
     * Creates the plugin with the texts of each value.
     *
     * @param string[] $texts
     *
     * @return CustomOption
     */
    private function createPlugin(array $texts): CustomOption
    {
        $helper = $this->createStub(Data::class);
        $helper->method('getValueLabels')->willReturn($texts);

        return new CustomOption($helper);
    }

    /**
     * Creates an option with one value that collects the titles it gets.
     *
     * @param string[] $setTitles
     *
     * @return Option
     */
    private function createOption(array &$setTitles): Option
    {
        $value = $this->createStub(Value::class);
        $value->method('getTitle')->willReturn('Blue');
        $value->method('setTitle')->willReturnCallback(
            static function (string $title) use (&$setTitles, $value): Value {
                $setTitles[] = $title;

                return $value;
            }
        );

        $option = $this->createStub(Option::class);
        $option->method('getValues')->willReturn([4 => $value]);

        return $option;
    }

    /**
     * Throws the exception of a template that fails.
     *
     * @return never
     */
    private function failRendering(): never
    {
        throw new RuntimeException('failed');
    }
}
