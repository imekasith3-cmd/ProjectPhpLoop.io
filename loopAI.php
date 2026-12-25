<?php
function sequence($start, $end, $step = 1) { $out = []; for ($i = $start; $i <= $end; $i += $step) $out[] = $i; return implode(', ', $out); }
$while = []; $i = 1; while ($i <= 20) { $while[] = $i; $i++; }
$doWhile = []; $i = 1; do { $doWhile[] = $i; $i++; } while ($i <= 20);
$stepSums = []; $sum = 0; for ($i = 1; $i <= 10; $i++) { $sum += $i; $stepSums[] = "1 to $i = $sum"; }
$evenSum = 0; for ($i = 0; $i <= 100; $i += 2) $evenSum += $i;
$oddSum = 0; for ($i = 1; $i <= 100; $i += 2) $oddSum += $i;
$factorial = 1; for ($i = 1; $i <= 5; $i++) $factorial *= $i;
$cards = [
 ['While Loop: 1–20', implode(', ', $while)],
 ['Do-While Loop: 1–20', implode(', ', $doWhile)],
 ['For Loop: 1–20', sequence(1,20)],
 ['Even Numbers: 0–20', sequence(0,20,2)],
 ['Odd Numbers: 1–20', sequence(1,20,2)],
 ['Multiples of 5: 5–20', sequence(5,20,5)],
 ['Sum: 1–10 (Step by Step)', implode(' | ', $stepSums)],
 ['Sum of Evens: 0–100', (string)$evenSum],
 ['Sum of Odds: 1–100', (string)$oddSum],
 ['Factorial: 5!', '5! = '.$factorial],
 ['Table of 2', implode(' | ', array_map(fn($i) => "2 × $i = ".(2*$i), range(1,10)))],
];
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>PHP Loop Structure</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-100 text-slate-800"><main class="mx-auto max-w-7xl px-4 py-10">
<header class="mb-8 rounded-2xl bg-indigo-700 p-8 text-white shadow-lg"><h1 class="text-3xl font-bold">PHP Loop Structure</h1><p class="mt-2 text-indigo-100">Practice while, do-while, for, sums, factorial, and nested loops.</p></header>
<div class="mb-8 rounded-xl border border-amber-300 bg-amber-50 p-5"><h2 class="font-bold text-amber-900">Educational Simulation</h2><p class="mt-1 text-amber-800">This page is an educational simulation, not a real bank approval model. It does not make financial decisions.</p></div>
<section class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3" aria-label="Loop examples">
<?php foreach ($cards as [$title, $result]): ?>
<article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200"><h2 class="mb-3 text-lg font-semibold text-indigo-700"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2><p class="break-words rounded-lg bg-slate-50 p-4 font-mono text-sm leading-7"><?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?></p></article>
<?php endforeach; ?>
<article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 md:col-span-2 xl:col-span-3"><h2 class="mb-4 text-lg font-semibold text-indigo-700">Nested Loop: Multiplication Table (2–10)</h2><div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
<?php for ($row = 2; $row <= 10; $row++): ?><div class="rounded-xl bg-indigo-50 p-4"><h3 class="mb-2 font-bold text-indigo-800">Table of <?= $row ?></h3><?php for ($col = 1; $col <= 10; $col++): ?><p class="font-mono text-sm leading-7"><?= "$row × $col = " . ($row * $col) ?></p><?php endfor; ?></div><?php endfor; ?>
</div></article></section>
<section class="mt-8 rounded-2xl bg-white p-6 shadow-sm"><h2 class="text-xl font-bold text-indigo-700">Assignment 1: While Loop</h2><p class="mt-2">Try writing a PHP while loop that prints numbers from 1 to 20. Attempt it before viewing the solution.</p><details class="mt-4 rounded-lg bg-slate-50 p-4"><summary class="cursor-pointer font-semibold">Hint 1</summary><p class="mt-2">Start with <code>$i = 1</code> and repeat while <code>$i &lt;= 20</code>.</p></details><details class="mt-3 rounded-lg bg-slate-50 p-4"><summary class="cursor-pointer font-semibold">Show complete solution (after attempting)</summary><pre class="mt-3 overflow-x-auto text-sm"><code>&lt;?php
$i = 1;
while ($i &lt;= 20) {
    echo $i . " ";
    $i++;
}
?&gt;</code></pre></details></section>
<footer class="mt-8 text-center text-sm text-slate-500">PHP Loop Structure • Educational practice</footer></main></body></html>
