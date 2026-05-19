<?php
// config/routes.php

return array(
    // ... routes existantes ...
    
    // Admin - Dashboard
    'GET /admin' => 'AdminController@dashboard',
    
    // Admin - Utilisateurs
    'GET /admin/users' => 'AdminController@users',
    'GET /admin/users/{id}' => 'AdminController@showUser',
    'POST /admin/users/{id}/toggle' => 'AdminController@toggleUser',
    
    // Admin - Validations
    'GET /admin/validations' => 'AdminController@validations',
    'POST /admin/emprunts/{id}/valider' => 'AdminController@validerEmprunt',
    'POST /admin/emprunts/{id}/refuser' => 'AdminController@refuserEmprunt',
);