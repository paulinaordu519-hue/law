/*
Codigo: 01 2nd Parcial
Objetivo: Manipular basica del Dom
Fecha Creacion: 02 Octubre 2025
Autor: Paulina
*/

function datos (){
    console.log("Estoy dentro de funcion");

    let x=document.getElementById("numero1").value;

    alert("El valor es : " + x);
}

function informacion (){
    let nombre=document.getElementById("nombre").value;

    let edad=document.document.getElementById("edad").value;

    let especialidad=document.getElementById("especialidad").text;

    let telefono=document.getElementById("telefono").value;

    let email=document.getElementById("email").value;

    alert ("Nombre :" + nombre + "\n edad:" + edad + "\n especialidad:" + especialidad + "\n Telefono:" + telefono);
}