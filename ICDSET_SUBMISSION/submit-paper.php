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

$errors = [];
$success = false;
$uploadDir = __DIR__ . '/submissions';

// Create submissions directory if it doesn't exist
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (empty($_FILES['paper_file']['name'])) {
    $errors[] = 'Please select a file to upload.';
  } else {
    $file = $_FILES['paper_file'];
    $fileName = basename($file['name']);
    $fileSize = $file['size'];
    $fileTmp = $file['tmp_name'];
    $fileError = $file['error'];

    // Validate file
    $allowedExts = ['pdf', 'doc', 'docx'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $maxSize = 10 * 1024 * 1024; // 10MB

    if ($fileError !== UPLOAD_ERR_OK) {
      $errors[] = 'File upload error. Please try again.';
    } elseif (!in_array($fileExt, $allowedExts, true)) {
      $errors[] = 'Invalid file type. Only PDF and Word documents (.pdf, .doc, .docx) are allowed.';
    } elseif ($fileSize > $maxSize) {
      $errors[] = 'File size exceeds 10MB limit.';
    } else {
      // Generate unique filename
      $newFileName = $_SESSION['user_id'] . '_' . time() . '.' . $fileExt;
      $uploadPath = $uploadDir . '/' . $newFileName;

      if (move_uploaded_file($fileTmp, $uploadPath)) {
        try {
          require __DIR__ . '/config/db.php';

          $insert = $pdo->prepare(
            'INSERT INTO submissions (user_id, original_filename, stored_filename, file_size, status) VALUES (?, ?, ?, ?, ?)'
          );
          $insert->execute([
            $_SESSION['user_id'],
            $fileName,
            $newFileName,
            $fileSize,
            'submitted',
          ]);
          $success = true;
        } catch (Exception $e) {
          $errors[] = 'Database error: ' . $e->getMessage();
          unlink($uploadPath); // Delete the file if database insert fails
        }
      } else {
        $errors[] = 'Failed to save file. Please try again.';
      }
    }
  }
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Paper Submission - ICDSET 2026</title>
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
          <a href="dashboard.php" class="hover:text-[color:var(--nu-blue)]">Dashboard</a>
          <a href="#" class="text-[color:var(--nu-blue)]">My Submission</a>
          <a href="#" class="hover:text-[color:var(--nu-blue)]">My Registrations</a>
          <a href="#" class="hover:text-[color:var(--nu-blue)]">Payment</a>
          <a href="#" class="hover:text-[color:var(--nu-blue)]">Invoice</a>
        </div>
      </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-10 md:px-6">
      <section aria-labelledby="breadcrumb">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Home / My Submission</p>
            <h1 id="breadcrumb" class="mt-2 text-2xl font-semibold text-slate-900">
              Paper Upload
            </h1>
          </div>
        </div>
      </section>

      <section class="mt-10 space-y-6">
        <?php if ($success) : ?>
          <div class="border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm text-emerald-700">
            <div class="flex gap-3">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="h-5 w-5 flex-shrink-0 text-emerald-600"
                aria-hidden="true"
              >
                <path
                  d="M9.16 16.29L5.47 12.6a.75.75 0 1 0-1.06 1.06l4.5 4.5a.75.75 0 0 0 1.06 0l9.5-9.5a.75.75 0 0 0-1.06-1.06L9.16 16.29Z"
                />
              </svg>
              <div>
                <p class="font-semibold">Submission Successful</p>
                <p class="mt-1">
                  Your paper has been uploaded and submitted. You can view your submissions from the dashboard.
                </p>
                <a href="dashboard.php" class="mt-3 inline-block text-sm font-semibold underline hover:text-emerald-900">
                  Back to Dashboard
                </a>
              </div>
            </div>
          </div>
        <?php endif; ?>
        <?php if ($errors) : ?>
          <div class="border border-rose-200 bg-rose-50 px-6 py-4 text-sm text-rose-700">
            <p class="font-semibold">Upload failed</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
              <?php foreach ($errors as $error) : ?>
                <li><?php echo h($error); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <div class="border border-sky-200 bg-sky-50 px-6 py-4 text-sm text-sky-800">
          <div class="flex gap-3">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 24 24"
              fill="currentColor"
              class="h-5 w-5 flex-shrink-0 text-sky-600"
              aria-hidden="true"
            >
              <path
                d="M2 12C2 6.48 6.48 2 12 2s10 4.48 10 10-4.48 10-10 10S2 17.52 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 1 0 2 0V8Zm0 8a1 1 0 1 0-2 0v.5a1 1 0 1 0 2 0V16Z"
              />
            </svg>
            <div>
              <p class="font-semibold">File Requirements</p>
              <p class="mt-1">
                Your manuscript must be in PDF or Microsoft Word format (.doc, .docx, or .pdf). The maximum allowed file size is 10 MB.
              </p>
            </div>
          </div>
        </div>

        <form class="space-y-6" method="post" enctype="multipart/form-data" action="submit-paper.php">
          <div class="border border-dashed border-slate-300 bg-slate-50 p-8">
            <div class="flex flex-col items-center gap-4">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="h-12 w-12 text-[color:var(--nu-blue)]"
                aria-hidden="true"
              >
                <path
                  d="M6.75 3A1.75 1.75 0 0 0 5 4.75v14.5A1.75 1.75 0 0 0 6.75 21h10.5A1.75 1.75 0 0 0 19 19.25V8.06a1.75 1.75 0 0 0-.51-1.24l-3.31-3.31A1.75 1.75 0 0 0 13.94 3H6.75Zm7.5 1.81L18.19 8h-3.44a.5.5 0 0 1-.5-.5V4.81Z"
                />
              </svg>
              <div class="text-center">
                <p class="text-lg font-semibold text-slate-900">Drag and drop your file here or click to browse</p>
              </div>
              <button
                type="button"
                class="bg-[color:var(--nu-blue)] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white hover:bg-[#002b78]"
                onclick="document.getElementById('file-input').click()"
              >
                Select Paper File
              </button>
              <input
                id="file-input"
                name="paper_file"
                type="file"
                accept=".pdf,.doc,.docx"
                class="hidden"
              />
              <p id="file-name" class="mt-4 text-sm text-slate-600">No file selected</p>
            </div>
          </div>

          <div class="border border-amber-200 bg-amber-50 px-6 py-4 text-sm text-amber-800">
            <div class="flex gap-3">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="h-5 w-5 flex-shrink-0 text-amber-600"
                aria-hidden="true"
              >
                <path
                  d="M1.73 21h20.54c1.03 0 1.55-1.18.72-1.93l-9.94-10.98c-.66-.73-1.86-.73-2.52 0L1.01 19.07c-.82.75-.31 1.93.72 1.93Zm9-16.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm0 4a1 1 0 0 0-1 1v4a1 1 0 0 0 2 0v-4a1 1 0 0 0-1-1Z"
                />
              </svg>
              <div>
                <p class="font-semibold">Important</p>
                <p class="mt-1">
                  Once you have completed all form fields, click the 'Submit' button below to finalize your submission. Processing may take several moments; please avoid clicking the button multiple times to prevent duplicate submissions.
                </p>
              </div>
            </div>
          </div>

          <div class="flex gap-3">
            <button
              type="submit"
              class="inline-flex items-center gap-2 bg-[color:var(--nu-blue)] px-8 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white hover:bg-[#002b78]"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="h-5 w-5"
                aria-hidden="true"
              >
                <path
                  d="M16.72 7.28a1 1 0 0 0-1.42 0L9 13.58V4a1 1 0 0 0-2 0v9.58L1.7 7.28a1 1 0 0 0-1.42 1.42l8 8a1 1 0 0 0 1.42 0l8-8a1 1 0 0 0 0-1.42Z"
                />
              </svg>
              Submit Paper
            </button>
            <a href="dashboard.php" class="inline-flex items-center gap-2 border border-slate-300 bg-white px-8 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-700 hover:bg-slate-50">
              Cancel
            </a>
          </div>
        </form>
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

    <script>
      const fileInput = document.getElementById('file-input');
      const fileName = document.getElementById('file-name');
      const dropZone = fileInput.parentElement.parentElement;

      fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
          fileName.textContent = this.files[0].name;
        } else {
          fileName.textContent = 'No file selected';
        }
      });

      ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
      });

      function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
      }

      ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
          dropZone.classList.add('bg-blue-100', 'border-[color:var(--nu-blue)]');
        }, false);
      });

      ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
          dropZone.classList.remove('bg-blue-100', 'border-[color:var(--nu-blue)]');
        }, false);
      });

      dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        const event = new Event('change', { bubbles: true });
        fileInput.dispatchEvent(event);
      }, false);
    </script>
  </body>
</html>
