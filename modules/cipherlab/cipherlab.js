
// ==========================================
// 1. NAVIGATION TABS
// ==========================================

const tabButtons = document.querySelectorAll(".tab-button");
const panels = document.querySelectorAll(".tool-panel");

tabButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        const selectedTab = button.getAttribute("data-tab");

        tabButtons.forEach(function (tab) {
            tab.classList.remove("active");
        });

        panels.forEach(function (panel) {
            panel.hidden = true;
        });

        button.classList.add("active");
        document.getElementById(selectedTab).hidden = false;
    });
});


// ==========================================
// 2. CAESAR CIPHER ELEMENTS
// ==========================================

const caesarMessage = document.getElementById("caesarMessage");
const caesarResult = document.getElementById("caesarResult");
const shift = document.getElementById("shift");

const shiftDisplay = document.getElementById("shiftDisplay");
const wheelShift = document.getElementById("wheelShift");

const encryptBtn = document.getElementById("encryptBtn");
const decryptBtn = document.getElementById("decryptBtn");
const copyCaesar = document.getElementById("copyCaesar");
const clearCaesar = document.getElementById("clearCaesar");

const outerRing = document.getElementById("outerRing");
const innerRing = document.getElementById("innerRing");

const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";


// ==========================================
// 3. CREATE THE CAESAR WHEEL
// ==========================================

function createWheel() {
    outerRing.innerHTML = "";
    innerRing.innerHTML = "";

    for (let i = 0; i < 26; i++) {
        const angle = (i * 360) / 26;

        // Create the outer alphabet letters
        const outerLetter = document.createElement("span");

        outerLetter.className = "wheel-letter";
        outerLetter.textContent = alphabet[i];

        outerLetter.style.left = "50%";
        outerLetter.style.top = "50%";

        outerLetter.style.transform =
            "translate(-50%, -50%) rotate(" + angle +
            "deg) translateY(-165px) rotate(-" + angle + "deg)";

        outerRing.appendChild(outerLetter);


        // Create the inner alphabet letters
        const innerLetter = document.createElement("span");

        innerLetter.className = "wheel-letter";
        innerLetter.textContent = alphabet[i];

        innerLetter.style.left = "50%";
        innerLetter.style.top = "50%";

        innerLetter.style.transform =
            "translate(-50%, -50%) rotate(" + angle +
            "deg) translateY(-110px) rotate(-" + angle + "deg)";

        innerRing.appendChild(innerLetter);
    }
}


// ==========================================
// 4. UPDATE THE CAESAR WHEEL
// ==========================================

function updateWheel() {
    const shiftValue = Number(shift.value);

    shiftDisplay.textContent = shiftValue;
    wheelShift.textContent = shiftValue;

    // Each letter occupies 360 / 26 degrees
    const rotation = shiftValue * (360 / 26);

    innerRing.style.transform = "rotate(" + rotation + "deg)";
}


// Create the wheel when the page loads
createWheel();
updateWheel();


// Update the wheel when the slider changes
shift.addEventListener("input", function () {
    updateWheel();
});


// ==========================================
// 5. MAKE THE WHEEL DRAGGABLE
// ==========================================

let dragging = false;
let startingAngle = 0;
let startingShift = 0;

const degreesPerLetter = 360 / 26;


// Get the angle between the pointer and wheel centre
function getPointerAngle(event) {
    const rectangle = innerRing.getBoundingClientRect();

    const centreX = rectangle.left + rectangle.width / 2;
    const centreY = rectangle.top + rectangle.height / 2;

    const differenceX = event.clientX - centreX;
    const differenceY = event.clientY - centreY;

    return Math.atan2(differenceY, differenceX) * (180 / Math.PI);
}


// Start dragging
innerRing.addEventListener("pointerdown", function (event) {
    dragging = true;

    startingAngle = getPointerAngle(event);
    startingShift = Number(shift.value);

    innerRing.setPointerCapture(event.pointerId);
    innerRing.style.cursor = "grabbing";

    event.preventDefault();
});


