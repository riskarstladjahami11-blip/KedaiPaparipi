document.addEventListener("DOMContentLoaded", function () {
    const waInput = document.getElementById("paparipi_wa_input");

    waInput.addEventListener("input", function () {
        let inputVal = waInput.value;

        // Hilangkan spasi & plus di depan
        inputVal = inputVal.replace(/\s/g, "").replace(/^/, "");

        // Deteksi awalan & replace jadi kode negara
        if (inputVal.startsWith("08")) {
            inputVal = "+62" + inputVal.substring(1);  // Indonesia
        } else if (inputVal.startsWith("011")) {
            inputVal = "+60" + inputVal.substring(3); // Malaysia
        } else if (inputVal.startsWith("09")) {
            inputVal = "+63" + inputVal.substring(1); // Filipina
        } else if (inputVal.startsWith("07")) {
            inputVal = "+44" + inputVal.substring(1); // Inggris
        } else if (inputVal.startsWith("04")) {
            inputVal = "+61" + inputVal.substring(1); // Australia
        } else if (inputVal.startsWith("05")) {
            inputVal = "+966" + inputVal.substring(1); // Arab Saudi
        } else if (inputVal.startsWith("010")) {
            inputVal = "+82" + inputVal.substring(3); // Korea Selatan
        } else if (inputVal.startsWith("070") || inputVal.startsWith("080") || inputVal.startsWith("090")) {
            inputVal = "+81" + inputVal.substring(3); // Jepang
        } else if (inputVal.startsWith("06")) {
            inputVal = "+66" + inputVal.substring(1); // Thailand
        } else if (inputVal.startsWith("03")) {
            inputVal = "+92" + inputVal.substring(1); // Pakistan
        } else if (
            inputVal.startsWith("13") ||
            inputVal.startsWith("15") ||
            inputVal.startsWith("18") ||
            inputVal.startsWith("19")
        ) {
            inputVal = "+86" + inputVal.substring(2); // China
        } else if (inputVal.startsWith("7")) {
            inputVal = "+7" + inputVal.substring(1); // Rusia
        } else if (/^[2-9]/.test(inputVal)) {
            inputVal = "+1" + inputVal; // USA / Kanada (kalau mulai dari 2-9)
        }

        waInput.value = inputVal;
    });
});
