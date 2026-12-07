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

namespace VitexSoftware\DigestModules\Core;

use VitexSoftware\DigestModules\Modules;

/**
 * Single source of truth for the available digest modules.
 *
 * Maps module identifiers to classes and tells which report period a module
 * belongs to, so applications do not need to keep their own lists.
 *
 * @author Vítězslav Dvořák <info@vitexsoftware.cz>
 */
final class ModuleCatalog
{
    /** @var array<string, class-string<ModuleInterface>> modules usable in every period */
    private const UNIVERSAL = [
        'debtors' => Modules\Debtors::class,
        'outcoming_invoices' => Modules\OutcomingInvoices::class,
        'incoming_invoices' => Modules\IncomingInvoices::class,
        'incoming_payments' => Modules\IncomingPayments::class,
        'outcoming_payments' => Modules\OutcomingPayments::class,
        'new_customers' => Modules\NewCustomers::class,
        'without_email' => Modules\WithoutEmail::class,
        'without_tel' => Modules\WithoutTel::class,
        'waiting_income' => Modules\WaitingIncome::class,
        'waiting_payments' => Modules\WaitingPayments::class,
        'reminds' => Modules\Reminds::class,
        'best_sellers' => Modules\BestSellers::class,
        'unmatched_payments' => Modules\UnmatchedPayments::class,
        'unmatched_invoices' => Modules\UnmatchedInvoices::class,
        'outcoming_invoices_hidden' => Modules\OutcomingInvoicesHiddenToCustomer::class,
    ];

    /** @var array<string, array<string, class-string<ModuleInterface>>> modules bound to one period */
    private const PERIODIC = [
        'daily' => [],
        'weekly' => [
            'weekly_income_chart' => Modules\Weekly\WeeklyIncomeChart::class,
        ],
        'monthly' => [
            'daily_income_chart' => Modules\Monthly\DailyIncomeChart::class,
        ],
        'yearly' => [],
        'alltime' => [
            'purchase_price_lower_than_sales' => Modules\AllTime\PurchasePriceLowerThanSales::class,
        ],
    ];

    /**
     * Modules available for given period (universal ones plus the period specific).
     *
     * @param string $period daily|weekly|monthly|yearly|alltime
     *
     * @return array<string, class-string<ModuleInterface>> id => class
     */
    public static function forPeriod(string $period): array
    {
        return self::UNIVERSAL + (self::PERIODIC[$period] ?? []);
    }

    /**
     * Every known module regardless of period.
     *
     * @return array<string, class-string<ModuleInterface>> id => class
     */
    public static function all(): array
    {
        $all = self::UNIVERSAL;

        foreach (self::PERIODIC as $modules) {
            $all += $modules;
        }

        return $all;
    }

    /**
     * Restrict modules to the selected ones.
     *
     * An empty selection means "no restriction" so existing setups keep
     * producing the full report. Unknown identifiers are ignored.
     *
     * @param array<string, class-string<ModuleInterface>> $modules   id => class
     * @param null|array<string>|string                    $selection comma separated list or array of ids
     *
     * @return array<string, class-string<ModuleInterface>>
     */
    public static function filter(array $modules, $selection): array
    {
        $ids = \is_array($selection) ? $selection : explode(',', (string) $selection);
        $ids = array_filter(array_map('trim', $ids), static fn (string $id): bool => $id !== '');

        if ($ids === []) {
            return $modules;
        }

        return array_intersect_key($modules, array_flip($ids));
    }

    /**
     * Identifiers in the selection which are not modules of the given set.
     *
     * @param array<string, class-string<ModuleInterface>> $modules
     * @param null|array<string>|string                    $selection
     *
     * @return array<string>
     */
    public static function unknown(array $modules, $selection): array
    {
        $ids = \is_array($selection) ? $selection : explode(',', (string) $selection);
        $ids = array_filter(array_map('trim', $ids), static fn (string $id): bool => $id !== '');

        return array_values(array_diff($ids, array_keys($modules)));
    }
}
