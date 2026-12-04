<?php

namespace App\Controller\API;

use App\Entity\Recipe;
use App\Repository\RecipeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Serializer\SerializerInterface;

class RecipesController extends AbstractController {
    
    #[Route("/api/recipes", name: "recipes.index")]
    public function index  (Request $request, RecipeRepository $repository, SerializerInterface $serializer) {
        $recipes = $repository->paginateRecipe($request->query->getInt("page", 1));
        dd($serializer->serialize($recipes, "json", ["groups" => ["recipes.index"]]));
        return $this->json($recipes, 200, [], [
            "groups" => ["recipes.index"]
        ]);
    }

    #[Route("/api/recipes/{id}", name: "recipes.show", requirements: ["id" => Requirement::DIGITS])]
    public function show  (Request $request, Recipe $recipe, RecipeRepository $repository) {
        
        return $this->json($recipe, 200, [], [
            "groups" => ["recipes.index", "recipes.show"]
        ]);
    }
}