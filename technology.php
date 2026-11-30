<?php
$pageTitle = 'mountaindrew.php on Tiktok';
$pageDescription = 'An infographic of passive NFC: the 13.56 MHz field, a batteryless chip, and the three steps of a beep card tap.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div>
        <p class="kicker">Mechanism</p>
        <h1>The reader lends the power. The card lends the data.</h1>
        <p class="lede">Hold a coil near another coil and they share a magnetic field. NFC keeps that sharing inside a few centimeters, at 13.56 MHz, so a fare card can be cheap, sealed, and still talk.</p>
    </div>
    <figure class="hero-photo">
        <img src="assets/img/paypass.jpg" alt="Contactless bank card held against a payment terminal" width="1974" height="1290">
        <figcaption>A contactless tap. The same gesture pays a fare. Photo: Wikimedia Commons.</figcaption>
    </figure>
</section>

<section class="field">
    <div>
        <p class="kicker" style="color:#e3a04a">The exchange</p>
        <h2>Four beats, under a second.</h2>
        <p>1. The reader coil emits a 13.56 MHz field.<br>
        2. The card coil harvests a little of that energy.<br>
        3. The chip wakes, checks the request, and answers by loading the field.<br>
        4. The reader hears the change and closes the transaction.</p>
        <p>Nothing in the card stores electricity for later. Walk away and it goes dark again.</p>
    </div>
    <div class="diagram">
        <svg viewBox="0 0 520 280" role="img" aria-label="Diagram of a reader coil powering a card coil">
            <rect width="520" height="280" fill="#10243c"/>
            <text x="36" y="42" fill="#e3a04a" font-family="Outfit, sans-serif" font-size="13" letter-spacing="1.5">READER</text>
            <rect x="36" y="70" width="150" height="96" rx="8" fill="none" stroke="#d7e4f1" stroke-width="2"/>
            <path d="M70 118h80M86 104v28M118 104v28M150 104v28" fill="none" stroke="#8eb6dc" stroke-width="2"/>
            <text x="36" y="196" fill="#c5d4e4" font-family="Outfit, sans-serif" font-size="13">13.56 MHz field</text>
            <path d="M200 118c30-28 58-28 88 0" fill="none" stroke="#e3a04a" stroke-width="3" stroke-linecap="round"/>
            <path d="M206 118c24 22 48 22 74 0" fill="none" stroke="#8eb6dc" stroke-width="3" stroke-linecap="round"/>
            <text x="214" y="168" fill="#f4e2c4" font-family="Fraunces, serif" font-size="15">centimeters</text>
            <text x="360" y="42" fill="#e3a04a" font-family="Outfit, sans-serif" font-size="13" letter-spacing="1.5">CARD</text>
            <rect x="340" y="62" width="148" height="120" rx="12" fill="#16345c" stroke="#e3a04a" stroke-width="1.5"/>
            <circle cx="414" cy="112" r="22" fill="none" stroke="#f4e2c4" stroke-width="2"/>
            <circle cx="414" cy="112" r="10" fill="none" stroke="#8eb6dc" stroke-width="2"/>
            <text x="360" y="168" fill="#d7e4f1" font-family="Outfit, sans-serif" font-size="12">coil + chip</text>
            <text x="36" y="246" fill="#8ea3b8" font-family="Outfit, sans-serif" font-size="13">No battery on the card. The field is the power supply.</text>
        </svg>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">Spec sheet</p>
        <h2>What “near” is measured in.</h2>
    </div>
    <div class="split">
        <table class="spec-table">
            <tbody>
                <tr><th>Frequency</th><td>13.56 MHz, shared with contactless transit and bank cards.</td></tr>
                <tr><th>Range</th><td>A few centimeters. Walton’s early lock worked inside about six inches. A station reader is tighter than that.</td></tr>
                <tr><th>Power</th><td>Harvested from the reader. The card does not charge overnight.</td></tr>
                <tr><th>Standard</th><td>ISO/IEC 14443 for proximity cards. NFC also covers peer-to-peer and tag reading under ISO/IEC 18092.</td></tr>
                <tr><th>beep chip</th><td>MIFARE DESFire EV1, a contactless smart-card chip from the NXP family Philips carried into NFC.</td></tr>
                <tr><th>Tap time</th><td>About 0.3 seconds at a beep reader, then the fare deducts on the spot.</td></tr>
            </tbody>
        </table>
        <figure class="frame">
            <img src="assets/img/rfid-tags.jpg" alt="13.56 MHz RFID cards and tags laid out together" width="1280" height="960">
            <figcaption>Same frequency, many shapes: card, fob, sticker, disc.</figcaption>
        </figure>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">Two relatives</p>
        <h2>Passive RFID and NFC are neighbors, not twins.</h2>
    </div>
    <div class="reasons">
        <article class="reason">
            <span>Passive RFID</span>
            <h3>The older idea.</h3>
            <p>A tag with no battery answers a reader. Warehouses use longer-range UHF tags. Access cards and fare cards use the short HF band.</p>
        </article>
        <article class="reason">
            <span>NFC</span>
            <h3>The pocket version.</h3>
            <p>Sony and Philips built a short-range profile that phones could join. A handset can be the reader, the card, or a peer.</p>
        </article>
        <article class="reason">
            <span>Sensor tags</span>
            <h3>The quiet branch.</h3>
            <p>Add a sensing element and the same wake-up can return temperature or gases tied to spoilage. That tag is not a fare card. It still has no battery to replace.</p>
        </article>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">On the beep card</p>
        <h2>Three steps between load and platform.</h2>
    </div>
    <div class="steps">
        <article class="step">
            <b>01</b>
            <h3>Load value</h3>
            <p>Top up at a kiosk, through an e-wallet, or with an NFC phone. The pesos sit on the card.</p>
        </article>
        <article class="step">
            <b>02</b>
            <h3>Tap the reader</h3>
            <p>Hold the card near the gate or terminal. The field wakes the DESFire chip for about a third of a second.</p>
        </article>
        <article class="step">
            <b>03</b>
            <h3>Deduct and go</h3>
            <p>The fare leaves the stored balance offline. No coins, no signal bars, no single-journey queue.</p>
        </article>
    </div>
    <div class="actions">
        <a class="btn btn-amber" href="beep.php">See it as a product</a>
        <a class="btn btn-ghost" href="pioneers.php">The people before the gate</a>
    </div>
</section>

<section class="band">
    <div class="pair">
        <figure class="shot">
            <img src="assets/img/nfc-phones.jpg" alt="Nokia 6131 NFC phone reading a tag poster" width="1944" height="1300">
            <figcaption>Nokia 6131 NFC, 2007, reading a poster. Photo: Timo Arnall, Wikimedia Commons.</figcaption>
        </figure>
        <figure class="shot">
            <img src="assets/img/felica-reader.jpg" alt="Sony FeliCa contactless card reader and writer" width="2000" height="2000">
            <figcaption>Sony RC-S370 FeliCa reader. Sony’s transit chips fed the NFC design. Photo: Wikimedia Commons.</figcaption>
        </figure>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