// Move the wheel
innerRing.addEventListener("pointermove", function (event) {
    if (!dragging) {
        return;
    }

    const currentAngle = getPointerAngle(event);

    let angleDifference = currentAngle - startingAngle;

    // Keep the angle difference between -180 and 180
    if (angleDifference > 180) {
        angleDifference -= 360;
    }

    if (angleDifference < -180) {
        angleDifference += 360;
    }

    // Convert the dragged angle into a shift number
    const startingRotation = startingShift * degreesPerLetter;

    const newRotation = startingRotation + angleDifference;

    let newShift = Math.round(newRotation / degreesPerLetter);

    // Keep the shift between 0 and 25
    newShift = ((newShift % 26) + 26) % 26;

    shift.value = newShift;

    updateWheel();
});


// Stop dragging
function stopDragging() {
    dragging = false;
    innerRing.style.cursor = "grab";
}

innerRing.addEventListener("pointerup", stopDragging);
innerRing.addEventListener("pointercancel", stopDragging);
innerRing.addEventListener("lostpointercapture", stopDragging);


// ==========================================
// 6. CAESAR ENCRYPTION AND DECRYPTION
// ==========================================

function caesarCipher(text, shiftValue) {
    let output = "";

    for (let i = 0; i < text.length; i++) {
        const character = text[i];
        let newCharacter = character;

        // Handle uppercase letters
        if (character >= "A" && character <= "Z") {
            const code = character.charCodeAt(0);

            const newCode =
                ((code - 65 + shiftValue + 26) % 26) + 65;

            newCharacter = String.fromCharCode(newCode);
        }

        // Handle lowercase letters
        else if (character >= "a" && character <= "z") {
            const code = character.charCodeAt(0);

            const newCode =
                ((code - 97 + shiftValue + 26) % 26) + 97;

            newCharacter = String.fromCharCode(newCode);
        }

        // Preserve spaces, numbers and punctuation
        output += newCharacter;
    }

    return output;
}


// ==========================================
// 7. CAESAR ENCRYPT BUTTON
// ==========================================

encryptBtn.addEventListener("click", function () {
    const text = caesarMessage.value;
    const shiftValue = Number(shift.value);

    if (text.trim() === "") {
        alert("Please enter a message.");
        return;
    }

    caesarResult.value = caesarCipher(text, shiftValue);

    updateWheel();
});


// ==========================================
// 8. CAESAR DECRYPT BUTTON
// ==========================================

decryptBtn.addEventListener("click", function () {
    const text = caesarMessage.value;
    const shiftValue = Number(shift.value);

    if (text.trim() === "") {
        alert("Please enter a message.");
        return;
    }

    caesarResult.value = caesarCipher(text, -shiftValue);

    updateWheel();
});


// ==========================================
// 9. COPY AND CLEAR CAESAR
// ==========================================

copyCaesar.addEventListener("click", async function () {
    if (caesarResult.value === "") {
        alert("There is no result to copy.");
        return;
    }

    try {
        await navigator.clipboard.writeText(caesarResult.value);
        alert("Result copied!");
    } catch (error) {
        alert("Copy was not available. Please copy the result manually.");
    }
});


clearCaesar.addEventListener("click", function () {
    caesarMessage.value = "";
    caesarResult.value = "";

    updateWheel();
});


// ==========================================
// 10. SUBSTITUTION CIPHER ELEMENTS
// ==========================================

const subMessage = document.getElementById("subMessage");
const subKey = document.getElementById("subKey");
const subResult = document.getElementById("subResult");

const subEncryptBtn = document.getElementById("subEncryptBtn");
const subDecryptBtn = document.getElementById("subDecryptBtn");
const clearSub = document.getElementById("clearSub");


// ==========================================
// 11. VALIDATE SUBSTITUTION KEY
// ==========================================

function validateSubstitutionKey(key) {
    key = key.toUpperCase();

    if (key.length !== 26) {
        return false;
    }

    for (let i = 0; i < 26; i++) {
        if (key[i] < "A" || key[i] > "Z") {
            return false;
        }

        if (key.indexOf(key[i]) !== i) {
            return false;
        }
    }

    return true;
}


// ==========================================
// 12. SUBSTITUTION ENCRYPTION AND DECRYPTION
// ==========================================

