</main>
<footer class="colophon">
    <div class="colophon-grid">
        <div>
            <p class="brand-type brand-type-foot">
                <strong>Nearfield</strong>
                <small>A study site, not the official beep desk.</small>
            </p>
            <p>Prepared from Andrew Brozo’s pitch on NFC and passive RFID, checked against public patent history and AF Payments’ own figures.</p>
        </div>
        <div>
            <h2>Study desk</h2>
            <p>Andrew Brozo<br>
            <a href="mailto:brozoandrewm@gmail.com">brozoandrewm@gmail.com</a><br>
            <a href="tel:+639514908663">0951-490-8663</a><br>
            Rodriguez, Rizal</p>
        </div>
        <div>
            <h2>On this site</h2>
            <ul>
                <?php foreach (nav_items() as $href => $label): ?>
                    <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2>Official beep</h2>
            <p>Card service, loads, and station help stay with AF Payments Inc.</p>
            <p><a href="https://beep.com.ph/" rel="noopener">beep.com.ph</a><br>
            (02) 8 737-9600</p>
        </div>
    </div>
    <p class="colophon-note">Photographs: Lemelson-MIT Program; NYU Tandon School of Engineering; Wikimedia Commons (MRT-3 Shaw Boulevard, LRT-2, North Avenue station, Nokia 6131, Sony RC-S370, 13.56 MHz tags, contactless bank card). beep is a trademark of its owner.</p>
</footer>
<button class="back-to-top" type="button" aria-label="Back to the top of the page" title="Back to top">
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M12 19V5M5.5 11.5 12 5l6.5 6.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>
<script src="assets/js/site.js"></script>
</body>
</html>
