// Caesar Cipher simulator. Challenge answers are checked securely by progress.php.
document.addEventListener("DOMContentLoaded", () => {
    const plaintextArea = document.getElementById('plaintext');
    const ciphertextArea = document.getElementById('ciphertext');
    const shiftSlider = document.getElementById('shift');
    const shiftValueDisplay = document.getElementById('shift-value');
    const cipherAlphabetDisplay = document.getElementById('cipher-alphabet');

    if (!plaintextArea || !ciphertextArea || !shiftSlider) return;

    const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("");

    function shiftChar(char, shift) {
        if (!/[a-z]/i.test(char)) return char;
        const base = char >= 'a' && char <= 'z' ? 97 : 65;
        return String.fromCharCode(((char.charCodeAt(0) - base + shift) % 26) + base);
    }

    function processCipher() {
        const shift = Number.parseInt(shiftSlider.value, 10);
        if (shiftValueDisplay) shiftValueDisplay.textContent = shift;
        if (cipherAlphabetDisplay) {
            cipherAlphabetDisplay.textContent = letters.map(letter => shiftChar(letter, shift)).join(" ");
        }
        ciphertextArea.value = Array.from(plaintextArea.value)
            .map(character => shiftChar(character, shift))
            .join("");
    }

    shiftSlider.addEventListener('input', processCipher);
    plaintextArea.addEventListener('input', processCipher);
    processCipher();
});
