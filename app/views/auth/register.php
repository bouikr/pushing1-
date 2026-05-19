<?php
// app/Views/auth/register.php

// Protection : demarrer la session si pas encore fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);

// Conservation des valeurs en cas d'erreur
$old = isset($_SESSION['old']) ? $_SESSION['old'] : array();
unset($_SESSION['old']);
?>

<div class="auth-brand">
    <div class="logo-icon">📚</div>
    <h1>Libr<span>UCA</span></h1>
    <p>Universite Cadi Ayyad · ENSA Marrakech</p>
</div>

<div class="auth-card">
    <div class="tricolor"></div>
    <h2>Inscription</h2>
    
    <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?>">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
    <?php endif; ?>

    <form action="/register" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo isset($csrf_token) ? htmlspecialchars($csrf_token) : ''; ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required 
                       value="<?php echo isset($old['nom']) ? htmlspecialchars($old['nom']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="prenom">Prenom</label>
                <input type="text" id="prenom" name="prenom" required
                       value="<?php echo isset($old['prenom']) ? htmlspecialchars($old['prenom']) : ''; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="cne">CNE</label>
            <input type="text" id="cne" name="cne" required
                   value="<?php echo isset($old['cne']) ? htmlspecialchars($old['cne']) : ''; ?>">
            <div class="hint">Numero d'etudiant universitaire</div>
        </div>
        
        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required
                   value="<?php echo isset($old['email']) ? htmlspecialchars($old['email']) : ''; ?>">
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="password">Mot de passe (min. 8 caracteres)</label>
                <input type="password" id="password" name="password" required minlength="8">
                <div class="hint" id="pwdHint">Min. 8 caracteres</div>
            </div>
            
            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>
        </div>
        
        <button type="submit" class="btn">S'inscrire</button>
    </form>
    
    <div class="auth-footer">
        Deja un compte ? <a href="/login">Se connecter</a>
    </div>
</div>

<script>
// Validation inline simple
(function() {
    var form = document.getElementById('registerForm');
    var pwd = document.getElementById('password');
    var pwdConfirm = document.getElementById('password_confirm');
    var cne = document.getElementById('cne');
    
    cne.addEventListener('blur', function() {
        var val = this.value.trim().toUpperCase();
        var regex = /^[A-Z]\d{9,10}$/;
        if (val && !regex.test(val)) {
            this.classList.add('error');
            alert('Le CNE doit commencer par une lettre suivie de 9 a 10 chiffres (ex: K123456789)');
        } else {
            this.classList.remove('error');
        }
    });
    
    pwd.addEventListener('input', function() {
        var hint = document.getElementById('pwdHint');
        if (this.value.length > 0 && this.value.length < 8) {
            this.classList.add('error');
            hint.style.color = '#c0392b';
            hint.textContent = 'Trop court (' + this.value.length + '/8)';
        } else {
            this.classList.remove('error');
            hint.style.color = '#607080';
            hint.textContent = 'Min. 8 caracteres';
        }
    });
    
    pwdConfirm.addEventListener('input', function() {
        if (this.value && this.value !== pwd.value) {
            this.classList.add('error');
        } else {
            this.classList.remove('error');
        }
    });
    
    form.addEventListener('submit', function(e) {
        if (pwd.value !== pwdConfirm.value) {
            e.preventDefault();
            alert('Les mots de passe ne correspondent pas.');
            pwdConfirm.focus();
            return false;
        }
        if (pwd.value.length < 8) {
            e.preventDefault();
            alert('Le mot de passe doit contenir au moins 8 caracteres.');
            pwd.focus();
            return false;
        }
    });
})();
</script>