<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-6">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-gray-950 dark:text-white">
                    Employee Engagement Analytics / 社員エンゲージメント分析
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Tracking public card views, contact button clicks, vCard downloads, and QR Code downloads.
                    Counts show button clicks or downloads, not guaranteed completed conversations.
                </p>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach(\App\Filament\Widgets\EmployeeAnalyticsOverview::getAnalyticsStats() as $stat)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                        <div class="text-sm font-medium text-gray-600 dark:text-gray-400">
                            {{ $stat['label'] }}
                        </div>
                        <div class="mt-2 text-3xl font-bold text-gray-950 dark:text-white">
                            {{ number_format($stat['total']) }}
                        </div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Last 30 days / 過去30日: {{ number_format($stat['last_30_days']) }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid gap-4 xl:grid-cols-2">
                @foreach(\App\Filament\Widgets\EmployeeAnalyticsOverview::getTopEmployeesByEvent() as $group)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h3 class="text-sm font-bold text-gray-950 dark:text-white">
                                {{ $group['label'] }}
                            </h3>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                Top 10
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
                                <thead>
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                        <th class="whitespace-nowrap px-2 py-2">#</th>
                                        <th class="whitespace-nowrap px-2 py-2">Employee / 社員</th>
                                        <th class="whitespace-nowrap px-2 py-2">Branch / 支店</th>
                                        <th class="whitespace-nowrap px-2 py-2">Title / 役職</th>
                                        <th class="whitespace-nowrap px-2 py-2 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    @forelse($group['rows'] as $index => $row)
                                        <tr>
                                            <td class="whitespace-nowrap px-2 py-2 text-gray-500 dark:text-gray-400">
                                                {{ $index + 1 }}
                                            </td>
                                            <td class="px-2 py-2">
                                                <div class="font-semibold text-gray-950 dark:text-white">
                                                    {{ $row['employee_name'] }}
                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $row['employee_code'] }} · {{ $row['department'] }}
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-2 py-2 text-gray-700 dark:text-gray-300">
                                                {{ $row['branch'] }}
                                            </td>
                                            <td class="whitespace-nowrap px-2 py-2 text-gray-700 dark:text-gray-300">
                                                {{ $row['title'] }}
                                            </td>
                                            <td class="whitespace-nowrap px-2 py-2 text-right font-bold text-gray-950 dark:text-white">
                                                {{ number_format($row['total']) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-2 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                                No analytics data yet / 分析データはまだありません
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
