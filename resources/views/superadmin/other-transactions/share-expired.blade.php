<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Unavailable</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4 antialiased">
    <div class="max-w-md w-full rounded-2xl bg-white border border-slate-200 p-8 text-center shadow-lg">
        <div class="w-14 h-14 mx-auto rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center text-2xl mb-4">
            🔒
        </div>
        <h1 class="text-xl font-bold text-slate-900">Report Link Unavailable</h1>
        <p class="text-sm text-slate-600 mt-2">{{ $reason }}</p>
        <p class="text-xs text-slate-400 mt-4">Please contact the sender for a new report link.</p>
    </div>
</body>

</html>

