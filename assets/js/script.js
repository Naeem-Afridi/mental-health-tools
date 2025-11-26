document.addEventListener("DOMContentLoaded", () => {
  /** BMI **/
  const w = document.getElementById("mht-bmi-weight");
  const h = document.getElementById("mht-bmi-height");
  const valueEl = document.getElementById("mht-bmi-value");
  const chipEl = document.getElementById("mht-bmi-chip");

  function calcBMI() {
    if (!w || !h || !valueEl || !chipEl) return;
    const weight = parseFloat(w.value);
    const height = parseFloat(h.value);

    if (weight > 0 && height > 0) {
      const bmi = weight / (height * height);
      const bmiRounded = Math.round(bmi * 10) / 10;
      valueEl.textContent = bmiRounded.toFixed(1);

      let cat = "Normal";
      if (bmiRounded < 18.5) cat = "Underweight";
      else if (bmiRounded >= 25 && bmiRounded < 30) cat = "Overweight";
      else if (bmiRounded >= 30) cat = "Obese";
      chipEl.textContent = cat;
      chipEl.className =
        "mht-bmi-chip mht-bmi-" + cat.toLowerCase().replace(" ", "-");
    } else {
      valueEl.textContent = "—";
      chipEl.textContent = "Awaiting input";
      chipEl.className = "mht-bmi-chip";
    }
  }

  document.querySelectorAll('[data-bmi-action="calc"]').forEach((btn) => {
    btn.addEventListener("click", calcBMI);
  });
  document.querySelectorAll('[data-bmi-action="clear"]').forEach((btn) => {
    btn.addEventListener("click", () => {
      if (w) w.value = "";
      if (h) h.value = "";
      calcBMI();
    });
  });
  // live update on typing
  [w, h].forEach((el) => el && el.addEventListener("input", calcBMI));

  /** Questionnaires (PHQ-9, OCI-R, etc.) **/
  document.querySelectorAll(".mht-form").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      let sum = 0;
      form
        .querySelectorAll("select")
        .forEach((sel) => (sum += parseInt(sel.value || 0, 10)));
      const out = form.parentElement.querySelector(".mht-result");

      if (form.dataset.scale === "phq9") {
        // Apply PHQ-9 conditions
        let severity = "No depression";
        if (sum >= 5 && sum <= 9) severity = "Mild depression";
        else if (sum >= 10 && sum <= 14) severity = "Moderate depression";
        else if (sum >= 15 && sum <= 19)
          severity = "Moderately severe depression";
        else if (sum >= 20) severity = "Severe depression";

        // if (out) out.textContent = `Score: ${sum} (${severity})`;
        if (out) {
          const severityClass = severity.replace(/\s+/g, "-");
          out.innerHTML = `<p>Score: ${sum}<br> <span class="severity ${severityClass}">Severity: ${severity}</span></p>`;
        }
      }
      // Apply Anxiety Test Conditions
      else if (form.dataset.scale === "gad7") {
        let severity = "No Anxiety";
        if (sum >= 5 && sum <= 9) severity = "Mild Anxiety";
        else if (sum >= 10 && sum <= 14) severity = "Moderate Anxiety";
        else if (sum >= 15) severity = "Severe Anxiety";

        if (out) {
          const severityClass = severity.replace(/\s+/g, "-");
          out.innerHTML = `<p>Score: ${sum}<br> <span class="severity ${severityClass}">Severity: ${severity}</span></p>`;
        }
      }
      // Apply OCI Test Conditions
      else if (form.dataset.scale === "oci") {
        let severity = "No OCD";
        if (sum >= 5 && sum <= 9) severity = "Mild OCD";
        else if (sum >= 10 && sum <= 14) severity = "Moderate OCD";
        else if (sum >= 15) severity = "Severe OCD";

        if (out) {
          const severityClass = severity.replace(/\s+/g, "-");
          out.innerHTML = `<p>Score: ${sum}<br> <span class="severity ${severityClass}">Severity: ${severity}</span></p>`;
        }
      }
      // Apply HAI18 Test Conditions
      else if (form.dataset.scale === "hai18") {
        let severity = "Normal Health Anxiety";
        if (sum >= 18 && sum <= 22) severity = "Mild Health Anxiety";
        else if (sum >= 23 && sum <= 28) severity = "Moderate Health Anxiety";
        else if (sum >= 29) severity = "Severe Health Anxiety";

        if (out) {
          const severityClass = severity.replace(/\s+/g, "-");
          out.innerHTML = `<p>Score: ${sum}<br> <span class="severity ${severityClass}">Severity: ${severity}</span></p>`;
        }
      }
      // Apply EPDS Test Conditions
      else if (form.dataset.scale === "hai18") {
        let severity = "Normal";
        if (sum >= 10 && sum <= 12)
          severity = "Possible Depression (Monitor closely)";
        else severity = "Probable Depression (Further assessment needed)";

        if (out) {
          const severityClass = severity.replace(/\s+/g, "-");
          out.innerHTML = `<p>Score: ${sum}<br> <span class="severity ${severityClass}">Severity: ${severity}</span></p>`;
        }
      } 
      
/** IES-R (Impact of Event Scale - Revised) **/
else if (form.dataset.scale === "iesr") {
  let severity = "No PTSD Symptoms";
  if (sum >= 24 && sum <= 32) severity = "Mild Impact";
  else if (sum >= 33 && sum <= 36) severity = "Moderate Impact";
  else if (sum >= 37) severity = "Severe Impact (probable PTSD)";

  if (out) {
    const severityClass = severity.replace(/\s+/g, "-");
    out.innerHTML = `<p>Score: ${sum}<br> <span class="severity ${severityClass}">Severity: ${severity}</span></p>`;
  }
}

      else {
        // Default: just show score
        if (out) out.textContent = `Score: ${sum} (${severity})`;
      }
    });
  });

  // Pregnancy Due Date Calculator

  const form = document.getElementById("mht-due-date-form");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const lmpInput = document.getElementById("mht-lmp-date");
    const cycleInput = document.getElementById("mht-cycle-length");
    const resultEl = document.getElementById("mht-due-date-result");

    const lmp = new Date(lmpInput.value);
    const cycle = parseInt(cycleInput.value, 10) || 28;

    if (isNaN(lmp)) {
      resultEl.innerHTML = `<p>Please enter a valid date.</p>`;
      return;
    }

    // EDD = LMP + 280 days + (cycle length - 28)
    let edd = new Date(lmp);
    edd.setDate(edd.getDate() + 280 + (cycle - 28));

    // Gestational age
    const today = new Date();
    const diffDays = Math.floor((today - lmp) / (1000 * 60 * 60 * 24));
    const weeks = Math.floor(diffDays / 7);
    const days = diffDays % 7;

    // Format EDD
    const options = { day: "numeric", month: "long", year: "numeric" };
    const eddFormatted = edd.toLocaleDateString(undefined, options);

    const esc_Date = document.querySelector(".est-date");
    const gestational_Age = document.querySelector(".gestational-age");
    esc_Date.innerHTML = `<strong class="mht-bmi-title"> Estimated Due Date: ${eddFormatted}</strong>`;
    gestational_Age.innerHTML = `<strong class="mht-bmi-title"> Gestational Age: ${weeks} weeks, ${days} days</strong>`;
    // resultEl.innerHTML = `
    //   <div class="mht-result-box">
    //     <p class="est-date"><strong>Estimated Due Date:</strong> ${eddFormatted}</p>
    //     <p><strong>Gestational Age:</strong> ${weeks} weeks, ${days} days</p>
    //   </div>
    // `;
  });

  // Pregnancy Due date UltraSound
  const scanDateInput = document.getElementById("mht-scan-date");
  const scanWeeksInput = document.getElementById("mht-scan-weeks");
  const scanDaysInput = document.getElementById("mht-scan-days");
  const eddOutput = document.getElementById("mht-edd");
  const gestationOutput = document.getElementById("mht-gestation");
  const calcBtn = document.getElementById("mht-pregnancy-calc");

  calcBtn.addEventListener("click", () => {
    const scanDate = new Date(scanDateInput.value);
    const scanWeeks = parseInt(scanWeeksInput.value) || 0;
    const scanDays = parseInt(scanDaysInput.value) || 0;

    // Validation: days cannot be > 6
    if (scanDays > 6) {
      alert("Days cannot be more than 6.");
      return;
    }

    if (!scanDateInput.value || scanWeeks < 0 || scanDays < 0) {
      alert("Please enter valid inputs.");
      return;
    }

    // Estimated delivery date (EDD) = scan date + (40 weeks - scan gestation)
    let edd = new Date(scanDate);
    edd.setDate(edd.getDate() + (280 - (scanWeeks * 7 + scanDays)));

    // Gestation today = scan gestation + (today - scan date)
    const today = new Date();
    let diffDays = Math.floor((today - scanDate) / (1000 * 60 * 60 * 24));
    let totalDays = scanWeeks * 7 + scanDays + diffDays;
    let gestWeeks = Math.floor(totalDays / 7);
    let gestDays = totalDays % 7;

    // Output
    eddOutput.textContent = edd.toDateString();
    gestationOutput.textContent = `${gestWeeks} weeks ${gestDays} days`;
  });
});
