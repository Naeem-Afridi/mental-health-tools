<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Shortcodes:
 * [bmi_calculator]
 * [phq9_form]
 * [oci_form]
 * [hai18_form]
 * [epds_form]
 * [iesr_form]
 */

add_shortcode('bmi_calculator', 'mht_bmi_calculator');
add_shortcode('phq9_form', 'mht_phq9_form');
add_shortcode('oci_form', 'mht_oci_form');
add_shortcode('hai18_form', 'mht_hai18_form');
add_shortcode('epds_form', 'mht_epds_form');
add_shortcode('iesr_form', 'mht_iesr_form');

function mht_bmi_calculator() {
    ob_start(); ?>
    <div class="mht-card mht-bmi">
        <div class="mht-head"><h3>BMI Calculator</h3></div>

        <div class="mht-bmi-grid">
            <div class="mht-bmi-fields">
                <label class="mht-label" for="mht-bmi-weight">Weight</label>
                <div class="mht-input-wrap">
                    <input id="mht-bmi-weight" class="mht-input" type="number" step="0.1" min="0" placeholder="75">
                    <span class="mht-input-addon">kg</span>
                </div>
                <div class="mht-help">Enter your weight in kilograms</div>

                <label class="mht-label" for="mht-bmi-height">Height</label>
                <div class="mht-input-wrap">
                    <input id="mht-bmi-height" class="mht-input" type="number" step="0.01" min="0" placeholder="1.75">
                    <span class="mht-input-addon">m</span>
                </div>
                <div class="mht-help">Enter your height in metres</div>

                <div class="mht-actions">
                    <button type="button" class="mht-btn" data-bmi-action="calc">Recalculate</button>
                    <button type="button" class="mht-btn mht-btn-ghost" data-bmi-action="clear">Clear</button>
                </div>
            </div>

            <div class="mht-result-box">
                <div class="mht-bmi-title">Body Mass Index (BMI)</div>
                <div class="mht-bmi-value" id="mht-bmi-value">—</div>
                <div class="mht-bmi-chip" id="mht-bmi-chip">Awaiting input</div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// Pregnancy Due Date Calculator
function mht_due_date_calculator() {
    ob_start(); ?>
    <div class="mht-tool mht-card">
        <h3>Pregnancy Due Date Calculator</h3>
        <form id="mht-due-date-form">
            <p>
                <label>Last Menstrual Period (LMP):
                    <input class="ddc-input" type="date" id="mht-lmp-date" required>
                </label>
            </p>
            <p>
                <label>Cycle Length (days):
                    <input class="ddc-input" type="number" id="mht-cycle-length" value="28" required>
                </label>
            </p>
            <button type="submit" class="mht-btn">Calculate</button>
            <button type="reset" class="mht-btn mht-btn-ghost">Reset</button>
        </form>
         <div class="mht-result-box">
        <p class="est-date"><strong class="mht-bmi-title">Estimated Due Date:</strong>-</p>
        <p class="gestational-age"><strong class="mht-bmi-title">Gestational Age:</strong> - </p>
      </div>
        <!-- <div id="mht-due-date-result"></div> -->
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('mht_due_date', 'mht_due_date_calculator');

// Pregnancy Due Date Calculator (from Ultrasound Scan)
// Pregnancy Due Date Calculator Shortcode
function mht_pregnancy_due_date_calculator() {
    ob_start(); ?>
    <div class="mht-tool mht-card">
        <h3>Pregnancy Due Date Calculator (by Ultrasound)</h3>
        <form id="mht-pregnancy-form">
            <p>
                <label>Enter scan date:
                    <input class="ddc-input" type="date" id="mht-scan-date" required>
                </label>
            </p>
            <p>
                <label>Gestation (in weeks):
                    <input class="ddc-input" type="number" id="mht-scan-weeks" min="0" required>
                </label>
            </p>
            <p>
                <label>Gestation (in days):
                    <input class="ddc-input" type="number" id="mht-scan-days" min="0" max="6" required>
                </label>
            </p>
            <p>
                <button class="mht-btn" type="button" id="mht-pregnancy-calc">Calculate</button>
                <button class="mht-btn mht-btn-ghost" type="reset">Reset</button>
            </p>
        </form>

        <div id="mht-pregnancy-result" class="mht-result-box">
            <p><strong>Estimated date of delivery (EDD):</strong> <span id="mht-edd">No result calculated</span></p>
            <p><strong>Gestation today:</strong> <span id="mht-gestation">No result calculated</span></p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode("pregnancy_due_date_scan", "mht_pregnancy_due_date_calculator");



/** ===== Generic questionnaire builder ===== */


function mht_render_scale_form($title, $questions, $scale_options, $scale_key) {
    ob_start(); ?>
    <div class="mht-card">
        <div class="mht-head"><h3><?php echo esc_html($title); ?></h3></div>
        <form class="mht-form" data-scale="<?php echo esc_attr($scale_key); ?>">
            <?php foreach ($questions as $i => $q): ?>
                <div class="mht-row">
                    <div class="mht-row-q"><?php echo esc_html($q); ?></div>
                    <select name="q<?php echo $i; ?>" class="mht-select">
                        <?php foreach ($scale_options as $value => $label): ?>
                            <option value="<?php echo esc_attr($value); ?>">
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endforeach; ?>
            <div class="mht-actions">
                <button type="submit" class="mht-btn">Calculate</button>
                <button type="reset" class="mht-btn mht-btn-ghost">Clear</button>
            </div>
        </form>
        <div class="mht-result-box">
                <div class="mht-bmi-title"><?php echo esc_html($title); ?></div>
                <div class="mht-result" id="mht-value">—</div>
            </div>
        <!-- <div class="mht-result" aria-live="polite"></div> -->
    </div>
    <?php
    return ob_get_clean();
}





function mht_phq9_form() {
    $questions = [
        "Little interest or pleasure in doing things",
        "Feeling down, depressed, or hopeless",
        "Trouble falling or staying asleep, or sleeping too much",
        "Feeling tired or having little energy",
        "Poor appetite or overeating",
        "Feeling bad about yourself — or that you are a failure or have let yourself or your family down",
        "Trouble concentrating on things, such as reading the newspaper or watching television",
        "Moving or speaking so slowly that other people could have noticed? Or the opposite — being so fidgety or restless that you have been moving around a lot more than usual",
        "Thoughts that you would be better off dead or of hurting yourself in some way"
    ];
    $scale = [
        0 => "0 - Not at all",
        1 => "1 - Several days",
        2 => "2 - More than half the days",
        3 => "3 - Nearly every day"
    ];
return mht_render_scale_form('Patient Health Questionnaire (PHQ-9)', $questions, $scale, 'phq9');
}

// ==========================
// GAD-7 Anxiety Test
// ==========================
function mht_gad7_shortcode() {
    $questions = [
        "Feeling nervous, anxious or on edge?",
        "Not being able to stop or control worrying?",
        "Worrying too much about different things?",
        "Trouble relaxing?",
        "Being so restless that it is hard to sit still?",
        "Becoming easily annoyed or irritable?",
        "Feeling afraid as if something awful might happen?"
    ];
    $scale = [
        0 => "Not at all",
        1 => "Several days",
        2 => "More than half the days",
        3 => "Nearly every day"
    ];
    return mht_render_scale_form('GAD-7 Anxiety Test', $questions, $scale, 'gad7');
}
add_shortcode('mht_gad7', 'mht_gad7_shortcode');



function mht_oci_form()   {
     $questions = [
        "I have saved up so many things that they get in the way",
        "I check things more often than necessary",
        "I get upset if objects are not arranged properly",
        "I feel compelled to count while I am doing things",
        "I find it difficult to touch an object when I know it has been touched by strangers",
        "I find it difficult to control my own thoughts",
        "I collect things I don't need",
        "I repeatedly check doors, windows, drawers, etc.",
        "I get upset if others change the way I have arranged things",
        "I feel I have to repeat certain numbers",
        "I sometimes have to wash or clean myself simply because I feel contaminated",
        "I am upset by unpleasant thoughts that come into my mind against my will",
        "I avoid throwing things away because I am afraid I might need them later",
        "I repeatedly check gas/water taps and light switches after turning them off",
        "I need things to be arranged in a particular way",
        "I feel that there are good and bad numbers",
        "I wash my hands more often and longer than necessary",
        "I frequently get nasty thoughts and have difficulty in getting rid of them"
    ];
    $scale = [
        0 => "0 - Not at all",
        1 => "1 - Several days",
        2 => "2 - More than half the days",
        3 => "3 - Nearly every day"
    ];
    return mht_render_scale_form('Obsessive Compulsive Inventory – Revised (OCI-R)',$questions, $scale, 'oci'); 
}



function mht_hai18_form() {
     $questions = [
        "Worry about serious illness",
        "Fear of having a disease",
        "Preoccupation with physical symptoms",
        "Checking body for signs of illness",
        "Avoidance of illness-related situations",
        "Reassurance seeking",
        "Misinterpretation of bodily symptoms",
        "Intrusive illness-related thoughts",
        "Illness concerns affecting daily life",
        "Fear of death due to illness",
        "Concerns despite medical reassurance",
        "Physical symptoms cause anxiety",
        "Belief in vulnerability to illness",
        "Need for medical tests",
        "Health information searching",
        "Impact on relationships due to illness fears",
        "Difficulty controlling illness thoughts",
        "Belief that symptoms are serious"
    ];
    $scale = [
        0 => "Not at all",
        1 => "Several days",
        2 => "More than half the days",
        3 => "Nearly every day"
    ];
    return mht_render_scale_form('Health Anxiety Inventory (HAI-18)',$questions, $scale, 'hai18'); 
}

function mht_epds_form()  { 
    $questions = [
        "I have been able to laugh and see the funny side of things",
        "I have looked forward with enjoyment to things",
        "I have blamed myself unnecessarily when things went wrong",
        "I have been anxious or worried for no good reason",
        "I have felt scared or panicky for no very good reason",
        "Things have been getting on top of me",
        "I have been so unhappy that I have had difficulty sleeping",
        "I have felt sad or miserable",
        "I have been so unhappy that I have been crying",
        "The thought of harming myself has occurred to me"
    ];
    $scale = [
        0 => "Not at all",
        1 => "Several days",
        2 => "More than half the days",
        3 => "Nearly every day"
    ];
    
    return mht_render_scale_form('Edinburgh Postnatal Depression Scale (EPDS)',$questions, $scale, 'epds'); 
}
function mht_iesr_form()  { 
    
    $questions = [
        "Any reminder brought back feelings about it",
        "I had trouble staying asleep",
        "Other things kept making me think about it",
        "I felt irritable and angry",
        "I avoided letting myself get upset when I thought about it",
        "I thought about it when I didn’t mean to",
        "I felt as if it hadn’t happened or wasn’t real",
        "I stayed away from reminders of it",
        "Pictures about it popped into my mind",
        "I was jumpy and easily startled",
        "I tried not to think about it",
        "I was aware that I still had a lot of feelings about it, but I didn’t deal with them",
        "My feelings about it were kind of numb",
        "I found myself acting or feeling like I was back at that time",
        "I had trouble falling asleep",
        "I had waves of strong feelings about it",
        "I tried to remove it from my memory",
        "I had trouble concentrating",
        "Reminders of it caused me to have physical reactions",
        "I had dreams about it",
        "I felt watchful and on-guard",
        "I tried not to talk about it"
    ];
    $scale = [
        0 => "Not at all",
        1 => "Several days",
        2 => "More than half the days",
        3 => "Nearly every day"
    ];
    
    
    return mht_render_scale_form('Impact of Event Scale – Revised (IES-R)',$questions, $scale, 'iesr'); }
