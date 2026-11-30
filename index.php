<?php
$pageTitle = 'Nearfield — NFC, passive RFID, and the beep card';
$pageDescription = 'An infographic field guide to near-field communication: how a batteryless chip works, who built it, and how the beep card uses it.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div>
        <p class="kicker">Field guide · Andrew Brozo</p>
        <h1>A card with no battery can still open the gate.</h1>
        <p class="lede">Near-field communication is passive RFID brought in close. A reader’s radio field wakes a chip a few centimeters away, the chip answers, and the whole exchange is over before a commuter finishes the step.</p>
        <div class="actions">
            <a class="btn btn-amber" href="beep.php">The beep card</a>
            <a class="btn btn-ghost" href="technology.php">How the field works</a>
        </div>
    </div>
    <figure class="hero-photo">
        <img src="assets/img/mrt-shaw.jpg" alt="MRT Line 3 train crossing Shaw Boulevard in Manila" width="1920" height="1440">
        <div class="float-stat">
            <strong>13.56</strong>
            <span>megahertz. The frequency of a contactless fare.</span>
        </div>
        <figcaption>MRT-3 at Shaw Boulevard. Photo: Judgefloro, Wikimedia Commons.</figcaption>
    </figure>
</section>

<section class="meter" aria-label="beep scale, May 2026">
    <div><b>13M</b><span>cards issued</span></div>
    <div><b>3.3B</b><span>transactions</span></div>
    <div><b>₱68.3B</b><span>transaction value</span></div>
    <div><b>106.2K</b><span>loading channels</span><small>beep figures, May 2026</small></div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">01 — Background</p>
        <h2>Three things the chip actually does.</h2>
    </div>
    <div class="facts">
        <div class="fact-list">
            <article class="fact">
                <em>01</em>
                <div>
                    <h3>Contactless data</h3>
                    <p>Identity and value move by radio, not by a metal contact. The useful range is centimeters, which is why a pocketful of cards does not all pay at once.</p>
                </div>
            </article>
            <article class="fact">
                <em>02</em>
                <div>
                    <h3>Zero batteries</h3>
                    <p>The card is asleep until a reader, or a phone, bathes it in an electromagnetic field. That field is the power supply.</p>
                </div>
            </article>
            <article class="fact">
                <em>03</em>
                <div>
                    <h3>A chip, not a machine</h3>
                    <p>No motor, no charging port, no glass to crack. The same batteryless idea can store a fare or, on other tags, report temperature and spoilage gases when a phone wakes them.</p>
                </div>
            </article>
        </div>
        <aside class="panel">
            <h3>Passive, on purpose.</h3>
            <p>Active RFID carries its own battery and can shout across a warehouse. Passive RFID waits. NFC is the short-range, phone-friendly branch of that wait: 13.56 MHz, ISO/IEC 14443, a tap instead of a scan.</p>
            <svg class="arcs" viewBox="0 0 180 180" aria-hidden="true">
                <circle cx="40" cy="90" r="6" fill="#e3a04a"/>
                <path d="M58 90c12-18 28-18 40 0" fill="none" stroke="#d7e4f1" stroke-width="3" stroke-linecap="round"/>
                <path d="M58 90c20-34 52-34 74 0" fill="none" stroke="#8eb6dc" stroke-width="3" stroke-linecap="round"/>
                <path d="M58 90c28-50 78-50 108 0" fill="none" stroke="#e3a04a" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </aside>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">02 — Why it lasts</p>
        <h2>Cheap enough to lose. Tough enough to keep.</h2>
    </div>
    <div class="reasons">
        <article class="reason">
            <span>Ultra-low cost</span>
            <h3>Pennies per chip.</h3>
            <p>A passive tag skips the battery, the holder, and the charging circuit. That is what makes a fare card ordinary instead of a gadget.</p>
        </article>
        <article class="reason">
            <span>Zero maintenance</span>
            <h3>Nothing to charge.</h3>
            <p>No scheduled battery swap, no cable, no dead card on a Monday morning. The reader brings the energy every time.</p>
        </article>
        <article class="reason">
            <span>Extreme durability</span>
            <h3>Solid state.</h3>
            <p>Sealed tags survive freezers, wash cycles, vibration, and a commute. There is no moving part to fatigue.</p>
        </article>
    </div>
</section>

<section class="band">
    <div class="split">
        <figure class="frame">
            <img src="assets/img/rfid-tags.jpg" alt="Assorted 13.56 megahertz RFID tags, cards, and key fobs" width="1280" height="960">
            <figcaption>13.56 MHz tags in cards, fobs, and stickers. Photo: Wikimedia Commons.</figcaption>
        </figure>
        <div>
            <p class="kicker">One family, two jobs</p>
            <h2>Payment is the famous use. Sensing is the quiet one.</h2>
            <p>The pitch behind this site treats NFC and passive RFID as a single batteryless platform. A beep card stores value and a fare table. A sensor tag, built on the same idea, can be read for temperature or gases associated with spoilage — only when something asks.</p>
            <div class="note"><strong>The beep card does not smell your lunch.</strong> It is the payment branch: a stored-value chip for rails, buses, and shop counters. The sensing branch is a different tag with a different job.</div>
            <div class="actions">
                <a class="btn btn-navy" href="pioneers.php">Who made this possible</a>
            </div>
        </div>
    </div>
</section>

<section class="band">
    <div class="section-head">
        <p class="index">03 — A short line of descent</p>
        <h2>From a notebook sketch to a station gate.</h2>
    </div>
    <div class="rail">
        <article>
            <b>1973</b>
            <p>Mario Cardullo’s patent describes a batteryless transponder with memory.</p>
        </article>
        <article>
            <b>1983</b>
            <p>Charles Walton’s patent is the first to print the letters RFID.</p>
        </article>
        <article>
            <b>2002</b>
            <p>Sony and Philips shape that short-range idea into NFC.</p>
        </article>
        <article>
            <b>2004</b>
            <p>Nokia joins them to found the NFC Forum.</p>
        </article>
        <article>
            <b>2015</b>
            <p>beep opens on Manila’s rail lines as a stored-value tap.</p>
        </article>
    </div>
</section>

<section class="band">
    <div class="split">
        <div>
            <p class="kicker">04 — The product</p>
            <h2>In Manila, the chip is a beep card.</h2>
            <p>Reload it, hold it near the reader for a fraction of a second, and the fare leaves the card. No exact coins. No ticket window for the everyday trip. The value sits on the card, so the gate does not need your mobile data.</p>
            <div class="actions">
                <a class="btn btn-amber" href="beep.php">Open the card advertisement</a>
                <a class="btn btn-ghost" href="technology.php">The three-step tap</a>
            </div>
        </div>
        <figure class="frame">
            <img src="assets/img/mrt-north.jpg" alt="North Avenue MRT station platform and train" width="1280" height="960">
            <figcaption>North Avenue station, MRT-3. Photo: Judgefloro, Wikimedia Commons.</figcaption>
        </figure>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
