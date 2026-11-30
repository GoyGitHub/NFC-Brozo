<?php
require_once __DIR__ . '/includes/init.php';

$errors = [];
$old = ['name' => '', 'email' => '', 'topic' => 'The beep card', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim((string) ($_POST['name'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $old['topic'] = trim((string) ($_POST['topic'] ?? ''));
    $old['message'] = trim((string) ($_POST['message'] ?? ''));
    $honeypot = trim((string) ($_POST['company'] ?? ''));

    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $errors[] = 'The form expired. Send it once more.';
    }
    if ($honeypot !== '') {
        $errors[] = 'That message could not be accepted.';
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 80) {
        $errors[] = 'Add a name, under 80 characters.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 120) {
        $errors[] = 'Add a working email address.';
    }
    $topics = ['The beep card', 'NFC and passive RFID', 'A correction', 'Something else'];
    if (!in_array($old['topic'], $topics, true)) {
        $errors[] = 'Choose a topic from the list.';
    }
    if (mb_strlen($old['message']) < 12 || mb_strlen($old['message']) > 2000) {
        $errors[] = 'Write a note between 12 and 2000 characters.';
    }

    if ($errors === []) {
        $dir = __DIR__ . '/storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $line = [
            date('c'),
            $old['name'],
            $old['email'],
            $old['topic'],
            preg_replace("/\s+/", ' ', $old['message']),
        ];
        $file = fopen($dir . '/inquiries.csv', 'ab');
        if ($file !== false) {
            flock($file, LOCK_EX);
            fputcsv($file, $line);
            flock($file, LOCK_UN);
            fclose($file);
        }
        flash('sent', 'Received. Andrew’s study desk can follow up at the address you wrote.');
        header('Location: contact.php');
        exit;
    }
}

$pageTitle = 'mountaindrew.php on Tiktok';
$pageDescription = 'Write Andrew Brozo about the NFC field guide or the beep card study.';
require __DIR__ . '/includes/header.php';
$sent = flash('sent');
?>

<section class="band" style="padding-top:12px">
    <p class="kicker">Study desk</p>
    <h1>A note about the work, not a load request.</h1>
    <p class="lede">Card balance, lost cards, and station disputes belong to AF Payments. This form reaches the study: Andrew Brozo, Rodriguez, Rizal.</p>
</section>

<section class="contact-grid">
    <div>
        <h2>Direct</h2>
        <p><a href="mailto:brozoandrewm@gmail.com">brozoandrewm@gmail.com</a><br>
        <a href="tel:+639514908663">0951-490-8663</a><br>
        <a href="https://www.andrewgwapo.com.ph">andrewgwapo.com.ph</a></p>
        <p>P49R+PV Rodriguez, Rizal</p>
        <p>beep support stays on the official desk: (02) 8 737-9600, and the numbers listed at beep.com.ph.</p>
    </div>
    <form method="post" action="contact.php">
        <?php if ($sent): ?>
            <p class="alert"><?= e($sent) ?></p>
        <?php endif; ?>
        <?php foreach ($errors as $error): ?>
            <p class="alert error"><?= e($error) ?></p>
        <?php endforeach; ?>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <p class="hp">
            <label for="company">Company</label>
            <input id="company" name="company" tabindex="-1" autocomplete="off">
        </p>
        <div class="form-row">
            <div>
                <label for="name">Name</label>
                <input id="name" name="name" value="<?= e($old['name']) ?>" required maxlength="80">
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= e($old['email']) ?>" required maxlength="120">
            </div>
        </div>
        <label for="topic">Topic</label>
        <select id="topic" name="topic" style="width:100%;font:inherit;padding:11px 12px;margin-bottom:12px;background:var(--paper);border:1px solid #c9d5e2;border-radius:4px;">
            <?php foreach (['The beep card', 'NFC and passive RFID', 'A correction', 'Something else'] as $topic): ?>
                <option<?= $old['topic'] === $topic ? ' selected' : '' ?>><?= e($topic) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="message">Message</label>
        <textarea id="message" name="message" required maxlength="2000"><?= e($old['message']) ?></textarea>
        <button class="btn btn-navy" type="submit">Send the note</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
