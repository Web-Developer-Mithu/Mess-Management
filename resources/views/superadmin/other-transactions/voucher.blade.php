<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher #{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }} — {{ $account->name }}</title>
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
        @page {
            size: A4 landscape;
            margin: 8mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .a4-sheet { box-shadow: none !important; border: none !important; margin: 0 !important; width: 100% !important; }
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-900 antialiased py-6 px-4">
    <div class="max-w-[297mm] mx-auto">
        <!-- Action Bar -->
        <div class="no-print flex items-center justify-between gap-3 mb-4">
            <a href="{{ route('superadmin.other-transactions.show', $account) }}"
                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                ← Back to Account
            </a>
            <div class="flex items-center gap-2">
                <button type="button" onclick="downloadVoucherPdf()" id="downloadVoucherBtn"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                    ⬇ Download PDF
                </button>
                <button type="button" onclick="window.print()"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                    🖨️ Print Voucher
                </button>
            </div>
        </div>

        <!-- Single A4 Landscape Sheet with 2 Side-by-Side Parts -->
        <div id="voucherSheet" class="a4-sheet bg-white rounded-xl shadow-lg border border-slate-200 p-5">
            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_1fr] gap-4 items-stretch">
                @foreach (['Office Copy', 'Party / Receiver Copy'] as $copyLabel)
                    <div class="rounded-xl border-2 {{ $transaction->type === 'expense' ? 'border-rose-200' : 'border-emerald-200' }} overflow-hidden flex flex-col justify-between">
                    <!-- Header -->
                    <div class="bg-gradient-to-r {{ $transaction->type === 'expense' ? 'from-rose-700 to-indigo-700' : 'from-emerald-700 to-teal-600' }} px-5 py-3 text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            @if ($account->logo_path)
                                <img src="{{ asset('storage/' . $account->logo_path) }}" alt="{{ $account->name }}"
                                    class="w-10 h-10 rounded-lg object-cover border border-white/30 bg-white">
                            @endif
                            <div>
                                <div class="text-sm font-bold leading-tight">{{ $account->name }}</div>
                                @if ($account->address)
                                    <div class="text-[10px] text-white/80">{{ $account->address }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-block rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider">
                                {{ $copyLabel }}
                            </span>
                            <div class="text-xs font-bold mt-0.5">
                                {{ $transaction->type === 'expense' ? 'PAYMENT VOUCHER' : 'RECEIPT VOUCHER' }}
                            </div>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="p-4 text-xs space-y-3">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                            <div>
                                <span class="text-slate-500">Voucher No:</span>
                                <span class="font-bold text-slate-900 ml-1">#TXN-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500">Date:</span>
                                <span class="font-semibold text-slate-900 ml-1">
                                    {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M, Y') : '—' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-slate-500">Category:</span>
                                <span class="font-semibold text-indigo-700 ml-1">{{ $transaction->category ?: 'Uncategorized' }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4 items-center bg-slate-50 rounded-lg p-3 border border-slate-100">
                            <div class="col-span-2">
                                <div class="text-[10px] font-semibold uppercase text-slate-400">Description / Note</div>
                                <div class="text-xs font-medium text-slate-800 mt-0.5">
                                    {{ $transaction->note ?: '—' }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-[10px] font-semibold uppercase text-slate-400">Amount</div>
                                <div class="text-lg font-bold {{ $transaction->type === 'expense' ? 'text-rose-700' : 'text-emerald-700' }}">
                                    ৳ {{ number_format($transaction->amount, 2) }}
                                </div>
                            </div>
                        </div>

                        <!-- Signatures -->
                        <div class="pt-6 grid grid-cols-2 gap-8 text-center text-[11px] text-slate-600">
                            <div>
                                <div class="border-t border-slate-300 pt-1 mx-6">Prepared By</div>
                            </div>
                            <div>
                                <div class="border-t border-slate-300 pt-1 mx-6">Received / Approved By</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($loop->first)
                    <div class="hidden md:flex flex-col items-center justify-center text-slate-400 text-[10px] select-none px-1">
                        <span>✂</span>
                        <div class="flex-1 border-l border-dashed border-slate-300 my-2"></div>
                        <span class="writing-mode-vertical">Cut</span>
                        <div class="flex-1 border-l border-dashed border-slate-300 my-2"></div>
                    </div>
                @endif
            @endforeach
            </div>
        </div>
    </div>

    <script>
        function downloadVoucherPdf() {
            const btn = document.getElementById('downloadVoucherBtn');
            const element = document.getElementById('voucherSheet');
            btn.disabled = true;
            btn.textContent = 'Generating...';

            const opt = {
                margin: [6, 6, 6, 6],
                filename: 'voucher-{{ str_pad($transaction->id, 4, "0", STR_PAD_LEFT) }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                btn.disabled = false;
                btn.textContent = '⬇ Download PDF';
            });
        }
    </script>
</body>

</html>

