<?php

declare(strict_types=1);

/**
 * Derafu: Chart - PHP Chart Library.
 *
 * Copyright (c) 2026 Esteban De La Fuente Rubio / Derafu <https://www.derafu.dev>
 * Licensed under the MIT License.
 * See LICENSE file for more details.
 */

namespace Derafu\TestsChart;

use Derafu\Chart\Chart;
use Derafu\Chart\ChartOptions;
use Derafu\Chart\Dataset\DatasetSelection;
use Derafu\Chart\Dataset\StandardDataset;
use Derafu\Chart\Enum\ChartType;
use Derafu\Chart\Model\Color;
use Derafu\Chart\Model\Margin;
use Derafu\Chart\Model\Scale;
use Derafu\Chart\Model\Size;
use Derafu\Chart\Model\StandardPoint;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

/**
 * The scale of a chart covers the values that its renderer draws.
 */
#[CoversClass(Chart::class)]
#[UsesClass(ChartOptions::class)]
#[UsesClass(DatasetSelection::class)]
#[UsesClass(StandardDataset::class)]
#[UsesClass(StandardPoint::class)]
#[UsesClass(ChartType::class)]
#[UsesClass(Color::class)]
#[UsesClass(Margin::class)]
#[UsesClass(Scale::class)]
#[UsesClass(Size::class)]
final class ChartScaleTest extends TestCase
{
    public function testTheScaleOfStackedBarsCoversTheSumOfEachLabel(): void
    {
        $chart = new Chart(ChartType::STACKED_BAR, datasets: [
            new StandardDataset(['points' => ['A' => 10, 'B' => 20]]),
            new StandardDataset(['points' => ['A' => 5, 'B' => -30]]),
        ]);

        $scale = $chart->getScale();

        $this->assertSame([-10.0, 15.0], [$scale->getMinReal(), $scale->getMaxReal()]);
    }

    public function testTheScaleOfAWaterfallCoversItsRunningTotals(): void
    {
        $chart = new Chart(ChartType::WATERFALL, datasets: [
            new StandardDataset(['points' => ['Start' => 100, 'Costs' => -30, 'Sales' => 20]]),
        ]);

        $scale = $chart->getScale();

        $this->assertSame([70.0, 100.0], [$scale->getMinReal(), $scale->getMaxReal()]);
        $this->assertSame([0, 110], [$scale->getMin(), $scale->getMax()]);
    }

    public function testTheScaleOfAWaterfallCoversRunningTotalsBelowZero(): void
    {
        $chart = new Chart(ChartType::WATERFALL, datasets: [
            new StandardDataset(['points' => ['Start' => 50, 'Loss' => -80, 'Gain' => 10]]),
        ]);

        $scale = $chart->getScale();

        $this->assertSame([-30.0, 50.0], [$scale->getMinReal(), $scale->getMaxReal()]);
    }

    public function testASubclassCanAddItsOwnRulesBeforeRendering(): void
    {
        $chart = new TitledChart(datasets: [new StandardDataset(['points' => ['A' => 1]])]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('A titled chart needs a title.');
        $chart->render();
    }
}

/** Chart that can only be rendered with a title. */
final class TitledChart extends Chart
{
    protected function validate(): void
    {
        if ($this->getTitle() === null) {
            throw new LogicException('A titled chart needs a title.');
        }

        parent::validate();
    }
}
