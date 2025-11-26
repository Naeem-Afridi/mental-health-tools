<?php
/**
 * BMI Calculator V2 - Shortcode only (Updated)
 * File: includes/bmi-calculator-v2.php
 * Usage: Place this file in your plugin's includes/ directory and require it from the main plugin file.
 * Shortcode: [bmi_calculator_v2]
 *
 * Notes on updates:
 * - Unit syncing: selecting US unit (ft or lb) on one control will switch the other to US units automatically and vice-versa for metric.
 * - Height parsing for 'ft' accepts formats: 5, 5.10 (5 ft 10 in), 5.5 (5.5 ft treated as decimal feet), "5 10", "5'10\"".
 * - Robust validation for ft inputs and correct conversion to meters including inches.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function bmi_mht_bmi_v2_shortcode( $atts ) {
    // ensure assets and scripts load only when shortcode is used
    add_action( 'wp_footer', 'bmi_mht_bmi_v2_print_scripts' );

    ob_start();
    ?>
    <div class="bmi_mht-bmi-v2" id="bmi_mht-bmi-v2">
        <div class="bmi_mht-bmi-left">
            <h2 class="bmi_mht-title">Find your <strong>BMI</strong></h2>

            <form id="bmi_mht-bmi-form" class="bmi_mht-bmi-form" novalidate>
                <div class="bmi_mht-field">
                    <label for="bmi_mht-height">Height</label>
                    <div class="bmi_mht-input-row">
                        <input id="bmi_mht-height" name="height" type="text" inputmode="decimal" aria-describedby="height-desc" required  />
                        <select id="bmi_mht-height-unit" name="height_unit" aria-label="Height unit">
                            <option value="cm">cm</option>
                            <option value="m">m</option>
                            <option value="ft">ft</option>
                        </select>
                    </div>
                    <div id="height-desc" class="bmi_mht-input-hint">Enter numeric value. For feet, you can use 5.10 (5ft 10in) or 5'10\" or 5 10.</div>
                    <div class="bmi_mht-error" id="bmi_mht-error-height" aria-live="polite"></div>
                </div>

                <div class="bmi_mht-field">
                    <label for="bmi_mht-weight">Weight</label>
                    <div class="bmi_mht-input-row">
                        <input id="bmi_mht-weight" name="weight" type="text" inputmode="decimal" aria-describedby="weight-desc" required />
                        <select id="bmi_mht-weight-unit" name="weight_unit" aria-label="Weight unit">
                            <option value="kg">kg</option>
                            <option value="lb">lbs</option>
                        </select>
                    </div>
                    <div id="weight-desc" class="bmi_mht-input-hint">Enter numeric value only</div>
                    <div class="bmi_mht-error" id="bmi_mht-error-weight" aria-live="polite"></div>
                </div>

                <div class="bmi_mht-field">
                    <label for="bmi_mht-age">Age</label>
                    <div class="bmi_mht-input-row">
                        <input id="bmi_mht-age" name="age" type="number" inputmode="numeric" min="1" max="120" aria-describedby="age-desc" required />
                    </div>
                    <div id="age-desc" class="bmi_mht-input-hint">Years (1 - 120)</div>
                    <div class="bmi_mht-error" id="bmi_mht-error-age" aria-live="polite"></div>
                </div>

                <div class="bmi_mht-actions">
                    <button type="button" id="bmi_mht-calc-btn" class="bmi_mht-btn bmi_mht-btn-calc">CALCULATE</button>
                    <!-- <button type="button" id="bmi_mht-reset-btn" class="bmi_mht-btn bmi_mht-btn-reset">NEW CALCULATION</button> -->
                </div>
            </form>
        </div>

        <div class="bmi_mht-bmi-right" aria-live="polite">
            <h3 class="bmi_mht-results-title">Your <strong>BMI Results:</strong></h3>

            <div class="bmi_mht-result-cards">
                <div class="bmi_mht-card bmi_mht-bmi-score">
                    <div class="bmi_mht-card-label">BMI Score</div>
                    <div id="bmi_mht-bmi-value" class="bmi_mht-card-value">—</div>
                </div>

                <div class="bmi_mht-card bmi_mht-bmi-category">
                    <div class="bmi_mht-card-label">Category</div>
                    <div id="bmi_mht-bmi-category" class="bmi_mht-card-value">—</div>
                </div>
            </div>

            <p id="bmi_mht-bmi-message" class="bmi_mht-bmi-message">Fill the form and press Calculate to see your BMI.</p>
             <div class="bmi_mht-actions">
                    <button type="button" id="bmi_mht-reset-btn" class="bmi_mht-btn bmi_mht-btn-reset">NEW CALCULATION</button>
                </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'bmi_calculator_v2', 'bmi_mht_bmi_v2_shortcode' );

// Inline CSS and JS printed in footer when shortcode is present
function bmi_mht_bmi_v2_print_scripts() {
    // only print on single pages / posts where shortcode is present
    global $post;
    if ( ! $post || false === has_shortcode( $post->post_content, 'bmi_calculator_v2' ) ) {
        return;
    }

    // Inline CSS (kept here to avoid extra files; you can move to CSS file later)
    ?>
     <style>
    /* Basic reset */
    .bmi_mht-bmi-v2 { box-sizing: border-box; width:100%; max-width:1200px; margin:30px auto; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; display:flex; gap:0; border-radius:10px; overflow:hidden; }

    /* Two-column layout */
    .bmi_mht-bmi-left { flex:1; padding:48px 56px; background: linear-gradient(135deg,#2b6bff,#2250ff); display: flex;
    justify-content: space-between;
    flex-direction: column;} 
    .bmi_mht-bmi-right { flex:1; padding:48px 56px; background:#07123a; color:#bfe0ff; display: flex;
    justify-content: space-between;
    flex-direction: column; }

    .bmi_mht-title{ color: #fff !important; font-size:32px; margin:0 0 28px; }
    .bmi_mht-title strong{ font-weight:700; }

    .bmi_mht-field{ margin-bottom:22px; }
    .bmi_mht-field label{ display:block; color:#d9ecff; margin-bottom:8px; font-weight:600; }

    .bmi_mht-input-row{ display:flex; gap:12px; align-items:center; }
    .bmi_mht-input-row input{ flex:1 1 100%; padding:14px 18px; border-radius:26px; border:none; outline:none; font-size:16px; }
    .bmi_mht-input-row select{ padding:14px 18px; border-radius:26px; border:none; background:rgba(255,255,255,0.9); }

    .bmi_mht-input-hint{ font-size:12px; color:rgba(255,255,255,0.8); margin-top:6px; }

    .bmi_mht-actions{ margin-top:20px; display:flex; gap:18px; }
    .bmi_mht-btn{ padding:12px 28px !important; border-radius:28px; border:none; cursor:pointer; font-weight:700; letter-spacing:2px; }
    .bmi_mht-btn-calc{ background:linear-gradient(90deg,#1CD6D6,#19BCBC); color:#000F53 !important; }
    .bmi_mht-btn-reset{ background:linear-gradient(90deg,#1CD6D6,#19BCBC); color:#000F53 !important; }

    /* Right side results */
    .bmi_mht-results-title{ color:#fff !important; margin:0 0 20px; }
    .bmi_mht-result-cards{ display:flex; gap:18px; margin-bottom:18px; }
    .bmi_mht-card{ background:#455BFF; flex:1; padding:18px; border-radius:10px; text-align:center; min-height:120px; }
    .bmi_mht-card-label{ font-size:14px; color:#d0e7ff; margin-bottom:12px; }
    .bmi_mht-card-value{ font-size:36px; color:#fff; font-weight:800; line-height:1.2em; }
    .bmi_mht-bmi-message{ color:#9fc9ff; font-size:13px; margin-top:6px; }

    .bmi_mht-error{ color:#ffccd5; font-size:13px; margin-top:6px; }

    /* responsive */
    @media (max-width:900px){
        .bmi_mht-bmi-v2{flex-direction:column;padding:0 12px;}
        .bmi_mht-bmi-left,.bmi_mht-bmi-right{padding:28px}
        .bmi_mht-result-cards{flex-direction:row}
    }

    @media (max-width:520px){
        .bmi_mht-result-cards{flex-direction:column}
        .bmi_mht-input-row select{ width:90px; }
    }

    /* Example: include uploaded design image as background near the container (reference only)
       The path below is the uploaded file path provided by you. */
    .bmi_mht-bmi-v2::after{ content:""; display:block; position:relative; height:0; }
    </style>


    <script>
    (function(){
        // helper functions
        function $(sel, ctx){ return (ctx||document).querySelector(sel); }
        function $all(sel, ctx){ return Array.prototype.slice.call((ctx||document).querySelectorAll(sel)); }

        var form = document.getElementById('bmi_mht-bmi-form');
        if(!form) return;

        var heightEl = document.getElementById('bmi_mht-height');
        var heightUnitEl = document.getElementById('bmi_mht-height-unit');
        var weightEl = document.getElementById('bmi_mht-weight');
        var weightUnitEl = document.getElementById('bmi_mht-weight-unit');
        var ageEl = document.getElementById('bmi_mht-age');

        var calcBtn = document.getElementById('bmi_mht-calc-btn');
        var resetBtn = document.getElementById('bmi_mht-reset-btn');

        var bmiValueEl = document.getElementById('bmi_mht-bmi-value');
        var bmiCatEl = document.getElementById('bmi_mht-bmi-category');
        var bmiMsgEl = document.getElementById('bmi_mht-bmi-message');

        // Scroll helper (mobile only)
function scrollToEl(el) {
    if (window.innerWidth <= 900) {  // mobile/tablet
        el.scrollIntoView({ behavior: "smooth", block: "start" });
    }
}

var resultsBox = document.querySelector('.bmi_mht-bmi-right');
var formBox = document.querySelector('.bmi_mht-bmi-left');


        var errHeight = document.getElementById('bmi_mht-error-height');
        var errWeight = document.getElementById('bmi_mht-error-weight');
        var errAge = document.getElementById('bmi_mht-error-age');

        function clearErrors(){ errHeight.textContent=''; errWeight.textContent=''; errAge.textContent=''; }

        // Unit syncing: if user switches to lb <-> set height to ft; if user switches to kg <-> set height to cm
        function syncUnitsFromHeight(){
            var hUnit = heightUnitEl.value;
            if(hUnit === 'ft'){
                weightUnitEl.value = 'lb';
            } else {
                // metric
                weightUnitEl.value = 'kg';
            }
        }
        function syncUnitsFromWeight(){
            var wUnit = weightUnitEl.value;
            if(wUnit === 'lb'){
                heightUnitEl.value = 'ft';
            } else {
                // default to cm for metric
                heightUnitEl.value = 'cm';
            }
        }

        heightUnitEl.addEventListener('change', function(){ syncUnitsFromHeight(); });
        weightUnitEl.addEventListener('change', function(){ syncUnitsFromWeight(); });

        // Parse feet input into total inches and then meters
        function parseFeetInputToMeters(input){
            // Accept formats: "5", "5.10", "5.5", "5 10", "5'10\"" - return meters or NaN
            var raw = String(input).trim();
            if(raw === '') return NaN;

            // replace common separators
            raw = raw.replace(/\u2019|\u2018|\u201C|\u201D/g,''); // strip fancy quotes
            // handle formats like 5'10" or 5'10
            var m = raw.match(/^(\d+)\s*'\s*(\d+)(?:\")?$/);
            if(m){
                var ft = Number(m[1]);
                var inch = Number(m[2]);
                return ((ft * 12) + inch) * 0.0254;
            }

            // handle space separated: "5 10"
            m = raw.match(/^(\d+)\s+(\d+)$/);
            if(m){
                var ft2 = Number(m[1]);
                var inch2 = Number(m[2]);
                return ((ft2 * 12) + inch2) * 0.0254;
            }

            // handle decimal with dot
            if(raw.indexOf('.') !== -1){
                var parts = raw.split('.');
                var intPart = parts[0];
                var decPart = parts[1] || '';
                // if decimal part length <= 2 and value <= 11 -> treat as feet.inches (e.g., 5.10 => 5ft 10in)
                if(decPart.length <= 2 && Number(decPart) <= 11){
                    var feet = Number(intPart);
                    var inches = Number(decPart);
                    return ((feet * 12) + inches) * 0.0254;
                } else {
                    // treat as decimal feet: e.g., 5.5 ft = 5.5 * 0.3048 m
                    var decimalFeet = parseFloat(raw);
                    return decimalFeet * 0.3048;
                }
            }

            // plain integer: feet only
            if(/^[0-9]+$/.test(raw)){
                var feetOnly = Number(raw);
                return feetOnly * 0.3048;
            }

            // if none matched, try parseFloat fallback
            var fallback = parseFloat(raw);
            if(!isNaN(fallback)){
                // ambiguous number: treat as feet
                return fallback * 0.3048;
            }

            return NaN;
        }

        function isNumeric(v){ return v !== '' && !isNaN(v) && isFinite(v); }

        function validate(){
            clearErrors();
            var valid = true;
            var h = heightEl.value.trim();
            var w = weightEl.value.trim();
            var a = ageEl.value.trim();
            var hUnit = heightUnitEl.value;
            var wUnit = weightUnitEl.value;

            // Height validation
            if(h === ''){ errHeight.textContent = 'Height is required.'; valid=false; }
            else if(hUnit === 'ft'){
                var meters = parseFeetInputToMeters(h);
                if(isNaN(meters) || meters <= 0){ errHeight.textContent = 'Please enter a valid height in feet (e.g. 5.10 or 5\'10\" or 5 10).'; valid=false; }
            } else {
                // metric cm or m
                if(!isNumeric(h)) { errHeight.textContent = 'Please enter a numeric height.'; valid=false; }
                else if(Number(h) <= 0){ errHeight.textContent = 'Height must be greater than zero.'; valid=false; }
            }

            // Weight validation
            if(w === ''){ errWeight.textContent = 'Weight is required.'; valid=false; }
            else if(!isNumeric(w)) { errWeight.textContent = 'Please enter a numeric weight.'; valid=false; }
            else if(Number(w) <= 0) { errWeight.textContent = 'Weight must be greater than zero.'; valid=false; }

            // Age validation
            if(a === '' || !/^[0-9]+$/.test(a)) { errAge.textContent = 'Please enter a valid age.'; valid=false; }
            else if(Number(a) < 1 || Number(a) > 120) { errAge.textContent = 'Age must be between 1 and 120.'; valid=false; }

            return valid;
        }

        function toMeters(value, unit){
            var v = value;
            if(unit === 'cm') return Number(v)/100;
            if(unit === 'm') return Number(v);
            if(unit === 'ft') return parseFeetInputToMeters(v);
            return Number(v);
        }

        function lbsToKg(lb){ return Number(lb) * 0.45359237; }

        function calculateBMI() {

    clearErrors();
    let hasError = false;

    // Run validation
    if (!validate()) {
        return false; // ❌ stop + tell caller validation failed
    }

    var hValRaw = heightEl.value.trim();
    var hUnit = heightUnitEl.value;
    var wVal = Number(weightEl.value.trim());
    var wUnit = weightUnitEl.value;

    // Convert height + weight
    var height_m = toMeters(hValRaw, hUnit);
    var weight_kg = (wUnit === 'lb') ? lbsToKg(wVal) : wVal;

    if (isNaN(height_m) || height_m <= 0) {
        errHeight.textContent = 'Converted height must be greater than zero.';
        return false; // ❌ important
    }

    var bmi = weight_kg / (height_m * height_m);
    var bmiRounded = Math.round(bmi * 10) / 10;

    // Category
    var category = '';
    if (bmi < 18.5) category = 'Underweight';
    else if (bmi < 24.9) category = 'Normal weight';
    else if (bmi < 29.9) category = 'Overweight';
    else category = 'Obese';

    // Output results
    bmiValueEl.textContent = bmiRounded.toFixed(1);
    bmiCatEl.textContent = category;
    bmiMsgEl.textContent =
        'Result calculated. This is an estimate — consult a professional for medical advice.';

    return true; // ✔ success
}


calcBtn.addEventListener('click', function(e){
    const ok = calculateBMI();

    if (ok) {
        // Only scroll if no errors
        scrollToEl(resultsBox);
    }
});


resetBtn.addEventListener('click', function(e){
    form.reset();
    clearErrors();
    bmiValueEl.textContent = '—';
    bmiCatEl.textContent = '—';
    bmiMsgEl.textContent = 'Fill the form and press Calculate to see your BMI.';
    scrollToEl(formBox);
});


        // allow keyboard 'Enter' to calculate when focus is on inputs
        $all('#bmi_mht-bmi-form input').forEach(function(inp){
            inp.addEventListener('keydown', function(ev){ if(ev.key === 'Enter'){ ev.preventDefault(); calculateBMI(); } });
        });

    })();
    </script>
    <?php
}

// End of file
