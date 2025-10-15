<?php

namespace App\Entity;

use App\Repository\ArticleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArticleRepository::class)]
class Article
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type:'string',length:255)]
    private ?string $nom=null;
#[ORM\Column (type:'decimal')]
    private ?string $prix=null;


    public function getId(): ?int
    {
        return $this->id;
    }
    public function getNom():?string{
        return $this->nom;
    }
    public function getPrix():?string{
        return $this->prix;
    }

    public function setNom(?string $nom)
    {
        $this->nom = $nom;
    
    }

    public function setPrix(?string $prix)
    {
        $this->prix = $prix;  
    }
}
