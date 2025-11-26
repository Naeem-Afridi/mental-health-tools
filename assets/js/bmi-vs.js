document.addEventListener("DOMContentLoaded", function () {

    const heightEl = document.getElementById("mht-height");
    const heightUnitEl = document.getElementById("mht-height-unit");
    const weightEl = document.getElementById("mht-weight");
    const weightUnitEl = document.getElementById("mht-weight-unit");
    const ageEl = document.getElementById("mht-age");

    const errHeight = document.getElementById("mht-height-error");
    const errWeight = document.getElementById("mht-weight-error");
    const errAge = document.getElementById("mht-age-error");

    const resultsBox = document.getElementById("mht-bmi-result-box");
    const bmiValueEl = document.getElementById("mht-bmi-value");
    const bmiCatEl = document.getElementById("mht-bmi-category");
    const bmiMsgEl = document.getElementById("mht-bmi-message");
    const calcBtn = document.getElementById("mht-calc-btn");

    function clearErrors() {
        errHeight.textContent = "";
        errWeight.textContent = "";
        errAge.textContent = "";
    }

    function validate() {
        let error = false;

        if (!heightEl.value.trim()) {
            errHeight.textContent = "Height is required.";
            error = true;
        }
        if (!weightEl.value.trim()) {
            errWeight.textContent = "Weight is required.";
            error = true;
        }
        if (!ageEl.value.trim()) {
            errAge.textContent = "Age is required.";
            error = true;
        }

        return !error;
    }

    /** Convert ft.in format to meters */
    function feetToMeters(value) {
        if (value.includes(".")) {
            let [ft, inch] = value.split(".");
            ft = Number(ft);
            inch = Number(inch);

            return (ft * 0.3048) + (inch * 0.0254);
        }
        return Number(value) * 0.3048;
    }

    function toMeters(val, unit) {
        if (unit === "m") return Number(val);
        if (unit === "cm") return val / 100;
        if (unit === "ft") return feetToMeters(val);
        return 0;
    }

    function lbsToKg(lb) {
        return lb * 0.453592;
    }

    /** Sync Units */
    heightUnitEl.addEventListener("change", function () {
        if (heightUnitEl.value === "ft") {
            weightUnitEl.value = "lb";
        } else {
            weightUnitEl.value = "kg";
        }
    });

    function calculateBMI() {
        clearErrors();
        if (!validate()) return false;

        const hVal = heightEl.value.trim();
        const hUnit = heightUnitEl.value;
        const wVal = Number(weightEl.value.trim());
        const wUnit = weightUnitEl.value;

        const height_m = toMeters(hVal, hUnit);
        const weight_kg = wUnit === "lb" ? lbsToKg(wVal) : wVal;

        if (!height_m || height_m <= 0) {
            errHeight.textContent = "Invalid height value.";
            return false;
        }

        const bmi = weight_kg / (height_m * height_m);
        const bmiRounded = Math.round(bmi * 10) / 10;

        let category = "";
        if (bmi < 18.5) category = "Underweight";
        else if (bmi < 24.9) category = "Normal weight";
        else if (bmi < 29.9) category = "Overweight";
        else category = "Obese";

        bmiValueEl.textContent = bmiRounded.toFixed(1);
        bmiCatEl.textContent = category;
        bmiMsgEl.textContent = "Result calculated. Consultation recommended for accurate medical interpretation.";

        resultsBox.style.display = "block";
        return true;
    }

    function scrollToEl(el) {
        el.scrollIntoView({ behavior: "smooth", block: "start" });
    }

    calcBtn.addEventListener("click", function (e) {
        e.preventDefault();

        const ok = calculateBMI();

        if (ok) scrollToEl(resultsBox);
    });

});
