<?php

namespace App\Support\PowerGrid;

use PowerComponents\LivewirePowerGrid\Themes\Tailwind;

/**
 * The application's house style for every PowerGrid table.
 *
 * Extends the stock Tailwind theme (so the framework's blade views are reused —
 * we keep $name = 'tailwind') and only overrides the class strings for the
 * table shell, header, body rows and footer to give a cleaner, roomier card:
 * a single rounded bordered surface, an uppercase muted header bar, generous
 * cell padding and a soft row hover. Dark mode keeps referencing the navy-tinted
 * `pg-primary` scale defined in resources/css/app.css so it stays consistent
 * with the rest of the dark UI.
 */
final class AppTheme extends Tailwind
{
    /**
     * @return array<string, array<string, string>>
     */
    public function table(): array
    {
        return [
            'layout' => [
                'base' => 'align-middle inline-block min-w-full w-full',
                'div' => 'rounded-t-xl relative overflow-hidden border-x border-t border-zinc-200 bg-white shadow-sm dark:bg-pg-primary-700 dark:border-pg-primary-600',
                // Navy (pg-primary-800) to match the data rows — NOT primary-800,
                // which is gold and shows through the empty-state row as brown.
                'table' => 'min-w-full dark:!bg-pg-primary-800',
                'container' => 'overflow-x-auto',
                'actions' => 'flex gap-2',
            ],

            'header' => [
                'thead' => 'bg-zinc-50 dark:bg-pg-primary-900',
                'tr' => '',
                'th' => 'px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 whitespace-nowrap dark:text-pg-primary-300',
                'thAction' => '!font-semibold',
            ],

            'body' => [
                'tbody' => 'text-zinc-700 dark:text-pg-primary-200',
                'tbodyEmpty' => '',
                'tr' => 'border-b border-zinc-100 hover:bg-zinc-50 transition-colors dark:border-pg-primary-600 dark:bg-pg-primary-800 dark:hover:bg-pg-primary-700',
                'td' => 'px-6 py-4 whitespace-nowrap text-sm text-zinc-600 dark:text-pg-primary-200',
                'tdEmpty' => 'px-6 py-4 whitespace-nowrap dark:text-pg-primary-200',
                'tdSummarize' => 'px-6 py-4 whitespace-nowrap dark:text-pg-primary-200 text-sm text-pg-primary-600 text-right space-y-2',
                'trSummarize' => '',
                'tdFilters' => '',
                'trFilters' => '',
                'tdActionsContainer' => 'flex gap-2',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function footer(): array
    {
        return [
            'view' => $this->root().'.footer',
            'select' => 'appearance-none !bg-none focus:ring-primary-600 focus-within:focus:ring-primary-600 focus-within:ring-primary-600 dark:focus-within:ring-primary-600 flex rounded-md ring-1 transition focus-within:ring-2 dark:ring-pg-primary-600 dark:text-pg-primary-300 text-gray-600 ring-gray-300 dark:bg-pg-primary-800 bg-white dark:placeholder-pg-primary-400 rounded-md border-0 bg-transparent py-1.5 px-4 pr-7 ring-0 placeholder:text-gray-400 focus:outline-none sm:text-sm sm:leading-6 w-auto',
            'footer' => 'border-x border-b rounded-b-xl border-zinc-200 bg-white shadow-sm dark:bg-pg-primary-700 dark:border-pg-primary-600',
            'footer_with_pagination' => 'md:flex md:flex-row w-full items-center py-3 px-4 bg-white overflow-y-auto relative dark:bg-pg-primary-900',
        ];
    }
}
