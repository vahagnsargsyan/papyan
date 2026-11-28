<?php

declare(strict_types=1);

define('COMMUNITY_APP', true);
require_once __DIR__ . '/app/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Այս հասցեն ընդունում է միայն POST հարցումներ։');
}

/** @param array<string, string> $errors @param array<string, string> $old */
function redirect_with_flash(array $errors = [], array $old = [], string $success = ''): never
{
    $_SESSION['participation_flash'] = [
        'errors' => $errors,
        'old' => $old,
        'success' => $success,
    ];
    session_write_close();
    header('Location: ./#participate', true, 303);
    exit;
}

// The browser's default form encoding is required. In particular, PHP can consume
// multipart bodies before php://input is readable, preventing a reliable byte cap.
$contentType = strtolower(trim(explode(';', (string) ($_SERVER['CONTENT_TYPE'] ?? ''))[0]));
if ($contentType !== 'application/x-www-form-urlencoded') {
    redirect_with_flash(['form' => 'Հարցումը հնարավոր չէ ընդունել։ Խնդրում ենք օգտագործել կայքի մասնակցության ձևը։']);
}

// Check both the announced length and the actual body (including chunked requests).
// PHP may already have parsed POST; production should enforce this limit upstream too.
$maximumBytes = 64 * 1024;
$declaredLength = $_SERVER['CONTENT_LENGTH'] ?? null;
if ($declaredLength !== null
    && (!is_scalar($declaredLength) || !ctype_digit((string) $declaredLength)
        || (float) $declaredLength > $maximumBytes)) {
    redirect_with_flash(['form' => 'Ուղարկված տվյալների ծավալը չափազանց մեծ է։ Խնդրում ենք կրճատել պատասխանները։']);
}
$body = file_get_contents('php://input', false, null, 0, $maximumBytes + 1);
if ($body === false || strlen($body) > $maximumBytes || !empty($_FILES)) {
    redirect_with_flash(['form' => 'Հարցումը հնարավոր չէ ընդունել։ Խնդրում ենք ուղարկել միայն ձևի տեքստային տվյալները։']);
}
unset($body);

$limits = [
    'settlement' => 120,
    'priority_1' => 1200,
    'priority_2' => 1200,
    'priority_3' => 1200,
    'full_name' => 160,
];
$requiredMessages = [
    'settlement' => 'Խնդրում ենք նշել ձեր բնակավայրը։',
    'priority_1' => 'Խնդրում ենք նշել առաջին առաջնահերթությունը։',
    'priority_2' => 'Խնդրում ենք նշել երկրորդ առաջնահերթությունը։',
    'priority_3' => 'Խնդրում ենք նշել երրորդ առաջնահերթությունը։',
    'full_name' => 'Խնդրում ենք նշել ձեր անունը և ազգանունը։',
];
$errors = [];
$old = [];
$values = [];

foreach ($limits as $key => $limit) {
    $input = $_POST[$key] ?? '';
    $old[$key] = '';
    if (!is_string($input)) {
        $errors[$key] = 'Խնդրում ենք մուտքագրել վավեր տեքստ։';
        continue;
    }

    // Validate before trimming, so even malformed bytes at the edges are rejected.
    $characters = submission_characters($input);
    if ($characters === null) {
        $errors[$key] = 'Տեքստի կոդավորումը սխալ է։ Խնդրում ենք կրկին մուտքագրել այն։';
        continue;
    }
    $value = trim($input);
    $characters = submission_characters($value);
    $old[$key] = implode('', array_slice($characters, 0, $limit));
    if ($value === '' || preg_match('/^[\s\p{Z}]*$/u', $value) === 1) {
        $errors[$key] = $requiredMessages[$key];
    } elseif (count($characters) > $limit) {
        $errors[$key] = 'Խնդրում ենք օգտագործել առավելագույնը ' . $limit . ' նիշ։';
    } elseif (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', $value) === 1) {
        $errors[$key] = 'Տեքստը պարունակում է անթույլատրելի նշաններ։';
    } else {
        $values[$key] = $value;
    }
}

$consent = $_POST['consent'] ?? '';
$old['consent'] = is_string($consent) && $consent === '1' ? '1' : '';
if ($old['consent'] !== '1') {
    $errors['consent'] = 'Ուղարկելու համար անհրաժեշտ է ձեր համաձայնությունը տվյալների մշակմանը։';
}

$website = $_POST['website'] ?? '';
if (!is_string($website) || $website !== '') {
    $errors['form'] = 'Հարցումը հնարավոր չէ ընդունել։ Խնդրում ենք կրկին փորձել։';
}

$submittedToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['csrf_token'] ?? '';
if (!is_string($submittedToken) || !is_string($sessionToken)
    || strlen($submittedToken) !== 64 || strlen($sessionToken) !== 64
    || !hash_equals($sessionToken, $submittedToken)) {
    $errors['form'] = 'Ձևի վավերականության ժամկետն ավարտվել է։ Խնդրում ենք թարմացնել էջը և կրկին փորձել։';
}

// The session remains locked through persistence, preventing concurrent bypasses.
$now = time();
$recentSuccesses = [];
$history = $_SESSION['participation_successes'] ?? [];
if (is_array($history)) {
    foreach ($history as $timestamp) {
        if (is_int($timestamp) && $timestamp > $now - 600 && $timestamp <= $now) {
            $recentSuccesses[] = $timestamp;
        }
    }
}
$_SESSION['participation_successes'] = $recentSuccesses;
if (count($recentSuccesses) >= 3) {
    $errors['form'] = 'Վերջին 10 րոպեում արդեն ուղարկել եք 3 պատասխան։ Խնդրում ենք մի փոքր սպասել։';
}

if ($errors !== []) {
    redirect_with_flash($errors, $old);
}

if (!form_configuration_ready()) {
    error_log('Participation: form configuration unavailable.');
    redirect_with_flash([
        'form' => 'Ծառայությունը ժամանակավորապես անհասանելի է։ Խնդրում ենք փորձել ավելի ուշ։',
    ], $old);
}

// Never put the response token in flash data: every PRG renders a new challenge.
$recaptchaToken = $_POST['g-recaptcha-response'] ?? '';
if (!is_string($recaptchaToken) || !verify_recaptcha($recaptchaToken)) {
    redirect_with_flash([
        'recaptcha' => 'Խնդրում ենք անցնել «Ես ռոբոտ չեմ» ստուգումը և կրկին ուղարկել ձևը։',
    ], $old);
}
unset($recaptchaToken);

try {
    // Generate first so entropy failure cannot turn a saved submission into a retry.
    $nextToken = bin2hex(random_bytes(32));
    save_submission($values);
} catch (Throwable $exception) {
    // Never log request content, names, database error messages, or other PII.
    error_log('Participation: save failed.');
    redirect_with_flash([
        'form' => 'Պատասխանը չհաջողվեց պահպանել։ Խնդրում ենք ավելի ուշ կրկին փորձել։',
    ], $old);
}

$_SESSION['csrf_token'] = $nextToken;
$recentSuccesses[] = $now;
$_SESSION['participation_successes'] = $recentSuccesses;
redirect_with_flash([], [], 'Շնորհակալություն։ Ձեր պատասխանը հաջողությամբ պահպանվել է։');
