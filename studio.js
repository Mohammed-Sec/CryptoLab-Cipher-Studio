const terminalLines = [
    "root@kali:~# ./start_lab.sh",
    "[*] Initializing CYB325 Cryptography Engine...",
    "[*] Loading AES-256 modules...",
    "[*] Target acquired: 192.168.1.105",
    "root@kali:~# nmap -sS -p 22,80,443 192.168.1.105",
    "Starting Nmap 7.93...",
    "PORT    STATE SERVICE",
    "22/tcp  open  ssh",
    "80/tcp  open  http",
    "[+] Traffic intercepted. Extracting payload...",
    "root@kali:~# python3 decrypt.py --mode auto",
    "Running frequency analysis...",
    "Shift detected: +3 (Caesar)",
    "[SUCCESS] Payload decrypted: {CYB325_ACCESS_GRANTED}",
    "root@kali:~# "
];

let termLineIndex = 0;
let termCharIndex = 0;

function typeTerminal() {
    const termText = document.getElementById("terminal-text");
    
    if (termLineIndex < terminalLines.length) {
        if (termCharIndex < terminalLines[termLineIndex].length) {
            termText.innerHTML += terminalLines[termLineIndex].charAt(termCharIndex);
            termCharIndex++;
            setTimeout(typeTerminal, 15); // Typing speed
        } else {
            termText.innerHTML += "<br>";
            termCharIndex = 0;
            termLineIndex++;
            setTimeout(typeTerminal, 250); // Pause between lines
        }
    }
}

// Start terminal typing immediately when page loads
window.onload = () => {
    setTimeout(typeTerminal, 400); 
};