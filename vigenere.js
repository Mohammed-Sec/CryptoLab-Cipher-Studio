// Vigenere simulator. Lab answers are checked in progress.php.
document.addEventListener("DOMContentLoaded", function() {
    let plaintextArea = document.getElementById("plaintext");
    let ciphertextArea = document.getElementById("ciphertext");
    let keyInput = document.getElementById("vigenere-key");
    let encryptButton = document.getElementById("vigenere-encrypt");
    let decryptButton = document.getElementById("vigenere-decrypt");

    if (!plaintextArea || !ciphertextArea || !keyInput) return;

    // Encryption adds the key shift; decryption subtracts it.
    function vigenere(text, key, decrypt) {
        let cleanKey = key.toUpperCase().replace(/[^A-Z]/g, "");
        if (cleanKey === "") return text;

        let result = "";
        let keyIndex = 0;

        for (let i = 0; i < text.length; i++) {
            let character = text[i];
            let code = character.charCodeAt(0);

            if ((code >= 65 && code <= 90) || (code >= 97 && code <= 122)) {
                let base = 65;
                if (code >= 97 && code <= 122) base = 97;

                let shift = cleanKey.charCodeAt(keyIndex % cleanKey.length) - 65;
                if (decrypt) shift = 26 - shift;

                let newCode = ((code - base + shift) % 26) + base;
                result += String.fromCharCode(newCode);
                keyIndex++;
            } else {
                result += character;
            }
        }
        return result;
    }

    if (encryptButton) {
        encryptButton.onclick = function() {
            ciphertextArea.value = vigenere(plaintextArea.value, keyInput.value, false);
        };
    }

    if (decryptButton) {
        decryptButton.onclick = function() {
            ciphertextArea.value = vigenere(plaintextArea.value, keyInput.value, true);
        };
    }
});
