function testRecept() {
    var rubrik = document.getElementById("rubrik").value;
    var instruktioner = document.getElementById("instruktioner").value;
    var ingredienser = document.getElementById("ingredienser").value;
    var bild = document.getElementById("bild");

    if (!validateTextInput(rubrik)) {
        alert("Skriv en rubrik till receptet");
        return false;
    }
    if (!bild.files.length > 0) {
        alert("Vänligen välj en bild till ditt recept.");
        return false;
    }
    if (!validateTextInput(ingredienser)) {
        alert("Skriv ingredienserna som behövs till receptet");
        return false;
    }
    if (!validateTextInput(instruktioner)) {
        alert("Skriv instruktionerna");
        return false;
    } else {
        alert("Ditt recept har publicerats!");
        return true;
    }
}

function validateTextInput(input) {
    input = input.trim();
    if (input.length > 1) {
        return true;
    }
    return false;
}

function validateImage(bildInput) {
    if (!bildInput.files.length === 0) {
        return true;
    }
    return false;
}
