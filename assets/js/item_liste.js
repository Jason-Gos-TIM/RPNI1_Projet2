const refFormulaireItem = document.querySelectorAll("[id^='formulaire__item_']");
const refCheckboxComplet = document.querySelectorAll("[id^='complet_']");
const refStatutInput = document.querySelectorAll("[id^='statut_']");

for (let intCpt = 0; intCpt < refCheckboxComplet.length; intCpt++) {
    refCheckboxComplet[intCpt].addEventListener("change", ()=>{
    refStatutInput[intCpt].value = refCheckboxComplet[intCpt].checked ? "complet" : "incomplet";
    refFormulaireItem[intCpt].requestSubmit();
    });
}