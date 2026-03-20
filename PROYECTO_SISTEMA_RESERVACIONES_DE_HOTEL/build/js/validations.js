function validarFormulario(){

/*
VALIDAR NOMBRE + 2 APELLIDOS*/

let nombre = document.getElementById("cliente").value.trim();

/*
Solo letras, permite acentos,debe tener mínimo 3 palabras
*/

let regexNombre = /^[A-Za-zÁÉÍÓÚáéíóúñÑ]+\s[A-Za-zÁÉÍÓÚáéíóúñÑ]+\s[A-Za-zÁÉÍÓÚáéíóúñÑ]+$/;

if(!regexNombre.test(nombre)){
alert("Ingrese nombre y dos apellidos (Ej: Juan Pérez López)");
return false;
}


/*
VALIDAR TELEFONO
*/

let telefono = document.querySelector("input[name='telefono']").value;

let regexTelefono = /^[0-9]+$/;

if(telefono !== "" && !regexTelefono.test(telefono)){
alert("El teléfono solo debe contener números");
return false;
}


/*
VALIDAR HABITACION
*/

let habitacion = document.querySelector("input[name='habitacion']").value;

if(habitacion < 1 || habitacion > 100){
alert("Solo existen habitaciones del 1 al 100");
return false;
}


/* 
VALIDAR PERSONAS
*/

let personas = document.querySelector("input[name='personas']").value;

if(personas < 1){
alert("El número de personas debe ser mayor a 0");
return false;
}


/*
VALIDAR FECHAS
*/

let entrada = document.querySelector("input[name='fecha_entrada']").value;
let salida = document.querySelector("input[name='fecha_salida']").value;

if(entrada !== "" && salida !== ""){
if(salida < entrada){
alert("La fecha de salida no puede ser antes de la entrada");
return false;
}
}


return true;

}
