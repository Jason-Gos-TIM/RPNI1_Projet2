const refBtnInputDate = document.getElementById('date__item');
const refBtnSupprimerDate = document.getElementById('supprimer__date');
const refBtnAjouterDate = document.getElementById('ajouter__date');
const refFormulaireItem = document.getElementById("formulaire__item");

refBtnAjouterDate.addEventListener('click', () => {
    refBtnSupprimerDate.style.display = "flex";
    refBtnSupprimerDate.disabled = false;
    refBtnAjouterDate.style.display = "none";
    refBtnAjouterDate.disabled = true;
    refBtnInputDate.style.display = "block";
    refBtnInputDate.disabled = false;
})

refBtnSupprimerDate.addEventListener('click', () => {
    refBtnSupprimerDate.style.display = "none";
    refBtnSupprimerDate.disabled = true;
    refBtnAjouterDate.style.display = "flex";
    refBtnAjouterDate.disabled = false;
    refBtnInputDate.style.display = "none";
    refBtnInputDate.disabled = true;
})