function substitutionCipher(text, key, decrypt = false) {
    const originalAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

    let output = "";

    key = key.toUpperCase();

    for (let i = 0; i < text.length; i++) {
        const character = text[i];
        const upperCharacter = character.toUpperCase();

        let position = originalAlphabet.indexOf(upperCharacter);
        let newCharacter = character;

        if (position !== -1) {
            if (decrypt) {
                position = key.indexOf(upperCharacter);
                newCharacter = originalAlphabet[position];
            } else {
                newCharacter = key[position];
            }

            // Preserve lowercase letters
            if (character === character.toLowerCase()) {
                newCharacter = newCharacter.toLowerCase();
            }
        }

        output += newCharacter;
    }

    return output;
}


// ==========================================
// 13. SUBSTITUTION ENCRYPT BUTTON
// ==========================================

subEncryptBtn.addEventListener("click", function () {
    const text = subMessage.value;
    const key = subKey.value.trim();

    if (text.trim() === "") {
        alert("Please enter a message.");
        return;
    }

    if (!validateSubstitutionKey(key)) {
        alert("Your key must contain all 26 letters A-Z exactly once.");
        return;
    }

    subResult.value = substitutionCipher(text, key);
});


// ==========================================
// 14. SUBSTITUTION DECRYPT BUTTON
// ==========================================

subDecryptBtn.addEventListener("click", function () {
    const text = subMessage.value;
    const key = subKey.value.trim();

    if (text.trim() === "") {
        alert("Please enter a message.");
        return;
    }

    if (!validateSubstitutionKey(key)) {
        alert("Your key must contain all 26 letters A-Z exactly once.");
        return;
    }

    subResult.value = substitutionCipher(text, key, true);
});


// ==========================================
// 15. CLEAR SUBSTITUTION
// ==========================================

clearSub.addEventListener("click", function () {
    subMessage.value = "";
    subKey.value = "";
    subResult.value = "";
});


// ==========================================
// 16. BINARY CONVERTER ELEMENTS
// ==========================================

const binaryInput = document.getElementById("binaryInput");
const binaryResult = document.getElementById("binaryResult");

const textToBinaryBtn = document.getElementById("textToBinaryBtn");
const binaryToTextBtn = document.getElementById("binaryToTextBtn");
const clearBinary = document.getElementById("clearBinary");


// ==========================================
// 17. TEXT TO BINARY CONVERSION
// ==========================================

textToBinaryBtn.addEventListener("click", function () {
    const text = binaryInput.value;

    if (text === "") {
        alert("Please enter some text.");
        return;
    }

    const binary = [];

    for (let i = 0; i < text.length; i++) {
        const code = text.charCodeAt(i);

        // Only support standard ASCII characters
        if (code > 127) {
            alert("Please use ASCII characters only.");
            return;
        }

        const converted = code.toString(2).padStart(8, "0");

        binary.push(converted);
    }

    binaryResult.value = binary.join(" ");
});


// ==========================================
// 18. BINARY TO TEXT CONVERSION
// ==========================================

binaryToTextBtn.addEventListener("click", function () {
    const binary = binaryInput.value.trim();

    if (binary === "") {
        alert("Please enter binary values.");
        return;
    }

    const groups = binary.split(/\s+/);

    let output = "";

    for (let i = 0; i < groups.length; i++) {
        const group = groups[i];

        // Each character must have exactly 8 binary digits
        if (!/^[01]{8}$/.test(group)) {
            alert("Invalid binary input. Use groups of exactly 8 zeros and ones.");
            return;
        }

        const character = String.fromCharCode(parseInt(group, 2));

        output += character;
    }

    binaryResult.value = output;
});


// ==========================================
// 19. CLEAR BINARY CONVERTER
// ==========================================

clearBinary.addEventListener("click", function () {
    binaryInput.value = "";
    binaryResult.value = "";
});


// ==========================================
// 20. SAVE AND LOAD EXPERIMENTS
// ==========================================

const experimentTitle = document.getElementById("experimentTitle");
const saveExperimentBtn = document.getElementById("saveExperimentBtn");
const loadExperimentsBtn = document.getElementById("loadExperimentsBtn");
const experimentStatus = document.getElementById("experimentStatus");
const savedExperiments = document.getElementById("savedExperiments");

const API_URL = "cipherlab_api.php";


