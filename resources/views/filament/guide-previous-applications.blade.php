<div class="fi-ta-ctn overflow-x-auto rounded-xl border border-gray-200 dark:border-white/10">
    <table class="fi-ta-table w-full text-start">
        <thead>
            <tr class="bg-gray-50 dark:bg-white/5">
                <th class="px-4 py-2 text-sm font-semibold text-gray-600 dark:text-gray-300">تاريخ التقديم</th>
                <th class="px-4 py-2 text-sm font-semibold text-gray-600 dark:text-gray-300">الحالة</th>
                <th class="px-4 py-2 text-sm font-semibold text-gray-600 dark:text-gray-300">سبب الرفض</th>
                <th class="px-4 py-2 text-sm font-semibold text-gray-600 dark:text-gray-300">تاريخ المراجعة</th>
                <th class="px-4 py-2 text-sm font-semibold text-gray-600 dark:text-gray-300">تمت المراجعة بواسطة</th>
                <th class="px-4 py-2 text-sm font-semibold text-gray-600 dark:text-gray-300"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applications as $application)
                <tr class="border-t border-gray-200 dark:border-white/10">
                    <td class="px-4 py-2 text-sm">{{ $application->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-2 text-sm">
                        @php
                            $statusLabel = match ($application->status) {
                                'approved' => 'مقبول',
                                'rejected' => 'مرفوض',
                                default => 'قيد الانتظار',
                            };
                            $statusColor = match ($application->status) {
                                'approved' => 'text-success-600',
                                'rejected' => 'text-danger-600',
                                default => 'text-warning-600',
                            };
                        @endphp
                        <span class="font-medium {{ $statusColor }}">{{ $statusLabel }}</span>
                    </td>
                    <td class="px-4 py-2 text-sm">{{ $application->comment ?: '—' }}</td>
                    <td class="px-4 py-2 text-sm">{{ $application->reviewed_at?->format('Y-m-d H:i') ?? '—' }}</td>
                    <td class="px-4 py-2 text-sm">
                        @if ($application->reviewer)
                            <a
                                href="{{ route('filament.admin.resources.users.view', $application->reviewer) }}"
                                target="_blank"
                                class="text-primary-600 underline"
                            >{{ $application->reviewer->full_name }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-4 py-2 text-sm">
                        <x-filament::button
                            tag="a"
                            href="{{ route('filament.admin.resources.guide-apps.view', $application) }}"
                            target="_blank"
                            icon="heroicon-o-eye"
                            color="gray"
                            size="xs"
                            outlined
                        >
                            عرض التفاصيل
                        </x-filament::button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-4 text-sm text-center text-gray-500 dark:text-gray-400">لا توجد طلبات سابقة.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
