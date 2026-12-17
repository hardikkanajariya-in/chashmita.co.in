<?php
declare(strict_types=1);

/**
 * Single-file PHP Public API & Admin Control Panel for Financial Information
 * Chashmita Engineers Pvt. Ltd.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------------------------
// Configuration & Defaults
// ---------------------------------------------------------------------------
define('DEFAULT_ADMIN_USER', 'admin');
define('DEFAULT_ADMIN_PASS', 'admin123');
define('DATA_FILE', __DIR__ . '/financials-data.json');
define('DOCUMENTS_DIR', __DIR__ . '/documents/');

function getDefaultFinancials(): array
{
    return [
        'year' => '2006-2007',
        'turnoverWords' => 'Ten, Ninety one, Forty two & Nine hundred eighteen',
        'turnoverNumeric' => '₹ 10,91,42,918',
        'turnoverInCrores' => '~₹ 10.91 Crore',
        'ratingAgency' => 'CRISIL',
        'ratingTitle' => 'CRISIL Financial Rating',
        'ratingCode' => 'SE 2B',
        'ratingAssessment' => 'High performance capability and Moderate financial strength',
        'ratingAwardDate' => 'June 20, 2007',
        'ratingValidTill' => 'June 19, 2008',
        'ratingScheme' => 'NSIC – CRISIL Performance and Credit Rating for Small Scale Industries',
        'certificatePdfUrl' => '/documents/crisil-rating-certificate.pdf',
        'certificateFileName' => 'crisil-rating-certificate.pdf',
        'incorporationDetails' => [
            'regDate' => 'September 1990',
            'regAct' => 'Companies Act, 1956',
            'state' => 'Gujarat, India',
            'city' => 'Vadodara (Baroda)',
        ],
        'admin' => [
            'username' => DEFAULT_ADMIN_USER,
            'password_hash' => '',
        ],
    ];
}

function loadFinancialsData(): array
{
    $defaults = getDefaultFinancials();
    if (!file_exists(DATA_FILE)) {
        file_put_contents(DATA_FILE, json_encode($defaults, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return $defaults;
    }

    $raw = file_get_contents(DATA_FILE);
    if ($raw === false) {
        return $defaults;
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return $defaults;
    }

    // Merge missing keys with defaults
    $data = array_replace_recursive($defaults, $decoded);
    return $data;
}

function saveFinancialsData(array $data): bool
{
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return file_put_contents(DATA_FILE, $json, LOCK_EX) !== false;
}

function checkAdminCredentials(string $user, string $pass, array $data): bool
{
    $configuredUser = !empty($data['admin']['username']) ? $data['admin']['username'] : DEFAULT_ADMIN_USER;
    $configuredHash = $data['admin']['password_hash'] ?? '';

    if ($user !== $configuredUser) {
        return false;
    }

    if (!empty($configuredHash)) {
        return password_verify($pass, $configuredHash);
    }

    return $pass === DEFAULT_ADMIN_PASS;
}

function isAdminAuthenticated(): bool
{
    return !empty($_SESSION['ce_admin_logged_in']);
}

// ---------------------------------------------------------------------------
// 1. Public JSON API Handling
// ---------------------------------------------------------------------------
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$isApiRequest = isset($_GET['api']) ||
                isset($_GET['json']) ||
                $action === 'get' ||
                (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false && !isset($_GET['admin']));

if ($isApiRequest) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Accept');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    header('Content-Type: application/json; charset=utf-8');
    $currentData = loadFinancialsData();
    unset($currentData['admin']);

    echo json_encode([
        'status' => 'success',
        'data' => $currentData,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

// ---------------------------------------------------------------------------
// 2. Admin Form Submissions & State Actions
// ---------------------------------------------------------------------------
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentData = loadFinancialsData();

    if ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (checkAdminCredentials($username, $password, $currentData)) {
            $_SESSION['ce_admin_logged_in'] = true;
            $_SESSION['ce_admin_user'] = $username;
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?status=logged_in');
            exit;
        } else {
            $error = 'Invalid credentials. Please verify username and password.';
        }
    } elseif ($action === 'update_financials') {
        if (!isAdminAuthenticated()) {
            http_response_code(403);
            exit('Access Denied');
        }

        $currentData['year'] = trim($_POST['year'] ?? $currentData['year']);
        $currentData['turnoverNumeric'] = trim($_POST['turnoverNumeric'] ?? $currentData['turnoverNumeric']);
        $currentData['turnoverInCrores'] = trim($_POST['turnoverInCrores'] ?? $currentData['turnoverInCrores']);
        $currentData['turnoverWords'] = trim($_POST['turnoverWords'] ?? $currentData['turnoverWords']);

        $currentData['ratingAgency'] = trim($_POST['ratingAgency'] ?? $currentData['ratingAgency']);
        $currentData['ratingTitle'] = trim($_POST['ratingTitle'] ?? $currentData['ratingTitle']);
        $currentData['ratingCode'] = trim($_POST['ratingCode'] ?? $currentData['ratingCode']);
        $currentData['ratingAssessment'] = trim($_POST['ratingAssessment'] ?? $currentData['ratingAssessment']);
        $currentData['ratingAwardDate'] = trim($_POST['ratingAwardDate'] ?? $currentData['ratingAwardDate']);
        $currentData['ratingValidTill'] = trim($_POST['ratingValidTill'] ?? $currentData['ratingValidTill']);
        $currentData['ratingScheme'] = trim($_POST['ratingScheme'] ?? $currentData['ratingScheme']);

        $currentData['incorporationDetails']['regDate'] = trim($_POST['regDate'] ?? $currentData['incorporationDetails']['regDate']);
        $currentData['incorporationDetails']['regAct'] = trim($_POST['regAct'] ?? $currentData['incorporationDetails']['regAct']);
        $currentData['incorporationDetails']['state'] = trim($_POST['state'] ?? $currentData['incorporationDetails']['state']);
        $currentData['incorporationDetails']['city'] = trim($_POST['city'] ?? $currentData['incorporationDetails']['city']);

        // Handle File Upload if provided
        if (isset($_FILES['certificate_file']) && $_FILES['certificate_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['certificate_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg'];

            if (!in_array($ext, $allowedExtensions, true)) {
                $error = 'Invalid file type. Allowed formats: PDF, DOC, DOCX, PNG, JPG.';
            } elseif ($file['size'] > 15 * 1024 * 1024) {
                $error = 'File exceeds maximum upload limit of 15MB.';
            } else {
                if (!is_dir(DOCUMENTS_DIR)) {
                    mkdir(DOCUMENTS_DIR, 0755, true);
                }
                $cleanBase = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
                $targetFileName = $cleanBase . '_' . time() . '.' . $ext;
                $targetPath = DOCUMENTS_DIR . $targetFileName;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $currentData['certificateFileName'] = $targetFileName;
                    $currentData['certificatePdfUrl'] = '/documents/' . $targetFileName;
                } else {
                    $error = 'Failed to move uploaded document file.';
                }
            }
        }

        if (empty($error)) {
            if (saveFinancialsData($currentData)) {
                header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?status=updated');
                exit;
            } else {
                $error = 'Failed to persist updated data file.';
            }
        }
    } elseif ($action === 'update_admin') {
        if (!isAdminAuthenticated()) {
            http_response_code(403);
            exit('Access Denied');
        }

        $currentPass = $_POST['current_password'] ?? '';
        $newUsername = trim($_POST['new_username'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';

        if (!checkAdminCredentials($_SESSION['ce_admin_user'] ?? DEFAULT_ADMIN_USER, $currentPass, $currentData)) {
            $error = 'Current password verification failed.';
        } else {
            if (!empty($newUsername)) {
                $currentData['admin']['username'] = $newUsername;
                $_SESSION['ce_admin_user'] = $newUsername;
            }
            if (!empty($newPassword)) {
                if (strlen($newPassword) < 6) {
                    $error = 'New password must be at least 6 characters.';
                } else {
                    $currentData['admin']['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
                }
            }

            if (empty($error)) {
                saveFinancialsData($currentData);
                header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?status=admin_updated');
                exit;
            }
        }
    }
}

if ($action === 'logout') {
    unset($_SESSION['ce_admin_logged_in'], $_SESSION['ce_admin_user']);
    session_destroy();
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?status=logged_out');
    exit;
}

$statusParam = $_GET['status'] ?? '';
if ($statusParam === 'updated') {
    $message = 'Financial records updated successfully.';
} elseif ($statusParam === 'admin_updated') {
    $message = 'Admin credentials modified successfully.';
} elseif ($statusParam === 'logged_in') {
    $message = 'Signed in successfully.';
} elseif ($statusParam === 'logged_out') {
    $message = 'Logged out successfully.';
}

$data = loadFinancialsData();
$currentUsername = !empty($data['admin']['username']) ? $data['admin']['username'] : DEFAULT_ADMIN_USER;
$isLoggedIn = isAdminAuthenticated();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Financial Records & API Control Panel | Chashmita Engineers</title>
  <style>
    :root {
      --bg: #090a0f;
      --surface: #12141c;
      --surface-elevated: #1a1e2b;
      --border: #282f44;
      --border-focus: #f97316;
      --accent: #f97316;
      --accent-hover: #ea580c;
      --text: #f8fafc;
      --text-muted: #94a3b8;
      --text-dim: #64748b;
      --success-bg: #064e3b;
      --success-border: #059669;
      --success-text: #a7f3d0;
      --error-bg: #450a0a;
      --error-border: #dc2626;
      --error-text: #fecaca;
      --font-mono: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      --font-sans: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background-color: var(--bg);
      color: var(--text);
      font-family: var(--font-sans);
      font-size: 15px;
      line-height: 1.5;
      padding: 1.5rem 1rem 4rem;
      min-height: 100vh;
    }
    .container {
      max-width: 1080px;
      margin: 0 auto;
    }
    header.panel-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding-bottom: 1.25rem;
      border-bottom: 1px solid var(--border);
      margin-bottom: 2rem;
    }
    .brand-kicker {
      font-family: var(--font-mono);
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--accent);
      font-weight: 600;
    }
    .brand-title {
      font-size: 1.4rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: var(--text);
    }
    .header-actions {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      flex-wrap: wrap;
    }
    .api-badge {
      font-family: var(--font-mono);
      font-size: 0.8rem;
      background: var(--surface);
      border: 1px solid var(--border);
      padding: 0.4rem 0.75rem;
      border-radius: 4px;
      color: var(--text-muted);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      transition: border-color 0.15s ease;
    }
    .api-badge:hover {
      border-color: var(--accent);
      color: var(--text);
    }
    .btn {
      font-family: var(--font-mono);
      font-size: 0.825rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      font-weight: 600;
      padding: 0.6rem 1.1rem;
      min-height: 44px;
      border-radius: 4px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: background 0.15s ease, border-color 0.15s ease;
      text-decoration: none;
    }
    .btn-primary {
      background: var(--accent);
      border: 1px solid var(--accent);
      color: #000;
    }
    .btn-primary:hover {
      background: var(--accent-hover);
      border-color: var(--accent-hover);
    }
    .btn-outline {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--text);
    }
    .btn-outline:hover {
      border-color: var(--text-muted);
      background: var(--surface);
    }
    .alert {
      padding: 0.875rem 1.25rem;
      border-radius: 4px;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .alert-success {
      background: var(--success-bg);
      border: 1px solid var(--success-border);
      color: var(--success-text);
    }
    .alert-error {
      background: var(--error-bg);
      border: 1px solid var(--error-border);
      color: var(--error-text);
    }
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 6px;
      padding: 1.5rem;
      margin-bottom: 1.75rem;
    }
    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--border);
      padding-bottom: 0.875rem;
      margin-bottom: 1.25rem;
    }
    .card-title {
      font-size: 1.05rem;
      font-weight: 600;
      color: var(--text);
    }
    .card-tag {
      font-family: var(--font-mono);
      font-size: 0.75rem;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .grid {
      display: grid;
      gap: 1.25rem;
    }
    @media (min-width: 768px) {
      .grid-2 { grid-template-columns: repeat(2, 1fr); }
      .grid-3 { grid-template-columns: repeat(3, 1fr); }
      .grid-4 { grid-template-columns: repeat(4, 1fr); }
    }
    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
    }
    .form-group.col-span-2 {
      grid-column: span 1;
    }
    @media (min-width: 768px) {
      .form-group.col-span-2 {
        grid-column: span 2;
      }
    }
    label {
      font-family: var(--font-mono);
      font-size: 0.775rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-muted);
      font-weight: 500;
    }
    input[type="text"],
    input[type="password"],
    textarea,
    input[type="file"] {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--border);
      color: var(--text);
      font-family: var(--font-sans);
      font-size: 0.95rem;
      padding: 0.65rem 0.85rem;
      border-radius: 4px;
      min-height: 44px;
      transition: border-color 0.15s ease, outline 0.15s ease;
    }
    textarea {
      min-height: 84px;
      resize: vertical;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: var(--border-focus);
      box-shadow: 0 0 0 1px var(--border-focus);
    }
    .helper-text {
      font-size: 0.8rem;
      color: var(--text-dim);
    }
    .doc-preview {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      background: var(--surface-elevated);
      border: 1px solid var(--border);
      padding: 0.875rem 1rem;
      border-radius: 4px;
      margin-bottom: 0.75rem;
    }
    .doc-name {
      font-family: var(--font-mono);
      font-size: 0.85rem;
      color: var(--text);
      word-break: break-all;
    }
    .login-container {
      max-width: 440px;
      margin: 4rem auto 0;
    }
  </style>
</head>
<body>

<div class="container">
  <?php if (!empty($message)): ?>
    <div class="alert alert-success">✓ <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div class="alert alert-error">✕ <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <?php if (!$isLoggedIn): ?>
    <!-- LOGIN INTERFACE -->
    <div class="login-container">
      <div class="card">
        <div class="card-header">
          <div>
            <div class="brand-kicker">Chashmita Engineers</div>
            <h1 class="card-title">Admin Sign In</h1>
          </div>
          <span class="card-tag">CONTROL PANEL</span>
        </div>
        <form method="POST" action="financials.php">
          <input type="hidden" name="action" value="login">
          <div class="grid" style="gap: 1rem;">
            <div class="form-group">
              <label for="username">Admin Username</label>
              <input type="text" id="username" name="username" required autocomplete="username" value="<?= htmlspecialchars($currentUsername, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 0.5rem; width: 100%;">
              Access Control Panel
            </button>
          </div>
        </form>
        <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border); font-size: 0.8rem; color: var(--text-dim);">
          Public API is live and accessible without authorization at <a href="financials.php?api=1" target="_blank" style="color: var(--accent); text-decoration: underline;"><code>financials.php?api=1</code></a>.
        </div>
      </div>
    </div>

  <?php else: ?>
    <!-- ADMIN DASHBOARD -->
    <header class="panel-header">
      <div>
        <div class="brand-kicker">CHASHMITA ENGINEERS PVT. LTD.</div>
        <h1 class="brand-title">Financial Records & Dynamic API Control</h1>
      </div>
      <div class="header-actions">
        <a href="financials.php?api=1" target="_blank" class="api-badge" title="Public JSON endpoint for website UI">
          ● API Endpoint: <code>?api=1</code>
        </a>
        <a href="financials.php?action=logout" class="btn btn-outline">
          Sign Out (<?= htmlspecialchars($_SESSION['ce_admin_user'] ?? 'admin', ENT_QUOTES, 'UTF-8') ?>)
        </a>
      </div>
    </header>

    <form method="POST" action="financials.php" enctype="multipart/form-data">
      <input type="hidden" name="action" value="update_financials">

      <!-- SECTION 1: TURNOVER FIGURES -->
      <section class="card">
        <div class="card-header">
          <h2 class="card-title">1. Documented Turnover Figures</h2>
          <span class="card-tag">METRICS & SPECIFICATIONS</span>
        </div>
        <div class="grid grid-2">
          <div class="form-group">
            <label for="year">Financial Fiscal Year</label>
            <input type="text" id="year" name="year" value="<?= htmlspecialchars($data['year'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <span class="helper-text">Example: 2006-2007</span>
          </div>

          <div class="form-group">
            <label for="turnoverInCrores">Turnover in Crores (Hero KPI Summary)</label>
            <input type="text" id="turnoverInCrores" name="turnoverInCrores" value="<?= htmlspecialchars($data['turnoverInCrores'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <span class="helper-text">Example: ~₹ 10.91 Crore</span>
          </div>

          <div class="form-group">
            <label for="turnoverNumeric">Turnover Numeric (INR Exact)</label>
            <input type="text" id="turnoverNumeric" name="turnoverNumeric" value="<?= htmlspecialchars($data['turnoverNumeric'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <span class="helper-text">Example: ₹ 10,91,42,918</span>
          </div>

          <div class="form-group">
            <label for="turnoverWords">Verbatim Documented Words</label>
            <input type="text" id="turnoverWords" name="turnoverWords" value="<?= htmlspecialchars($data['turnoverWords'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <span class="helper-text">Official legal text filed in audited balance sheet</span>
          </div>
        </div>
      </section>

      <!-- SECTION 2: CRISIL ACCREDITATION & RATINGS -->
      <section class="card">
        <div class="card-header">
          <h2 class="card-title">2. Rating & Accreditation</h2>
          <span class="card-tag">CRISIL / AUDIT</span>
        </div>
        <div class="grid grid-3">
          <div class="form-group">
            <label for="ratingAgency">Rating Agency</label>
            <input type="text" id="ratingAgency" name="ratingAgency" value="<?= htmlspecialchars($data['ratingAgency'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="form-group">
            <label for="ratingTitle">Rating Title</label>
            <input type="text" id="ratingTitle" name="ratingTitle" value="<?= htmlspecialchars($data['ratingTitle'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="form-group">
            <label for="ratingCode">Rating Code</label>
            <input type="text" id="ratingCode" name="ratingCode" value="<?= htmlspecialchars($data['ratingCode'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>

        <div class="grid grid-2" style="margin-top: 1.25rem;">
          <div class="form-group">
            <label for="ratingAwardDate">Award Date</label>
            <input type="text" id="ratingAwardDate" name="ratingAwardDate" value="<?= htmlspecialchars($data['ratingAwardDate'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="form-group">
            <label for="ratingValidTill">Valid Till</label>
            <input type="text" id="ratingValidTill" name="ratingValidTill" value="<?= htmlspecialchars($data['ratingValidTill'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>

        <div class="grid" style="margin-top: 1.25rem;">
          <div class="form-group">
            <label for="ratingAssessment">Official Assessment Summary</label>
            <textarea id="ratingAssessment" name="ratingAssessment" required><?= htmlspecialchars($data['ratingAssessment'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>

          <div class="form-group">
            <label for="ratingScheme">Accreditation Scheme / Policy</label>
            <input type="text" id="ratingScheme" name="ratingScheme" value="<?= htmlspecialchars($data['ratingScheme'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>
      </section>

      <!-- SECTION 3: ATTACHED CERTIFICATE / FINANCIAL FILE -->
      <section class="card">
        <div class="card-header">
          <h2 class="card-title">3. Attached Financial / Certificate Document</h2>
          <span class="card-tag">DOCUMENT ARCHIVE</span>
        </div>

        <div class="doc-preview">
          <div>
            <span style="font-family: var(--font-mono); font-size: 0.75rem; text-transform: uppercase; color: var(--accent); display: block;">
              Active Document on File
            </span>
            <span class="doc-name"><?= htmlspecialchars($data['certificateFileName'] ?? 'None', ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <?php if (!empty($data['certificatePdfUrl'])): ?>
            <a href="<?= htmlspecialchars($data['certificatePdfUrl'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" class="btn btn-outline" style="min-height: 38px; padding: 0.4rem 0.8rem;">
              View Document ↗
            </a>
          <?php endif; ?>
        </div>

        <div class="form-group" style="margin-top: 1rem;">
          <label for="certificate_file">Upload New Financial / Certificate File (PDF, DOCX, Images)</label>
          <input type="file" id="certificate_file" name="certificate_file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg">
          <span class="helper-text">Uploading a file will replace the current download link consumed by the public website.</span>
        </div>
      </section>

      <!-- SECTION 4: STATUTORY INCORPORATION -->
      <section class="card">
        <div class="card-header">
          <h2 class="card-title">4. Statutory & Corporate Registration</h2>
          <span class="card-tag">LEGAL CONSTITUTION</span>
        </div>
        <div class="grid grid-2">
          <div class="form-group">
            <label for="regDate">Incorporation Date</label>
            <input type="text" id="regDate" name="regDate" value="<?= htmlspecialchars($data['incorporationDetails']['regDate'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="form-group">
            <label for="regAct">Governing Act</label>
            <input type="text" id="regAct" name="regAct" value="<?= htmlspecialchars($data['incorporationDetails']['regAct'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="form-group">
            <label for="state">State / Jurisdiction</label>
            <input type="text" id="state" name="state" value="<?= htmlspecialchars($data['incorporationDetails']['state'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="form-group">
            <label for="city">Registered City</label>
            <input type="text" id="city" name="city" value="<?= htmlspecialchars($data['incorporationDetails']['city'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
        </div>
      </section>

      <div style="display: flex; justify-content: flex-end; margin-bottom: 3rem;">
        <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2.25rem; font-size: 0.95rem;">
          Save All Financial Records
        </button>
      </div>
    </form>

    <!-- SECTION 5: ADMIN CREDENTIALS -->
    <section class="card">
      <div class="card-header">
        <h2 class="card-title">5. Admin Security Settings</h2>
        <span class="card-tag">CREDENTIALS</span>
      </div>
      <form method="POST" action="financials.php">
        <input type="hidden" name="action" value="update_admin">
        <div class="grid grid-3">
          <div class="form-group">
            <label for="new_username">Change Admin Username</label>
            <input type="text" id="new_username" name="new_username" value="<?= htmlspecialchars($currentUsername, ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div class="form-group">
            <label for="current_password">Current Password (Required)</label>
            <input type="password" id="current_password" name="current_password" required placeholder="••••••••">
          </div>
          <div class="form-group">
            <label for="new_password">New Password (Min 6 chars)</label>
            <input type="password" id="new_password" name="new_password" placeholder="••••••••">
          </div>
        </div>
        <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
          <button type="submit" class="btn btn-outline">
            Update Credentials
          </button>
        </div>
      </form>
    </section>

  <?php endif; ?>
</div>

</body>
</html>
