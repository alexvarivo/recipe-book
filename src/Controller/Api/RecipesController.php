<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\Http\Response;
use Cake\ORM\TableRegistry;

class RecipesController extends ApiController
{
    private function recipes()
    {
        return TableRegistry::getTableLocator()->get('Recipes');
    }

    public function index(): Response
    {
        $userId = $this->request->getAttribute('user_id');
        $recipes = $this->recipes()->find()
            ->where(['user_id' => $userId])
            ->contain(['Ingredients'])
            ->all();

        return $this->jsonResponse(['success' => true, 'recipes' => $recipes->toList()]);
    }

    public function view(int $id): Response
    {
        $userId = $this->request->getAttribute('user_id');
        $recipe = $this->recipes()->find()
            ->where(['Recipes.id' => $id, 'user_id' => $userId])
            ->contain(['Ingredients'])
            ->first();

        if (!$recipe) {
            return $this->jsonResponse(['success' => false, 'error' => 'Recipe not found'], 404);
        }

        return $this->jsonResponse(['success' => true, 'recipe' => $recipe->toArray()]);
    }

    public function add(): Response
    {
        $this->request->allowMethod(['post']);
        $userId = $this->request->getAttribute('user_id');
        $recipes = $this->recipes();

        $data = $this->request->getData();
        $data['user_id'] = $userId;
        $recipe = $recipes->newEntity($data, ['associated' => ['Ingredients']]);

        if ($recipes->save($recipe, ['associated' => ['Ingredients']])) {
            return $this->jsonResponse(['success' => true, 'recipe' => $recipe->toArray()], 201);
        }

        return $this->jsonResponse(['success' => false, 'errors' => $recipe->getErrors()], 422);
    }

    public function edit(int $id): Response
    {
        $this->request->allowMethod(['put', 'patch']);
        $userId = $this->request->getAttribute('user_id');
        $recipes = $this->recipes();

        $recipe = $recipes->find()
            ->where(['Recipes.id' => $id, 'user_id' => $userId])
            ->first();

        if (!$recipe) {
            return $this->jsonResponse(['success' => false, 'error' => 'Recipe not found'], 404);
        }

        $recipe = $recipes->patchEntity($recipe, $this->request->getData());

        if ($recipes->save($recipe)) {
            return $this->jsonResponse(['success' => true, 'recipe' => $recipe->toArray()]);
        }

        return $this->jsonResponse(['success' => false, 'errors' => $recipe->getErrors()], 422);
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['delete']);
        $userId = $this->request->getAttribute('user_id');
        $recipes = $this->recipes();

        $recipe = $recipes->find()
            ->where(['Recipes.id' => $id, 'user_id' => $userId])
            ->first();

        if (!$recipe) {
            return $this->jsonResponse(['success' => false, 'error' => 'Recipe not found'], 404);
        }

        $recipes->delete($recipe);
        return $this->jsonResponse(['success' => true, 'message' => 'Recipe deleted']);
    }
}
