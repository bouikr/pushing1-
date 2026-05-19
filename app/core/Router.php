<?php

namespace App\Core;

/**
 * LibrUCA — Router.php
 * =====================
 * Analyse l'URL entrante, trouve la route correspondante
 * dans la table de routes, instancie le contrôleur et
 * appelle l'action avec les paramètres capturés.
 *
 * Format de routes : 'METHOD /chemin/{param}' => 'Controller@action'
 */
class Router
{
    /** @var array Table de routes [pattern => 'Controller@action'] */
    private $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    /**
     * Point d'entrée principal : analyse la requête et dispatche.
     */
    public function dispatch(): void
    {
        // Récupérer méthode HTTP et chemin propre
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri    = '/' . trim(str_replace(BASE_URL, '', $uri), '/');
        if ($uri === '') $uri = '/';

        // Parcourir les routes enregistrées
        foreach ($this->routes as $pattern => $handler) {

            // Séparer "GET /livres/{id}" en méthode + chemin
            [$routeMethod, $routePath] = explode(' ', $pattern, 2);

            // Ignorer si la méthode HTTP ne correspond pas
            if ($routeMethod !== $method) continue;

            // Convertir les segments {param} en regex de capture
            // Exemple : '/livres/{id}' → '/livres/(?P<id>[^/]+)'
            $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $routePath);

            // Tester $uri contre le regex avec preg_match
            if (preg_match('#^' . $regex . '$#', $uri, $matches)) {

                // Extraire uniquement les paramètres nommés (clés string)
                $params = array_filter(
                          $matches,
                          function($key) { return is_string($key); },
                          ARRAY_FILTER_USE_KEY
                        );
                // Dispatcher vers le contrôleur
                $this->callAction($handler, $params);
                return;
            }
        }

        // Aucune route trouvée → 404
        $this->notFound();
    }

    /**
     * Instancie le contrôleur et appelle l'action.
     *
     * @param string $handler  'NomController@action'
     * @param array  $params   Paramètres capturés depuis l'URL
     */
    private function callAction(string $handler, array $params = []): void
    {
        [$controllerName, $action] = explode('@', $handler);
        $class = "App\\Controllers\\{$controllerName}";

        // Vérifier que la classe existe
        if (!class_exists($class)) {
            throw new \RuntimeException("Contrôleur introuvable : {$class}");
        }

        // Instancier le contrôleur
        $controller = new $class();

        // Vérifier que la méthode existe
        if (!method_exists($controller, $action)) {
            throw new \RuntimeException("Action introuvable : {$action} dans {$class}");
        }

        // Appeler l'action avec les paramètres capturés
        $controller->$action(...array_values($params));
    }

    /** Page 404 */
    private function notFound(): void
    {
        http_response_code(404);
        echo '<!DOCTYPE html><html><head><title>404 — Page introuvable</title>
        <style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#0d2545;color:white;}
        .box{text-align:center;} h1{font-size:5rem;margin:0;color:#C8993A;} p{color:rgba(255,255,255,.6);}</style>
        </head><body><div class="box"><h1>404</h1><p>Page introuvable — LibrUCA</p>
        <a href="' . BASE_URL . '/" style="color:#C8993A">← Retour à l\'accueil</a></div></body></html>';
    }
}