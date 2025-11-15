// js/validation.js

document.getElementById('registerForm').addEventListener('submit', function(e) {
            
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    
    const email = emailInput.value;
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    
    const allowedDomains = ['uvg.edu.gt']; 
    let domain = email.split('@').pop();

    let isValid = true; 

    // 1. VALIDACIÓN DE COINCIDENCIA DE CONTRASEÑAS
    if (password !== confirmPassword) {
        alert("Error: Las contraseñas no coinciden. Por favor, revísalas.");
        confirmPasswordInput.focus();
        isValid = false;
    }

    // 2. VALIDACIÓN DE DOMINIO UVG
    if (isValid && !allowedDomains.includes(domain.toLowerCase())) {
        alert("Error: Debes usar un correo electrónico que termine en @uvg.edu.gt para registrarte en The Facebook.");
        emailInput.focus();
        isValid = false;
    }
    
    // Si isValid es false, prevenimos el envío del formulario
    if (!isValid) {
        e.preventDefault(); 
    }
});