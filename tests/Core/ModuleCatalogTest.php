<?php

declare(strict_types=1);

/**
 * This file is part of the DigestModules package
 *
 * https://github.com/VitexSoftware/DigestModules/
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace VitexSoftware\DigestModules\Tests\Core;

use PHPUnit\Framework\TestCase;
use VitexSoftware\DigestModules\Core\ModuleCatalog;

/**
 * @covers \VitexSoftware\DigestModules\Core\ModuleCatalog
 */
class ModuleCatalogTest extends TestCase
{
    public function testForPeriodAddsPeriodSpecificModules(): void
    {
        $this->assertArrayNotHasKey('weekly_income_chart', ModuleCatalog::forPeriod('daily'));
        $this->assertArrayHasKey('weekly_income_chart', ModuleCatalog::forPeriod('weekly'));
        $this->assertArrayHasKey('debtors', ModuleCatalog::forPeriod('yearly'));
        $this->assertArrayHasKey('purchase_price_lower_than_sales', ModuleCatalog::all());
    }

    public function testFilterEmptySelectionKeepsEverything(): void
    {
        $modules = ModuleCatalog::forPeriod('weekly');
        $this->assertSame($modules, ModuleCatalog::filter($modules, ''));
        $this->assertSame($modules, ModuleCatalog::filter($modules, null));
        $this->assertSame($modules, ModuleCatalog::filter($modules, ' , '));
    }

    public function testFilterSelectsAndIgnoresUnknown(): void
    {
        $modules = ModuleCatalog::forPeriod('weekly');
        $this->assertSame(
            ['debtors', 'weekly_income_chart'],
            array_keys(ModuleCatalog::filter($modules, 'weekly_income_chart, debtors,nonsense')),
        );
        $this->assertSame(['nonsense'], ModuleCatalog::unknown($modules, 'debtors,nonsense'));
        $this->assertSame(['debtors'], array_keys(ModuleCatalog::filter($modules, ['debtors'])));
    }

    public function testEveryModuleClassExists(): void
    {
        foreach (ModuleCatalog::all() as $id => $class) {
            $this->assertTrue(class_exists($class), $id);
        }
    }
}
