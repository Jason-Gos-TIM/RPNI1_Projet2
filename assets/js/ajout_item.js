const refBtnInputDate = document.getElementById('date__item');
const refBtnSupprimerDate = document.getElementById('supprimer__date');
const refBtnAjouterDate = document.getElementById('ajouter__date');
const refFormulaireItem = document.getElementById("formulaire__item");

const refInputCacher = document.createElement('input');
refInputCacher.type = 'hidden';
refInputCacher.name = 'date__item';

refBtnAjouterDate.addEventListener('click', () => {
    refInputCacher.value = '1';
    refBtnSupprimerDate.style.display = "flex";
    refBtnAjouterDate.style.display = "none";
    refBtnInputDate.style.display = "block";
    refFormulaireItem.appendChild(refInputCacher);
})

refBtnSupprimerDate.addEventListener('click', () => {
    refInputCacher.value = 'null';
    refBtnSupprimerDate.style.display = "none";
    refBtnAjouterDate.style.display = "flex";
    refBtnInputDate.style.display = "none";
    refFormulaireItem.appendChild(refInputCacher);
})