function encryptDES() {
    let keyText = document.getElementById("des-key").value;
    let message = document.getElementById("des-plain").value;
    let output = document.getElementById("des-cipher");
    let errorBox = document.getElementById("des-error");
    let infoBox = document.getElementById("des-info");

    output.value = "";
    errorBox.textContent = "";
    infoBox.textContent = "";

    let key = CryptoJS.enc.Utf8.parse(keyText);
    let keyLength = key.sigBytes;
    if (keyLength !== 8) {
        errorBox.textContent = "DES needs a key of exactly 8 bytes.";
        return;
    }
    if (message === "") return;

    // Encrypt with the same ECB and PKCS7 settings as before.
    let encrypted = CryptoJS.DES.encrypt(message, key, {
        mode: CryptoJS.mode.ECB,
        padding: CryptoJS.pad.Pkcs7
    });

    output.value = encrypted.ciphertext.toString(CryptoJS.enc.Hex);

    let messageLength = CryptoJS.enc.Utf8.parse(message).sigBytes;
    let padding = 8 - (messageLength % 8);
    let blocks = encrypted.ciphertext.sigBytes / 8;
    infoBox.textContent = "DES - " + blocks + " block(s) - " + padding + " padding byte(s) added";
}

function decryptDES() {
    let keyText = document.getElementById("des-key").value;
    let message = document.getElementById("des-plain").value.trim();
    let output = document.getElementById("des-cipher");
    let errorBox = document.getElementById("des-error");
    let infoBox = document.getElementById("des-info");

    output.value = "";
    errorBox.textContent = "";
    infoBox.textContent = "";

    let key = CryptoJS.enc.Utf8.parse(keyText);
    if (key.sigBytes !== 8) {
        errorBox.textContent = "DES needs a key of exactly 8 bytes.";
        return;
    }
    if (message === "") return;

    // One DES block has 8 bytes = 16 hex characters.
    if (!/^[0-9a-fA-F]+$/.test(message) || message.length % 16 !== 0) {
        errorBox.textContent = "Enter valid DES ciphertext in hex (16 characters per block).";
        return;
    }

    try {
        let encrypted = {
            ciphertext: CryptoJS.enc.Hex.parse(message)
        };
        let decrypted = CryptoJS.DES.decrypt(encrypted, key, {
            mode: CryptoJS.mode.ECB,
            padding: CryptoJS.pad.Pkcs7
        });
        let originalText = decrypted.toString(CryptoJS.enc.Utf8);

        if (originalText === "") {
            errorBox.textContent = "Could not decrypt. Check the key and ciphertext.";
            return;
        }
        output.value = originalText;
        infoBox.textContent = "DES - Decryption completed";
    } catch (error) {
        errorBox.textContent = "Could not decrypt. Check the key and ciphertext.";
    }
}

// Work only when the student clicks a button.
document.getElementById("des-encrypt").onclick = encryptDES;
document.getElementById("des-decrypt").onclick = decryptDES;
