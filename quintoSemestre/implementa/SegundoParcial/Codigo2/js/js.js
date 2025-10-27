/*
   Codigo: 2 2nd Parcial
   Objetivo: Manipular DOM
   Fecha Creacion: 07-Octubre-2025
   Autor: Paulina
*/

function suma(){
    console.log("Dentro de la funcion");
    let x=parseFloat(document.getElementById("numero1").value);
    let y=parseFloat(document.getElementById("numero2").value);

    let suma= x+y;
    console.log(x,y,suma);
    document.getElementById("resultado").value=suma;
}