<?php
// app/Views/auth/login.php

$flash = isset($flash) ? $flash : null;
?>

<div class="auth-brand">
    <div class="logo-icon">📚</div>
    <h1>Libr<span>UCA</span></h1>
    <p>Universite Cadi Ayyad · ENSA Marrakech</p>
</div>

<div class="auth-card">
    <div class="tricolor"></div>
    <h2>Connexion</h2>
    
    <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?>">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
    <?php endif; ?>

    <form action="/login" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo isset($csrf_token) ? htmlspecialchars($csrf_token) : ''; ?>">
        
        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required 
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn">Se connecter</button>
    </form>
    
    <div class="auth-footer">
        Pas encore de compte ? <a href="/register">S'inscrire</a>
    </div>
</div>