// ==========================================
// 21. GET CURRENT EXPERIMENT DATA
// ==========================================

function getCurrentExperiment() {

    const activeTab = document.querySelector(".tab-button.active")
        .getAttribute("data-tab");

    let experimentData = {};

    if (activeTab === "caesar") {

        experimentData = {
            cipher: "caesar",
            input: caesarMessage.value,
            result: caesarResult.value,
            shift: Number(shift.value)
        };

    } else if (activeTab === "substitution") {

        experimentData = {
            cipher: "substitution",
            input: subMessage.value,
            result: subResult.value,
            key: subKey.value
        };

    } else if (activeTab === "binary") {

        experimentData = {
            cipher: "binary",
            input: binaryInput.value,
            result: binaryResult.value
        };

    }

    return experimentData;
}


// ==========================================
// 22. SAVE EXPERIMENT
// ==========================================

saveExperimentBtn.addEventListener("click", async function () {

    const title = experimentTitle.value.trim();
    const experimentData = getCurrentExperiment();

    if (title === "") {
        experimentStatus.textContent = "Please enter an experiment title.";
        return;
    }

    if (experimentData.input.trim() === "" ||
        experimentData.result.trim() === "") {

        experimentStatus.textContent =
            "Please enter a message and generate a result first.";

        return;
    }

    try {

        experimentStatus.textContent = "Saving experiment...";

        const response = await fetch(API_URL, {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                title: title,
                experiment_data: experimentData
            })

        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Could not save experiment.");
        }

        experimentStatus.textContent = data.message;

        experimentTitle.value = "";

    } catch (error) {

        experimentStatus.textContent = error.message;

    }

});


// ==========================================
// 23. LOAD SAVED EXPERIMENTS
// ==========================================

loadExperimentsBtn.addEventListener("click", async function () {

    savedExperiments.textContent = "";
    experimentStatus.textContent = "Loading experiments...";

    try {

        const response = await fetch(API_URL);

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Could not load experiments.");
        }

        const experiments = data.data;

        if (!Array.isArray(experiments) || experiments.length === 0) {

            experimentStatus.textContent = "You have no saved experiments yet.";
            return;

        }

        experimentStatus.textContent =
            experiments.length + " saved experiment(s) found.";

        experiments.forEach(function (experiment) {

            const experimentCard = document.createElement("div");
            const title = document.createElement("h3");
            const details = document.createElement("p");
            const loadButton = document.createElement("button");

            experimentCard.className = "form-card";

            title.textContent = experiment.title;

            details.textContent =
                "Type: " + experiment.experiment_data.cipher;

            loadButton.type = "button";
            loadButton.className = "secondary-button";
            loadButton.textContent = "Open Experiment";

            loadButton.addEventListener("click", function () {

                openExperiment(experiment);

            });

            experimentCard.appendChild(title);
            experimentCard.appendChild(details);
            experimentCard.appendChild(loadButton);

            savedExperiments.appendChild(experimentCard);

        });

    } catch (error) {

        experimentStatus.textContent = error.message;

    }

});


// ==========================================
// 24. OPEN A SAVED EXPERIMENT
// ==========================================

function openExperiment(experiment) {

    const data = experiment.experiment_data;

    if (data.cipher === "caesar") {

        switchTab("caesar");

        caesarMessage.value = data.input || "";
        caesarResult.value = data.result || "";

        shift.value = data.shift ?? 3;

        updateWheel();

    } else if (data.cipher === "substitution") {

        switchTab("substitution");

        subMessage.value = data.input || "";
        subResult.value = data.result || "";
        subKey.value = data.key || "";

    } else if (data.cipher === "binary") {

        switchTab("binary");

        binaryInput.value = data.input || "";
        binaryResult.value = data.result || "";

    }

    experimentStatus.textContent =
        "Opened: " + experiment.title;

}


// ==========================================
// 25. SWITCH TABS PROGRAMMATICALLY
// ==========================================

function switchTab(tabName) {

    tabButtons.forEach(function (button) {

        button.classList.remove("active");

        if (button.getAttribute("data-tab") === tabName) {
            button.classList.add("active");
        }

    });

    panels.forEach(function (panel) {

        panel.hidden = panel.id !== tabName;

    });

}
