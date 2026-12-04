<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger Report — {{ $account->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Inter', 'Noto Serif Bengali', 'Nikosh', 'NikoshBAN', system-ui, -apple-system, sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        tr, .avoid-break {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .print-container { box-shadow: none !important; border: none !important; }
            @if (!empty($isShared) && empty($allowDownload))
                #reportContent { display: none !important; }
            @endif
        }
        @if (!empty($isShared) && empty($allowScreenshot))
            .no-screenshot {
                user-select: none;
                -webkit-user-select: none;
                -moz-user-select: none;
            }
        @endif
    </style>
</head>

<body class="{{ !empty($isShared) ? 'bg-[#525659] m-0 p-0 overflow-hidden' : 'bg-slate-100 text-slate-900 antialiased py-8 px-4' }}">
    @if (!empty($isShared))
        <div id="pdfLoadingScreen" class="fixed inset-0 z-50 bg-[#525659] flex flex-col items-center justify-center text-white gap-3">
            <div class="w-10 h-10 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
            <div class="text-sm font-semibold">Loading PDF Report...</div>
        </div>
        <iframe id="pdfViewerFrame" class="w-screen h-screen border-0 hidden"></iframe>
    @endif
    <div class="{{ !empty($isShared) ? 'fixed -left-[9999px] top-0 w-[210mm]' : 'max-w-4xl mx-auto' }}">
        <!-- Action Bar -->
        <div class="no-print flex flex-wrap items-center justify-between gap-3 mb-5">
            @if (empty($isShared))
                <a href="{{ route('superadmin.other-transactions.show', array_merge(['account' => $account], request()->query())) }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    ← Back to Account
                </a>
            @else
                <div class="inline-flex flex-wrap items-center gap-2 rounded-lg bg-amber-50 border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-800">
                    <span>🔒 Shared Snapshot • Valid until {{ $expiresAt->format('d M, Y h:i A') }}</span>
                    @if (!empty($maxViews))
                        <span>• Views: {{ $viewCount }} / {{ $maxViews }}</span>
                    @endif
                </div>
            @endif

            @if (empty($isShared) || !empty($allowDownload))
                <div class="flex items-center gap-2">
                    <button type="button" onclick="downloadPdf()" id="downloadPdfBtn"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                        ⬇ Download PDF
                    </button>
                    <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                        🖨️ Print
                    </button>
                </div>
            @endif
        </div>

        <!-- Report Sheet -->
        <div id="reportContent" class="print-container rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden {{ !empty($isShared) && empty($allowScreenshot) ? 'no-screenshot' : '' }}">
            <!-- Colorful Header Banner -->
            <div class="bg-gradient-to-r from-indigo-700 via-indigo-600 to-violet-600 px-6 py-4 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        @if ($account->logo_path)
                            <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                                class="w-16 h-16 rounded-xl object-cover border-2 border-white/30 bg-white">
                        @else
                            <div class="w-16 h-16 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-2xl font-bold text-white">
                                {{ mb_substr($account->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <span class="inline-block rounded-full bg-white/20 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-white">
                                {{ $account->type === 'organization' ? 'Organization' : 'Person' }} • Official Ledger Report
                            </span>
                            <h1 class="text-2xl font-bold text-white mt-1">{{ $account->name }}</h1>
                            @if ($account->address)
                                <p class="text-xs text-indigo-100 mt-0.5">{{ $account->address }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="text-left sm:text-right text-xs text-indigo-100 space-y-1">
                        <div>Generated: <span class="font-semibold text-white">{{ now()->format('d M, Y') }}</span></div>
                        @if ($filters['category'] !== '')
                            <div>Category: <span class="font-semibold text-white">{{ $filters['category'] === '__uncategorized__' ? 'Uncategorized' : $filters['category'] }}</span></div>
                        @endif
                        @if ($filters['month'] !== '')
                            <div>Month: <span class="font-semibold text-white">{{ \Carbon\Carbon::createFromFormat('Y-m', $filters['month'])->format('F Y') }}</span></div>
                        @endif
                        @if ($filters['from_date'] !== '' || $filters['to_date'] !== '')
                            <div>Period: <span class="font-semibold text-white">{{ $filters['from_date'] ?: 'Start' }} to {{ $filters['to_date'] ?: 'Present' }}</span></div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-5">
                <!-- Colorful Summary Cards -->
                <div class="avoid-break grid grid-cols-1 sm:grid-cols-{{ $openingBalance !== null ? '5' : '3' }} gap-2.5 mb-4">
                    @if ($openingBalance !== null)
                        <div class="rounded-lg border border-amber-200 bg-amber-50/80 p-3">
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-amber-700">Prev. Closing</div>
                            <div class="text-base font-bold {{ $openingBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mt-0.5">
                                ৳ {{ number_format($openingBalance, 2) }}
                            </div>
                        </div>
                    @endif
                    <div class="rounded-lg border border-rose-200 bg-rose-50/80 p-3">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-rose-600">Total Expense</div>
                        <div class="text-base font-bold text-rose-700 mt-0.5">৳ {{ number_format($totalExpense, 2) }}</div>
                    </div>
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50/80 p-3">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-emerald-600">Total Receive</div>
                        <div class="text-base font-bold text-emerald-700 mt-0.5">৳ {{ number_format($totalReceive, 2) }}</div>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-600">Period Net</div>
                        <div class="text-base font-bold {{ $netBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mt-0.5">
                            ৳ {{ number_format($netBalance, 2) }}
                        </div>
                    </div>
                    @if ($openingBalance !== null)
                        <div class="rounded-lg border border-indigo-200 bg-indigo-50/80 p-3">
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-indigo-700">Closing Balance</div>
                            <div class="text-base font-bold {{ $closingBalance >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mt-0.5">
                                ৳ {{ number_format($closingBalance, 2) }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Category Summary -->
                @if ($categorySummary->isNotEmpty())
                    <div class="mb-7">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-indigo-700 mb-2.5">Category-wise Summary</h2>
                        <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full min-w-[480px] text-left text-xs border-collapse">
                            <thead class="bg-indigo-50 text-indigo-900 uppercase">
                                <tr>
                                    <th class="py-2.5 px-3 border-b border-indigo-100">Category</th>
                                    <th class="py-2.5 px-3 border-b border-indigo-100 text-center">Entries</th>
                                    <th class="py-2.5 px-3 border-b border-indigo-100 text-right">Expense (৳)</th>
                                    <th class="py-2.5 px-3 border-b border-indigo-100 text-right">Receive (৳)</th>
                                    <th class="py-2.5 px-3 border-b border-indigo-100 text-right">Net (৳)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($categorySummary as $row)
                                    <tr class="{{ $loop->even ? 'bg-slate-50/60' : 'bg-white' }}">
                                        <td class="py-2 px-3 font-semibold text-slate-800">{{ $row['category'] }}</td>
                                        <td class="py-2 px-3 text-center text-slate-500">{{ $row['count'] }}</td>
                                        <td class="py-2 px-3 text-right font-medium text-rose-700">{{ number_format($row['expense'], 2) }}</td>
                                        <td class="py-2 px-3 text-right font-medium text-emerald-700">{{ number_format($row['receive'], 2) }}</td>
                                        <td class="py-2 px-3 text-right font-bold {{ $row['net'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                            {{ number_format($row['net'], 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>
                    </div>
                @endif

                <!-- Transactions Table -->
                <h2 class="text-xs font-bold uppercase tracking-wider text-indigo-700 mb-2.5">Detailed Transactions</h2>
                <div class="overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[560px] table-fixed text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-xs font-semibold uppercase text-white">
                            <th class="w-[6%] py-2 px-2.5">#</th>
                            <th class="w-[15%] py-2 px-2.5">Date</th>
                            <th class="w-[13%] py-2 px-2.5">Type</th>
                            <th class="w-[50%] py-2 px-2.5">Category &amp; Note</th>
                            <th class="w-[16%] py-2 px-2.5 text-right">Amount (৳)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($transactions as $index => $transaction)
                            <tr class="{{ $loop->even ? 'bg-indigo-50/25' : 'bg-white' }}">
                                <td class="py-1.5 px-2.5 text-slate-500 align-top text-[11px]">{{ $index + 1 }}</td>
                                <td class="py-1.5 px-2.5 whitespace-nowrap text-slate-700 align-top text-[11px]">
                                    {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M, Y') : '—' }}
                                </td>
                                <td class="py-1.5 px-2.5 whitespace-nowrap align-top">
                                    @if ($transaction->type === 'expense')
                                        <span class="inline-block rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-semibold text-rose-700">Expense</span>
                                    @else
                                        <span class="inline-block rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Receive</span>
                                    @endif
                                </td>
                                <td class="py-1.5 px-2.5 align-top">
                                    <div class="font-semibold text-slate-800 text-[11px]">{{ $transaction->category ?: 'Uncategorized' }}</div>
                                    @if ($transaction->note)
                                        <div class="text-[10px] text-slate-500 leading-tight mt-0.5">{{ $transaction->note }}</div>
                                    @endif
                                </td>
                                <td class="py-1.5 px-2.5 whitespace-nowrap text-right font-bold align-top text-xs {{ $transaction->type === 'expense' ? 'text-rose-700' : 'text-emerald-700' }}">
                                    {{ number_format($transaction->amount, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>

                <!-- Report Footer -->
                <div class="avoid-break mt-6 pt-4 border-t border-slate-200 flex items-center justify-between text-[11px] text-slate-500">
                    <div>Official Ledger Statement • {{ $account->name }}</div>
                    <div>Printed on {{ now()->format('d M, Y h:i A') }}</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        @if (!empty($isShared) && empty($allowScreenshot))
            document.addEventListener('contextmenu', e => e.preventDefault());
            document.addEventListener('keydown', e => {
                if (
                    e.key === 'PrintScreen' ||
                    e.key === 'F12' ||
                    (e.ctrlKey && ['p', 's', 'u', 'c'].includes(e.key.toLowerCase())) ||
                    (e.ctrlKey && e.shiftKey && ['i', 'j', 's', 'c'].includes(e.key.toLowerCase()))
                ) {
                    e.preventDefault();
                }
            });
            window.addEventListener('blur', () => {
                document.getElementById('reportContent').style.filter = 'blur(12px)';
            });
            window.addEventListener('focus', () => {
                document.getElementById('reportContent').style.filter = 'none';
            });
        @endif

        function downloadPdf() {
            const btn = document.getElementById('downloadPdfBtn');
            const element = document.getElementById('reportContent');
            btn.disabled = true;
            btn.textContent = 'Generating PDF...';

            const opt = {
                margin: [6, 6, 6, 6],
                filename: @json(\Illuminate\Support\Str::slug($account->name) . '-ledger-report.pdf'),
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak: { mode: ['css', 'legacy'] }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                btn.disabled = false;
                btn.textContent = '⬇ Download PDF';
            });
        }

        @if (!empty($isShared))
            window.addEventListener('load', () => {
                const element = document.getElementById('reportContent');
                const opt = {
                    margin: [6, 6, 6, 6],
                    filename: @json(\Illuminate\Support\Str::slug($account->name) . '-ledger-report.pdf'),
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2, useCORS: true },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
                    pagebreak: { mode: ['css', 'legacy'] }
                };
                html2pdf().set(opt).from(element).outputPdf('bloburl').then((pdfUrl) => {
                    const frame = document.getElementById('pdfViewerFrame');
                    const loader = document.getElementById('pdfLoadingScreen');
                    frame.src = pdfUrl + (@json(empty($allowDownload)) ? '#toolbar=0&navpanes=0' : '');
                    frame.classList.remove('hidden');
                    loader.classList.add('hidden');
                });
            });
        @endif
    </script>
</body>

</html>
