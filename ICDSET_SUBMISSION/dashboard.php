<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: index.php', true, 303);
  exit;
}

function h(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ICDSET 2026 Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      :root {
        --nu-blue: #00348f;
        --nu-gold: #f2b705;
        --page-bg: #f5f6f8;
      }
      html,
      body {
        font-family: "Inter", sans-serif;
        background: var(--page-bg);
      }
    </style>
  </head>
  <body class="min-h-screen text-slate-900">
    <header class="border-b border-slate-200 bg-white">
      <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-6 md:px-6">
        <div class="flex items-center gap-4">
          <div class="flex items-end gap-2">
            <p class="text-3xl font-black text-[color:var(--nu-blue)]">ICDSET</p>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--nu-gold)] mb-1">
              2026
            </p>
          </div>
          <div class="hidden border-l border-slate-200 pl-4 md:block">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">
              Conference System
            </p>
            <p class="text-sm font-semibold text-slate-700">National University - Lipa</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <span class="hidden text-sm text-slate-600 md:inline">Hello! <?php echo h($_SESSION['first_name']); ?></span>
          <div class="group relative flex h-10 w-10 cursor-pointer items-center justify-center bg-[color:var(--nu-blue)]/10 text-[color:var(--nu-blue)]">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 24 24"
              fill="currentColor"
              class="h-5 w-5"
              aria-hidden="true"
            >
              <path
                d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 1.5c-4.11 0-7.5 2.37-7.5 5.25a.75.75 0 0 0 .75.75h13.5a.75.75 0 0 0 .75-.75c0-2.88-3.39-5.25-7.5-5.25Z"
              />
            </svg>
            <div class="absolute right-0 top-full hidden w-32 border border-slate-200 bg-white shadow-md group-hover:block">
              <a href="logout.php" class="block px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-[color:var(--nu-blue)]">
                Logout
              </a>
            </div>
          </div>
        </div>
      </div>
      <nav class="border-t border-slate-200">
        <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center gap-6 px-4 py-3 text-sm font-semibold uppercase tracking-[0.12em] text-slate-600 md:px-6">
          <a href="dashboard.php" class="text-[color:var(--nu-blue)]">Dashboard</a>
          <a href="submit-paper.php" class="hover:text-[color:var(--nu-blue)]">My Submission</a>
          <a href="#" class="hover:text-[color:var(--nu-blue)]">My Registrations</a>
          <a href="#" class="hover:text-[color:var(--nu-blue)]">Payment</a>
          <a href="#" class="hover:text-[color:var(--nu-blue)]">Invoice</a>
        </div>
      </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-10 md:px-6">
      <section aria-labelledby="dashboard-title">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Home</p>
            <h1 id="dashboard-title" class="mt-2 text-2xl font-semibold text-slate-900">
              Overview
            </h1>
          </div>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
          <article class="border border-slate-200 bg-white p-5 shadow-sm">
            <a href="submit-paper.php" class="flex items-start justify-between">
              <div>
                <h2 class="text-lg font-semibold text-[color:var(--nu-blue)]">Paper Submission</h2>
                <p class="mt-2 text-sm text-slate-600">Manage your papers</p>
              </div>
              <span class="flex h-10 w-10 items-center justify-center bg-[color:var(--nu-blue)]/10 text-[color:var(--nu-blue)]">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  class="h-5 w-5"
                  aria-hidden="true"
                >
                  <path
                    d="M6.75 3A1.75 1.75 0 0 0 5 4.75v14.5A1.75 1.75 0 0 0 6.75 21h10.5A1.75 1.75 0 0 0 19 19.25V8.06a1.75 1.75 0 0 0-.51-1.24l-3.31-3.31A1.75 1.75 0 0 0 13.94 3H6.75Zm7.5 1.81L18.19 8h-3.44a.5.5 0 0 1-.5-.5V4.81Z"
                  />
                </svg>
              </span>
            </a>
          </article>
          <article class="border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <div>
                <h2 class="text-lg font-semibold text-emerald-600">Conference Registration</h2>
                <p class="mt-2 text-sm text-slate-600">Manage registration information</p>
              </div>
              <span class="flex h-10 w-10 items-center justify-center bg-emerald-50 text-emerald-600">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  class="h-5 w-5"
                  aria-hidden="true"
                >
                  <path
                    d="M12 4.5a7.5 7.5 0 0 1 7.5 7.5.75.75 0 0 1-1.5 0 6 6 0 1 0-6 6 .75.75 0 0 1 0 1.5A7.5 7.5 0 0 1 12 4.5Zm6.75 1.5a.75.75 0 0 1 .75.75V9h2.25a.75.75 0 0 1 0 1.5H19.5v2.25a.75.75 0 0 1-1.5 0V10.5h-2.25a.75.75 0 0 1 0-1.5H18V6.75a.75.75 0 0 1 .75-.75Z"
                  />
                </svg>
              </span>
            </div>
          </article>
          <article class="border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <div>
                <h2 class="text-lg font-semibold text-rose-600">Payment</h2>
                <p class="mt-2 text-sm text-slate-600">Upload or update payment</p>
              </div>
              <span class="flex h-10 w-10 items-center justify-center bg-rose-50 text-rose-600">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  class="h-5 w-5"
                  aria-hidden="true"
                >
                  <path
                    d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h12a2.25 2.25 0 0 1 2.25 2.25v2.25a.75.75 0 0 1-.75.75H4.5a.75.75 0 0 1-.75-.75V6.75Zm0 5.25a.75.75 0 0 1 .75-.75h15a.75.75 0 0 1 .75.75v4.5A2.25 2.25 0 0 1 18 18.75H6a2.25 2.25 0 0 1-2.25-2.25v-4.5ZM15 15.75a.75.75 0 0 0 0 1.5h2.25a.75.75 0 0 0 0-1.5H15Z"
                  />
                </svg>
              </span>
            </div>
          </article>
          <article class="border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
              <div>
                <h2 class="text-lg font-semibold text-amber-600">Invoice</h2>
                <p class="mt-2 text-sm text-slate-600">Manage payments and invoices</p>
              </div>
              <span class="flex h-10 w-10 items-center justify-center bg-amber-50 text-amber-600">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  class="h-5 w-5"
                  aria-hidden="true"
                >
                  <path
                    d="M6.75 2.25A2.25 2.25 0 0 0 4.5 4.5v15a2.25 2.25 0 0 0 2.25 2.25h10.5A2.25 2.25 0 0 0 19.5 19.5v-15a2.25 2.25 0 0 0-2.25-2.25H6.75Zm0 4.5h10.5a.75.75 0 0 1 0 1.5H6.75a.75.75 0 0 1 0-1.5Zm0 4.5h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1 0-1.5Z"
                  />
                </svg>
              </span>
            </div>
          </article>
        </div>
        <div class="mt-8 border border-slate-200 bg-white px-6 py-5 text-center text-sm text-slate-600 shadow-sm">
          You do not have any conference submissions or registrations yet. Take action now.
        </div>
      </section>
    </main>

    <div class="h-32"></div>

    <footer class="border-t border-slate-200 bg-white">
      <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-4 py-6 text-xs text-slate-500 md:flex-row md:items-center md:justify-between md:px-6">
        <p>Copyright © 2026 National University - Lipa. All rights reserved.</p>
        <div class="flex gap-6">
          <a href="#" class="hover:text-[color:var(--nu-blue)]">Privacy Policy</a>
          <a href="#" class="hover:text-[color:var(--nu-blue)]">Contact</a>
        </div>
      </div>
    </footer>
  </body>
</html>
