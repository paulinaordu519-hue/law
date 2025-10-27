
function opmultiple(){

    let n1=parseFloat(document.getElementById('numero1').value);
    let n2=parseFloat(document.getElementById('numero2').value);
    let op=document.getElementById('operacion').value;
    let r=0;

    switch(op){
        case '1':
            r=n1+n2;
            break;
        case '2':
            r=n1-n2;
            break;
        case '3':
            r=n1*n2;
            break;
        default:

    }
console.log(r);
}
