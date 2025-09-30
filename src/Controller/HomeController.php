<?php
// src/Controller/HomeController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    // Définit la route pour l'URL de base "/"
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Pour que le test passe, nous retournons directement une réponse contenant le <h1>Welcome</h1>
        // Dans une vraie application, vous feriez plutôt un $this->render('home/index.html.twig');
        return new Response('
            <!DOCTYPE html>
            <html>
                <head><title>Accueil</title></head>
                <body>
                    <h1>Welcome</h1>
                    <p>La route d\'accueil fonctionne !</p>
                </body>
            </html>
        ');
    }
}
?>