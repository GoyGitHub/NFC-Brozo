<?php
$pageTitle = 'beep card — tap, ride, pay';
$pageDescription = 'A product page for the beep card: stored value, MIFARE DESFire EV1, where it works, and what a tap replaces.';
$bodyClass = 'page-ad';

$trips = null;
$remainder = null;
$balanceIn = '';
$fareIn = '';
$calcError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'fare') {
    $balanceIn = trim((string) ($_POST['balance'] ?? ''));
    $fareIn = trim((string) ($_POST['fare'] ?? ''));
    $balance = filter_var($balanceIn, FILTER_VALIDATE_FLOAT);
    $fare = filter_var($fareIn, FILTER_VALIDATE_FLOAT);

    if ($balance === false || $fare === false || $balance < 0 || $fare <= 0) {
        $calcError = 'Enter a balance of zero or more, and a fare above zero.';
    } elseif ($balance > 100000 || $fare > 10000) {
        $calcError = 'Those amounts are outside a normal stored-value trip.';
    } else {
        $trips = (int) floor($balance / $fare);
        $remainder = $balance - ($trips * $fare);
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="ad-hero">
    <div>
        <p class="kicker">Stored value · since 2015</p>
        <h1>Just tap. The fare is already on the card.</h1>
        <p>beep is the reloadable contactless card for Metro Manila rail, selected buses and modern jeepneys, Cebu ferries, and partner counters. One chip. No coins. No battery to forget.</p>
        <div class="actions">
            <a class="btn btn-amber" href="#functions">Features and functions</a>
            <a class="btn btn-ghost" href="https://beep.com.ph/" style="color:#fff;border-color:rgba(255,255,255,.35)">Official beep.com.ph</a>
        </div>
    </div>
    <div class="pass" aria-hidden="true">
        <div class="pass-top">
            <div>
                <small>Metro stored value</small>
                <div class="pass-name">be<span>ep</span></div>
            </div>
            <svg class="waves" viewBox="0 0 64 64">
                <path d="M18 44c6-7 10-12 10-18S24 15 18 8" fill="none" stroke="#f4e2c4" stroke-width="2.4" stroke-linecap="round"/>
                <path d="M28 50c8-9 13-16 13-24S36 11 28 2" fill="none" stroke="#d7e4f1" stroke-width="2.4" stroke-linecap="round"/>
                <path d="M38 54c10-11 16-19 16-28S48 9 38 0" fill="none" stroke="#e3a04a" stroke-width="2.4" stroke-linecap="round"/>
            </svg>
        </div>
        <div class="pass-bot">
            <div class="chip"></div>
            <small>DESFire EV1<br>tap and go</small>
        </div>
    </div>
</section>

<section class="meter" aria-label="Scale of the beep network">
    <div><b>13M</b><span>cards issued</span></div>
    <div><b>3.3B</b><span>total transactions</span></div>
    <div><b>₱68.3B</b><span>transaction value</span></div>
    <div><b>106.2K</b><span>loading channels</span><small>AF Payments, as of May 2026. App downloads: 102.3K.</small></div>
</section>

<section class="band" id="functions">
    <div class="section-head">
        <p class="index">The object</p>
        <h2>What the card is for.</h2>
    </div>
    <div class="feature-rows">
        <div class="feature-row"><b>Stored value</b><span>Pesos live on the card. A ride debits the balance. You are not buying a paper ticket for every platform.</span></div>
        <div class="feature-row"><b>Contactless</b><span>NFC at 13.56 MHz. Hold the card near the reader. The MIFARE DESFire EV1 chip answers in about 0.3 seconds.</span></div>
        <div class="feature-row"><b>No battery</b><span>The gate’s field powers the chip. There is nothing to charge and nothing to leak in a bag.</span></div>
        <div class="feature-row"><b>Offline fare</b><span>The deduction does not wait for mobile data. A dead phone is irrelevant if the card has a balance.</span></div>
        <div class="feature-row"><b>Reload</b><span>Top up at a station kiosk, a loading partner, an e-wallet, or an NFC phone through the beep app.</span></div>
        <div class="feature-row"><b>Beyond the gate</b><span>The same tap works with partner buses, modern jeepneys, Cebu ferries, convenience stores, and other merchants on the network.</span></div>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">Functions</p>
        <h2>Six things a holder actually does.</h2>
    </div>
    <div class="steps">
        <article class="step">
            <b>01</b>
            <h3>Buy load</h3>
            <p>Add value before the week starts, at a station or in the app, instead of hunting for coins at the booth.</p>
        </article>
        <article class="step">
            <b>02</b>
            <h3>Claim load</h3>
            <p>Some top-ups are purchased first and claimed onto the card at a reader or loading station. The app shows where that claim happens.</p>
        </article>
        <article class="step">
            <b>03</b>
            <h3>Check balance</h3>
            <p>Read the remaining value on a terminal or in the beep app before you are short at the gate.</p>
        </article>
        <article class="step">
            <b>04</b>
            <h3>Tap to ride</h3>
            <p>LRT-1, LRT-2, and MRT-3 take the card at the gate. In, then out. The fare matches the trip.</p>
        </article>
        <article class="step">
            <b>05</b>
            <h3>Pay with QR</h3>
            <p>The beep app also carries a QR payment path for participating merchants, beside the physical tap.</p>
        </article>
        <article class="step">
            <b>06</b>
            <h3>Earn rewards</h3>
            <p>The app tracks rewards points and the promos AF Payments runs with partner shops.</p>
        </article>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">Where it lives</p>
        <h2>Rails first. Then the rest of the ride.</h2>
    </div>
    <div class="uses">
        <article class="use photo">
            <img src="assets/img/lrt2-train.jpg" alt="LRT Line 2 train along Marcos Highway" width="1800" height="1350">
            <span>LRT-2, Marcos Highway</span>
        </article>
        <article class="use">
            <h3>Rail</h3>
            <p>LRT-1, LRT-2, and MRT-3. The original job of the 2015 automated fare system.</p>
        </article>
        <article class="use">
            <h3>Road and water</h3>
            <p>Selected P2P buses, modern jeepneys, and Cebu ferry routes that accept the card.</p>
        </article>
        <article class="use">
            <h3>Counters</h3>
            <p>Partner merchants and convenience stores. A fare card that also buys small things.</p>
        </article>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">The commute it shortens</p>
        <h2>Three daily problems, removed.</h2>
    </div>
    <div class="reasons">
        <article class="reason">
            <span>Queues</span>
            <h3>Skip the ticket window.</h3>
            <p>Single-journey lines exist because every passenger is a new sale. A stored balance makes the regular rider a tap.</p>
        </article>
        <article class="reason">
            <span>Coins</span>
            <h3>No exact change.</h3>
            <p>The card does not care that the booth is out of five-peso coins. The fare is arithmetic on a chip.</p>
        </article>
        <article class="reason">
            <span>Signal</span>
            <h3>Works underground.</h3>
            <p>Value is on the plastic, not in the cloud. A station with weak data still collects the fare.</p>
        </article>
    </div>
</section>

<section class="band">
    <div class="calc" id="estimator">
        <div>
            <p class="kicker">On-card arithmetic</p>
            <h2>How many rides are in this load?</h2>
            <p>Type a balance and a typical one-way fare. This estimate divides value by fare. Real gates use the official matrix for your stations, which can differ by line and distance.</p>
        </div>
        <form method="post" action="beep.php#estimator">
            <input type="hidden" name="form" value="fare">
            <?php if ($calcError !== ''): ?>
                <p class="alert error"><?= e($calcError) ?></p>
            <?php endif; ?>
            <div class="form-row">
                <div>
                    <label for="balance">Balance on the card (₱)</label>
                    <input id="balance" name="balance" inputmode="decimal" value="<?= e($balanceIn) ?>" placeholder="150" required>
                </div>
                <div>
                    <label for="fare">Typical fare (₱)</label>
                    <input id="fare" name="fare" inputmode="decimal" value="<?= e($fareIn) ?>" placeholder="15" required>
                </div>
            </div>
            <button class="btn btn-navy" type="submit">Estimate trips</button>
            <?php if ($trips !== null): ?>
                <div class="result">
                    <strong><?= e((string) $trips) ?></strong>
                    one-way trips at ₱<?= e(number_format((float) $fareIn, 2)) ?>,
                    with ₱<?= e(number_format((float) $remainder, 2)) ?> left on the card.
                </div>
            <?php endif; ?>
        </form>
    </div>
</section>

<section class="band">
    <div class="split">
        <div>
            <p class="kicker">Concessionary cards</p>
            <h2>Senior citizens and PWDs ride at a discount.</h2>
            <p>A separate concessionary beep card gives senior citizens and persons with disability the twenty percent fare discount on the rail lines. Application is at a station: a valid ID, the form from the Passenger Assistance Office, a small issuance fee, and a return date to claim the card. The card has its own validity period and still needs a load before the first tap.</p>
            <p>Student stored-value discounts on LRT-1, LRT-2, and MRT-3 were not offered when AF Payments last posted the policy. Students use the single-journey rules the station announces.</p>
            <div class="actions">
                <a class="btn btn-navy" href="https://beep.com.ph/" rel="noopener">Check the live rules</a>
                <a class="btn btn-ghost" href="contact.php">Write the study desk</a>
            </div>
        </div>
        <figure class="frame">
            <img src="assets/img/mrt-shaw.jpg" alt="MRT-3 train above EDSA traffic at Shaw Boulevard" width="1920" height="1440">
            <figcaption>The card’s first audience is this train, not a shopping app. The app came after.</figcaption>
        </figure>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
