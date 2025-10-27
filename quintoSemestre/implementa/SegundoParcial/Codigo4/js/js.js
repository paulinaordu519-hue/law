let numero1=0;
let operador=" ";
let r=0;

function actualizarpantalla(boton){

    document.getElementById('pantalla').value=document.getElementById('pantalla').value+boton.value;

}

function operacion(boton){
    operador=boton.value;
    numero1=parseFloat(document.getElementById('pantalla').value);
    document.getElementById('pantalla').value=" ";
    console.log(numero1 , operador);

}
function reiniciar(){
    numero1=0;
    operador=" ";
    r=0;
}

function resultado(){


    
    let numero2=parseFloat(document.getElementById('pantalla').value);

    

    if (operador=='+'){
        r=numero1+numero2;
    }

    if (operador=='-'){
        r=numero1-numero2;
    }

    if (operador=='*'){
        r=numero1*numero2;
    }

    if (operador=='/'){
        r=numero1/numero2;
    }

    if (operador=='%'){
        r=numero1%numero2;
    }

    if (operador=='^'){
        r=numero1**numero2;
    }

    document.getElementById('pantalla').value=r;

}