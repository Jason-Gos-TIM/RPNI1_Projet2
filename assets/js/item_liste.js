const refFormulaireItem = document.querySelectorAll("[id^='formulaire__item_']");
const refCheckboxComplet = document.querySelectorAll("[id^='complet_']");
const refStatutInput = document.querySelectorAll("[id^='statut_']");
const refDialog = document.getElementById("avertissement");
const refBtnSupprimer = document.querySelectorAll("[id^='bouton__supprimer_']");
const refAccepterSuppression = document.getElementById("accepter-supprimer");
const refRefuserSuppression = document.getElementById("cancel-supprimer");

let refFormulaireDelete = null;

const refInputCacher = document.createElement('input');
refInputCacher.type = 'hidden';
refInputCacher.name = 'btn__operation';
refInputCacher.value = 'supprimer';


for (let intCpt = 0; intCpt < refCheckboxComplet.length; intCpt++) {
    refCheckboxComplet[intCpt].addEventListener("change", ()=>{
    refStatutInput[intCpt].value = refCheckboxComplet[intCpt].checked ? "complet" : "incomplet";
    refFormulaireItem[intCpt].requestSubmit();
    });
}


for (let intCpt = 0; intCpt < refBtnSupprimer.length; intCpt++) { 
    refBtnSupprimer[intCpt].addEventListener('click', (evenement) => {
        evenement.preventDefault();
        refFormulaireDelete = refFormulaireItem[intCpt];
        refDialog.showModal();

    });
}

refAccepterSuppression.addEventListener('click', () => {
    if(refFormulaireDelete) {
        refFormulaireDelete.appendChild(refInputCacher);
        refFormulaireDelete.requestSubmit();
        refFormulaireDelete = null;
    }
    refDialog.close(); 
});
        
refRefuserSuppression.addEventListener('click', () => {
    refFormulaireDelete = null;
    refDialog.close();
});