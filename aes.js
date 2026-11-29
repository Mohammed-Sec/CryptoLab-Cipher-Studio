
function encryptAES() {
    let keyText = document.getElementById("aes-key").value;
    let message = document.getElementById("aes-plain").value;
    let output = document.getElementById("aes-cipher");
    let errorBox = document.getElementById("aes-error");
    let infoBox = document.getElementById("aes-info");

    output.value = "";
    errorBox.textContent = "";
    infoBox.textContent = "";

    let key = CryptoJS.enc.Utf8.parse(keyText);
    let keyLength = key.sigBytes;
    if (keyLength !== 16 && keyLength !== 24 && keyLength !== 32) {
        errorBox.textContent = "AES needs a key of exactly 16, 24 or 32 bytes.";
        return;
    }
    if (message === "") return;

    // Encrypt with the same ECB and PKCS7 settings as before.
    let encrypted = CryptoJS.AES.encrypt(message, key, {
        mode: CryptoJS.mode.ECB,
        padding: CryptoJS.pad.Pkcs7
    });

    output.value = encrypted.ciphertext.toString(CryptoJS.enc.Hex);

    let messageLength = CryptoJS.enc.Utf8.parse(message).sigBytes;
    let padding = 16 - (messageLength % 16);
    let blocks = encrypted.ciphertext.sigBytes / 16;
    infoBox.textContent = "AES-" + (keyLength * 8) + " - " + blocks + " block(s) - " + padding + " padding byte(s) added";
}

function decryptAES() {
    let keyText = document.getElementById("aes-key").value;
    let message = document.getElementById("aes-plain").value.trim();
    let output = document.getElementById("aes-cipher");
    let errorBox = document.getElementById("aes-error");
    let infoBox = document.getElementById("aes-info");

    output.value = "";
    errorBox.textContent = "";
    infoBox.textContent = "";

    let key = CryptoJS.enc.Utf8.parse(keyText);
    let keyLength = key.sigBytes;
    if (keyLength !== 16 && keyLength !== 24 && keyLength !== 32) {
        errorBox.textContent = "AES needs a key of exactly 16, 24 or 32 bytes.";
        return;
    }
    if (message === "") return;

    // One AES block has 16 bytes = 32 hex characters.
    if (!/^[0-9a-fA-F]+$/.test(message) || message.length % 32 !== 0) {
        errorBox.textContent = "Enter valid AES ciphertext in hex (32 characters per block).";
        return;
    }

    try {
        let encrypted = {
            ciphertext: CryptoJS.enc.Hex.parse(message)
        };
        let decrypted = CryptoJS.AES.decrypt(encrypted, key, {
            mode: CryptoJS.mode.ECB,
            padding: CryptoJS.pad.Pkcs7
        });
        let originalText = decrypted.toString(CryptoJS.enc.Utf8);

        if (originalText === "") {
            errorBox.textContent = "Could not decrypt. Check the key and ciphertext.";
            return;
        }
        output.value = originalText;
        infoBox.textContent = "AES-" + (keyLength * 8) + " - Decryption completed";
    } catch (error) {
        errorBox.textContent = "Could not decrypt. Check the key and ciphertext.";
    }
}

// Work only when the student clicks a button.
document.getElementById("aes-encrypt").onclick = encryptAES;
document.getElementById("aes-decrypt").onclick = decryptAES;
