<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inventaris Barang</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<style type="text/tailwindcss">
  body { @apply bg-slate-100 text-slate-800; }
  .shell { @apply min-h-screen md:flex; }
  .sidebar { @apply bg-indigo-950 text-indigo-100 p-4 md:w-60 md:shrink-0; }
  .brand { @apply text-xl font-bold text-amber-300 mb-3; }
  .sidebar nav { @apply flex flex-wrap gap-1 md:flex-col; }
  .sidebar a { @apply rounded-lg px-3 py-2 hover:bg-indigo-800; }
  .sidebar a.active { @apply bg-amber-300 text-indigo-950 font-semibold; }
  .content { @apply flex-1 w-full max-w-6xl p-4 md:p-8; }
  h2 { @apply text-2xl font-bold; }  h3 { @apply font-semibold mb-2; }
  .page-head { @apply flex flex-wrap items-center justify-between gap-3 mb-4; }
  .card, .auth-card, .profile-card, .welcome-card { @apply bg-white rounded-xl border border-slate-200 p-4 md:p-6 mb-4; }
  .welcome-card { @apply border-l-8 border-l-amber-400; }
  .auth-container { @apply mx-auto max-w-md md:pt-10; }
  label { @apply block text-sm font-medium mt-3; }
  input, select, textarea { @apply mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500; }
  .btn, button[type=submit] { @apply inline-block rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800 mt-2; }
  .auth-card button { @apply w-full mt-5; }
  .auth-link { @apply mt-4 text-center text-sm; }  .auth-link a { @apply text-indigo-700 underline; }
  .btn-ghost { @apply bg-slate-200 text-slate-800 hover:bg-slate-300; }
  .btn-danger { @apply bg-red-600 hover:bg-red-700; }
  .btn:disabled { @apply bg-slate-200 text-slate-400 cursor-not-allowed; }
  .alert { @apply rounded-lg border p-3 my-3; }
  .alert.ok { @apply border-emerald-300 bg-emerald-50 text-emerald-800; }
  .alert.err, .error-text { @apply text-red-700; }  .alert.err { @apply border-red-300 bg-red-50; }
  .filters { @apply grid gap-2 md:grid-cols-[2fr_1fr]; }
  #status { @apply my-3 text-sm text-slate-500; }
  .profile-item { @apply flex justify-between gap-3 border-b py-2; }
  .logout-button { @apply btn btn-danger mt-4; }
  .thumb, .current img { @apply h-14 w-14 rounded-lg object-cover; }
  table.data, table.data tbody, table.data tr, table.data td { @apply block w-full; }
  table.data thead { @apply hidden; }
  table.data tr { @apply rounded-lg border border-slate-200 p-3 mb-3; }
  table.data td { @apply flex justify-between gap-3 py-1 before:content-[attr(data-label)] before:text-slate-500; }
  table.data td.actions { @apply justify-end items-center; }
  @screen lg {
    table.data { display: table; }  table.data thead { display: table-header-group; }
    table.data tbody { display: table-row-group; }  table.data tr { display: table-row; }
    table.data th { @apply text-left text-sm text-slate-500 p-2 border-b; }
    table.data td { display: table-cell; width: auto; @apply p-2 border-b before:content-none align-middle; }
    table.data td.actions form { @apply inline-block ml-1; }
  }
  #pagination { @apply mt-4 flex flex-wrap items-center justify-center gap-3 text-sm; }
  .site-footer { @apply p-4 text-center text-xs text-slate-400; }
</style>
</head>
<body>
<div class="shell">
<?php include __DIR__ . "/sidebar.php"; ?>
<div class="flex-1">
<main class="content">
<?php if (!empty($_SESSION["flash"])): ?>
  <div class="alert <?= e($_SESSION["flash"]["type"]) ?>"><?= e($_SESSION["flash"]["msg"]) ?></div>
  <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>
