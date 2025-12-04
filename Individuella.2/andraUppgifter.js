
function usernameChecker() {
    var nyttanvändarnamn = document.getElementById("nytt_namn").value;
    if (nyttanvändarnamn.length > 3) {
        return true;
    }
    alert("Användarnamnet måste vara minst 4 tecken långt")
    return false;
}

function passwordChecker() {
    var nyttlösenord = document.getElementById("nytt_lösenord").value;
    if (nyttlösenord.length > 7 && hasNumeric(nyttlösenord) && hasUppercase(nyttlösenord) && hasLowercase(nyttlösenord)) {
        return true;
    }
    alert("Lösenordet måste vara längre än 8 tecken och bestå av minst en versal, en gemen och en siffra")
    return false;
}

