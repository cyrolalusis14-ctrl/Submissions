<?php

declare(strict_types=1);

session_start();

$errors = [];
$values = ['email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($email === '' || $password === '') {
    $errors[] = 'Please enter email and password.';
  }

  if (!$errors) {
    try {
      require __DIR__ . '/config/db.php';

      $user = $pdo->prepare('SELECT id, email, password_hash, first_name FROM users WHERE email = ? LIMIT 1');
      $user->execute([$email]);
      $row = $user->fetch();

      if ($row && password_verify($password, $row['password_hash'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['first_name'] = $row['first_name'];
        header('Location: dashboard.php', true, 303);
        exit;
      } else {
        $errors[] = 'Invalid email or password.';
      }
    } catch (Exception $e) {
      $errors[] = 'Database error: ' . $e->getMessage();
    }
  }

  $values['email'] = $email;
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
    <title>ICDSET 2026 Conference Login</title>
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
  <body class="min-h-screen">
    <main class="mx-auto flex min-h-screen w-full max-w-5xl flex-col gap-6 px-4 py-10 md:py-14">
      <section
        aria-labelledby="conference-info"
        class="overflow-hidden border border-slate-200 bg-white shadow-sm"
      >
        <div class="flex items-center gap-3 bg-[color:var(--nu-blue)] px-6 py-4">
          <span class="h-3 w-3 bg-[color:var(--nu-gold)]"></span>
          <h1 id="conference-info" class="text-lg font-semibold text-white">
            Conference Information
          </h1>
        </div>
        <div class="border-l-4 border-[color:var(--nu-gold)] px-6 py-6">
          <p class="text-sm uppercase tracking-[0.12em] text-slate-500">
            1st International Conference on Data Science, Engineering,
            and Educational Technology (ICDSET 2026)
          </p>
          <h2 class="mt-3 text-2xl font-bold text-slate-900">
            ICDSET 2026 Conference Overview
          </h2>
          <div class="mt-5 grid gap-4 md:grid-cols-3">
            <div class="flex items-start gap-3">
              <span class="flex h-10 w-10 items-center justify-center bg-[color:var(--nu-blue)]/10 text-[color:var(--nu-blue)]">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  class="h-5 w-5"
                  aria-hidden="true"
                >
                  <path
                    d="M4 6.75A2.25 2.25 0 0 1 6.25 4.5h11.5A2.25 2.25 0 0 1 20 6.75v10.5A2.25 2.25 0 0 1 17.75 19.5H6.25A2.25 2.25 0 0 1 4 17.25V6.75Zm2.25-.75a.75.75 0 0 0-.75.75v1.25h13V6.75a.75.75 0 0 0-.75-.75H6.25Z"
                  />
                </svg>
              </span>
              <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                  Conference Abbreviation
                </p>
                <p class="mt-1 text-base font-semibold text-slate-900">
                  ICDSET2026
                </p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <span class="flex h-10 w-10 items-center justify-center bg-[color:var(--nu-blue)]/10 text-[color:var(--nu-blue)]">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  class="h-5 w-5"
                  aria-hidden="true"
                >
                  <path
                    d="M12 2.25c3.73 0 6.75 3.02 6.75 6.75 0 4.5-4.95 10.09-6.26 11.5a.75.75 0 0 1-1.06 0C10.2 19.09 5.25 13.5 5.25 9c0-3.73 3.02-6.75 6.75-6.75Zm0 9a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z"
                  />
                </svg>
              </span>
              <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                  Venue
                </p>
                <p class="mt-1 text-base font-semibold text-slate-900">
                  Lipa City, Batangas, Philippines
                </p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <span class="flex h-10 w-10 items-center justify-center bg-[color:var(--nu-blue)]/10 text-[color:var(--nu-blue)]">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  class="h-5 w-5"
                  aria-hidden="true"
                >
                  <path
                    d="M6.75 2.25a.75.75 0 0 1 .75.75V4.5h9V3a.75.75 0 0 1 1.5 0V4.5h1.5A2.25 2.25 0 0 1 21.75 6.75v12A2.25 2.25 0 0 1 19.5 21H4.5A2.25 2.25 0 0 1 2.25 18.75v-12A2.25 2.25 0 0 1 4.5 4.5H6V3a.75.75 0 0 1 .75-.75Zm13.5 8.25h-16.5v8.25c0 .414.336.75.75.75h15a.75.75 0 0 0 .75-.75V10.5Z"
                  />
                </svg>
              </span>
              <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                  Date
                </p>
                <p class="mt-1 text-base font-semibold text-slate-900">
                  March 20 - March 22, 2026
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section
        aria-labelledby="conference-login"
        class="border border-slate-200 bg-white shadow-sm"
      >
        <div class="flex items-center gap-3 bg-[color:var(--nu-blue)] px-6 py-4">
          <span class="h-3 w-3 bg-[color:var(--nu-gold)]"></span>
          <h2 id="conference-login" class="text-lg font-semibold text-white">
            Conference Login
          </h2>
        </div>
        <div class="border-l-4 border-[color:var(--nu-blue)] px-6 py-8">
          <?php if ($errors) : ?>
            <div class="mb-6 border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
              <p class="font-semibold">Login failed</p>
              <ul class="mt-2 list-disc pl-5">
                <?php foreach ($errors as $error) : ?>
                  <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
          <form class="space-y-5" method="post" action="index.php">
            <div>
              <label for="email" class="text-sm font-semibold text-slate-700">
                Email Address
              </label>
              <input
                id="email"
                name="email"
                type="email"
                autocomplete="email"
                placeholder="you@university.edu"
                value="<?php echo h($values['email']); ?>"
                required
                class="mt-2 w-full border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-[color:var(--nu-blue)] focus:outline-none focus:ring-2 focus:ring-[color:var(--nu-blue)]/20"
              />
            </div>
            <div>
              <label for="password" class="text-sm font-semibold text-slate-700">
                Password
              </label>
              <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                placeholder="Enter your password"
                required
                class="mt-2 w-full border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-[color:var(--nu-blue)] focus:outline-none focus:ring-2 focus:ring-[color:var(--nu-blue)]/20"
              />
            </div>
            <button
              type="submit"
              class="w-full bg-[color:var(--nu-blue)] px-4 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-md hover:bg-[#002b78] focus:outline-none focus:ring-2 focus:ring-[color:var(--nu-blue)]/40"
            >
              Access Conference
            </button>
          </form>
          <p class="mt-4 text-center text-sm text-slate-600">
            New to the conference?
            <a
              href="register.php"
              class="font-semibold text-[color:var(--nu-blue)] hover:text-[#002b78]"
            >
              Register Account
            </a>
          </p>
        </div>
      </section>
    </main>
  </body>
</html>
