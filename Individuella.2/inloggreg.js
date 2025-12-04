
function testInlogg() {
    var användarnamn = document.getElementById("användarnamn").value;
    var lösenord = document.getElementById("lösenord").value;
    if (!usernameChecker(användarnamn)) {
        alert("Användarnamnet eller lösenordet är felaktigt")
        return false;
    }
    if (!passwordChecker(lösenord)) {
        alert("Användarnamnet eller lösenordet är felaktigt")
        return false;
    }

    return true;
}
function testReg() {
    var email = document.getElementById("email").value;
    var användarnamn = document.getElementById("användarnamn").value;
    var lösenord = document.getElementById("lösenord").value;
    if (!usernameChecker(användarnamn)) {
        alert("Användarnamnet måste vara minst 4 tecken långt")
        return false;
    }
    if (!passwordChecker(lösenord)) {
        alert("Lösenordet måste vara längre än 8 tecken och bestå av minst en versal, en gemen och en siffra")
        return false;
    }
    if (!validateEmail(email)) {
        alert("Ange en giltig emailadress")
        return false;
    }
    return true;

}
function validateEmail(email) {
    if (email.lastIndexOf(".") > email.indexOf("@") + 2 && email.indexOf("@") > 0 && email.length - email.lastIndexOf(".") > 2) {
        return true;
    }
    return false;
}
function passwordChecker(lösenord) {
    lösenord = lösenord.trim()
    if (lösenord.length > 7 && hasNumeric(lösenord) && hasUppercase(lösenord) && hasLowercase(lösenord))
        return true;
    return false;
}
function usernameChecker(användarnamn) {
    användarnamn = användarnamn.trim()
    if (användarnamn.length > 3) {
        return true;
    }
    return false;
}
function hasNumeric(lösen) {
    for (let i = 0; i < lösen.length; i++) {
        const c = lösen[i];
        if (!isNaN(c))
            return true;
    }
    return false;
}
function hasUppercase(lösen) {
    for (let i = 0; i < lösen.length; i++) {
        const c = lösen[i];
        if (isNaN(c) && c == c.toUpperCase())
            return true;
    }
    return false;
}
function hasLowercase(lösen) {
    for (let i = 0; i < lösen.length; i++) {
        const c = lösen[i];
        if (isNaN(c) && c == c.toLowerCase())
            return true;
    }
    return false;
}