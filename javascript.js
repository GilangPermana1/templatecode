const textDisplay = document.getElementById("textDisplay");
const textInput = document.getElementById("textInput");
const input = document.getElementById("submitText");

const containDisplay = document.getElementById("containDisplay");
const tambah = document.getElementById("containTambah");
const kurang = document.getElementById("containKurang");
const reset = document.getElementById("containReset");
let nilai = 0;

input.addEventListener("click", () => {
    const text = textInput.value;

    if ( text === "" ) {
        alert ("Wajib diisi");
    } else { 
        textDisplay.textContent = text;
    }
});

tambah.addEventListener("click", function() {
    nilai++;
    containDisplay.textContent = nilai;
});

kurang.addEventListener("click", function() {
    nilai--;
    if (nilai < 0) nilai = 0;
    containDisplay.textContent = nilai;
});

reset.addEventListener("click", function() {
    nilai = 0;
    containDisplay.textContent = nilai;
    textDisplay.textContent = "Inputkan yang dibawah";
    textInput.value = "";
});

