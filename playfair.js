document.addEventListener("DOMContentLoaded", function() {
    let plaintextArea = document.getElementById("plaintext");
    let ciphertextArea = document.getElementById("ciphertext");
    let keyInput = document.getElementById("playfair-key");
    let matrixDisplay = document.getElementById("matrix-display");
    let encryptButton = document.getElementById("playfair-encrypt");
    let decryptButton = document.getElementById("playfair-decrypt");

    if (!plaintextArea || !ciphertextArea || !keyInput) return;

    function generateMatrix(key) {
        let cleanKey = key.toUpperCase().replace(/[^A-Z]/g, "").replace(/J/g, "I");
        let alphabet = "ABCDEFGHIKLMNOPQRSTUVWXYZ";
        let combined = cleanKey + alphabet;
        let letters = [];
        let matrix = [];

        for (let i = 0; i < combined.length; i++) {
            if (letters.indexOf(combined[i]) === -1) {
                letters.push(combined[i]);
            }
        }

        for (let row = 0; row < 5; row++) {
            let cells = [];
            for (let col = 0; col < 5; col++) {
                cells.push(letters[row * 5 + col]);
            }
            matrix.push(cells);
        }
        return matrix;
    }

    function renderMatrix(matrix) {
        if (!matrixDisplay) return;
        matrixDisplay.innerHTML = "";

        for (let row = 0; row < 5; row++) {
            for (let col = 0; col < 5; col++) {
                let cell = document.createElement("div");
                cell.className = "matrix-cell";
                cell.textContent = matrix[row][col];
                matrixDisplay.appendChild(cell);
            }
        }
    }

    // Make pairs of letters. Use X as filler, or Q after X.
    function prepareText(text) {
        let clean = text.toUpperCase().replace(/[^A-Z]/g, "").replace(/J/g, "I");
        let prepared = "";

        for (let i = 0; i < clean.length;) {
            let first = clean[i];
            let second = clean[i + 1];

            if (!second || first === second) {
                if (first === "X") {
                    prepared += first + "Q";
                } else {
                    prepared += first + "X";
                }
                i++;
            } else {
                prepared += first + second;
                i += 2;
            }
        }
        return prepared;
    }

    function findPosition(matrix, letter) {
        for (let row = 0; row < 5; row++) {
            for (let col = 0; col < 5; col++) {
                if (matrix[row][col] === letter) return [row, col];
            }
        }
        return [-1, -1];
    }

    function playfair(text, matrix, decrypt) {
        let result = "";
        for (let i = 0; i < text.length; i += 2) {
            let first = findPosition(matrix, text[i]);
            let second = findPosition(matrix, text[i + 1]);
            let r1 = first[0];
            let c1 = first[1];
            let r2 = second[0];
            let c2 = second[1];

            if (r1 === r2) {
                if (decrypt) {
                    result += matrix[r1][(c1 + 4) % 5] + matrix[r2][(c2 + 4) % 5];
                } else {
                    result += matrix[r1][(c1 + 1) % 5] + matrix[r2][(c2 + 1) % 5];
                }
            } else if (c1 === c2) {
                if (decrypt) {
                    result += matrix[(r1 + 4) % 5][c1] + matrix[(r2 + 4) % 5][c2];
                } else {
                    result += matrix[(r1 + 1) % 5][c1] + matrix[(r2 + 1) % 5][c2];
                }
            } else {
                result += matrix[r1][c2] + matrix[r2][c1];
            }
        }
        return result;
    }

    // The matrix stays live, but text is processed only when a button is clicked.
    keyInput.oninput = function() {
        renderMatrix(generateMatrix(keyInput.value));
        ciphertextArea.value = "";
    };

    if (encryptButton) {
        encryptButton.onclick = function() {
            if (keyInput.value.trim() === "") {
                ciphertextArea.value = "";
                return;
            }
            let matrix = generateMatrix(keyInput.value);
            renderMatrix(matrix);
            let text = prepareText(plaintextArea.value);
            ciphertextArea.value = playfair(text, matrix, false);
        };
    }

    if (decryptButton) {
        decryptButton.onclick = function() {
            if (keyInput.value.trim() === "") {
                ciphertextArea.value = "";
                return;
            }
            let text = plaintextArea.value.toUpperCase().replace(/[^A-Z]/g, "").replace(/J/g, "I");
            if (text.length % 2 !== 0) {
                ciphertextArea.value = "";
                ciphertextArea.placeholder = "Ciphertext must have an even number of letters.";
                return;
            }
            let matrix = generateMatrix(keyInput.value);
            renderMatrix(matrix);
            ciphertextArea.placeholder = "";
            // Filler X or Q letters remain because they can be part of the real text.
            ciphertextArea.value = playfair(text, matrix, true);
        };
    }

    renderMatrix(generateMatrix(keyInput.value));
});
