<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateIngredients extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/guides/writing-migrations/migration-methods.html#the-change-method
     *
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('ingredients');
        $table->addColumn('recipe_id', 'integer', ['null' => false])
              ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
              ->addColumn('amount', 'string', ['limit' => 100, 'null' => true])
              ->addColumn('created', 'datetime', ['null' => false])
              ->addColumn('modified', 'datetime', ['null' => false])
              ->addForeignKey('recipe_id', 'recipes', 'id', ['delete' => 'CASCADE'])
              ->create();
    }
}
