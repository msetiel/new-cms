/** validación do lado cliente */
document.getElementById('hp-form').addEventListener('submit', function(event){
    //previr o envio por defecto de submit
    event.preventDefault();

    //validar erros previos
    clearErrors();

    //validar cada campo
    let isValid = true;

    //validar nome
    const nome = document.getElementById('nome').value.trim();
    if(nome === ''){
        showError('nomeError', 'O nome é obrigatorio');
        isValid = false;
    } else if(nome.length < 2){
        showError('nomeError', 'O nome debe ter polo menos 2 caracteres');
        isValid = false;
    }

    //validar apelidos
    const apelidos = document.getElementById('apelidos').value.trim();
    if (apelidos === ''){
        showError('apelidosError', 'Os apelidos son obrigatorios')
    }

    //validar telefono
    const telefono = document.getElementById('telefono').value.trim();
    const telefonoRegex = /^[0-9]{9}$/;
    if(telefono === ''){
        showError('telefonoError', 'O teléfono é obrigatorio');
        isValid = false;
    } else if(!telefonoRegex.test(telefono)){
        showError('telefonoError', 'Introduce un teléfono válido(9 díxitos)');
        isValid = false;
    }

    //validar email
    const email = document.getElementById('email').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === ''){
        showError('emailError', 'O email é obrigatorio');
        isValid = false;
    } else if(!emailRegex.test(email)){
        showError('emailError', 'Introduce un email válido');
        isValid = false;
    }

    //validar casa
    const casa = document.getElementById('casa').value;
    if (casa === ''){
        showError('casaError', 'Selecciona unha casa');
        isValid = false;
    }

    //se todo é valido, enviar o formulario
    if(isValid){
        this.submit();
    }
})

function showError(id,message){
    const errorElement = document.getElementById(id);
    errorElement.textContent = message;
}

function clearErrors(){
    const errors = document.querySelectorAll('.error');
    errors.forEach(error => {
        error.textContent = '';
    });
}