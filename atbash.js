// Atbash Cipher simulator. Answers are checked by progress.php.
document.addEventListener('DOMContentLoaded', function() {
    let plaintextArea = document.getElementById('plaintext');
    let ciphertextArea = document.getElementById('ciphertext');

    if (!plaintextArea || !ciphertextArea) return;

    function atbashChar(character) {
        let code = character.charCodeAt(0);

        // Uppercase letters: A becomes Z, B becomes Y, etc.
        if (code >= 65 && code <= 90) {
            return String.fromCharCode(90 - (code - 65));
        }

        // Lowercase letters: a becomes z, b becomes y, etc.
        if (code >= 97 && code <= 122) {
            return String.fromCharCode(122 - (code - 97));
        }

        // Keep spaces, numbers, and symbols unchanged.
        return character;
    }

    function processCipher() {
        let text = plaintextArea.value;
        let result = '';

        for (let i = 0; i < text.length; i++) {
            result = result + atbashChar(text[i]);
        }

        ciphertextArea.value = result;
    }

    plaintextArea.addEventListener('input', processCipher);
    processCipher();
});
