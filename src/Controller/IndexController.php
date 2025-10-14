<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route; 

class IndexController extends AbstractController
{
    // La route capture la variable 'name' dans l'URL (e.g., /Paul)
    #[Route('/{name}', name: 'app_home')] 
    // La méthode home reçoit la variable $name comme argument
    public function home(string $name = 'Monde'): Response
    {
        $articles = ['Article 1', 'Article 2', 'Article 3'];

        return $this->render('articles/index.html.twig', [
            'articles' => $articles // Passage de la variable 'articles'
        ]);
    }
}
