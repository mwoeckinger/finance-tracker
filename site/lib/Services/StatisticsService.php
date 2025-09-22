<?php

namespace Services;

use Repository\Impl\BookingManager_mysqlpdo as BookingManager;

class StatisticsService {

    public static function getStatistics(int $userId, int $selectedYear, ?int $selectedMonth): array {
        $availableYears = BookingManager::getAvailableYears($userId);
        $availableMonths = BookingManager::getAvailableMonthsForYear($userId, $selectedYear);

        $fromMonth = $selectedMonth ?: 1;
        $toMonth = $selectedMonth ?: 12;

        $monthly = BookingManager::getMonthlySummary($userId, $fromMonth, $toMonth, $selectedYear, $selectedYear);
        $labels = array_keys($monthly);
        $income = array_column($monthly, 'income');
        $expenses = array_column($monthly, 'expenses');
        $balance = array_column($monthly, 'balance');

        $categorySums = BookingManager::getCategorySumsForMonth($userId, $selectedYear, $selectedMonth);
        $expensesCategorySums = array_filter($categorySums, fn($sum) => $sum < 0);
        $expensesCategorySums = array_map('abs', $expensesCategorySums);

        return [
            'availableYears' => $availableYears,
            'availableMonths' => $availableMonths,
            'labels' => $labels,
            'income' => $income,
            'expenses' => $expenses,
            'balance' => $balance,
            'expensesCategorySums' => $expensesCategorySums,
            'incomeTotal' => array_sum($income),
            'expensesTotal' => array_sum($expenses),
            'balanceTotal' => array_sum($balance)
        ];
    }
}