<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Tech Store') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

<header class="bg-slate-900 text-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <h1 class="text-2xl font-bold tracking-tight">
            &#128187; <span class="text-indigo-400">Byte</span>Bazaar Tech Store
        </h1>
        <nav class="text-sm text-slate-300 space-x-4">
            <a href="index.php" class="hover:text-white">Catalog</a>
            <a href="#" class="hover:text-white">Deals</a>
            <a href="#" class="hover:text-white">Contact</a>
        </nav>
    </div>
</header>

<main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
