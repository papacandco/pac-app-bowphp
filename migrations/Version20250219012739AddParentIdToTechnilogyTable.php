<?php

use Bow\Database\Migration\Migration;
use Bow\Database\Migration\SQLGenerator as Table;

class Version20250219012739AddParentIdToTechnilogyTable extends Migration
{
    /**
     * Up Migration
     */
    public function up(): void
    {
        $this->alter("technologies", function (Table $table) {
            $table->addBigIncrement("parent_id", ['nullable' => true, "default" => 0]);
        });
    }

    /**
     * Rollback migration
     */
    public function rollback(): void
    {
        $this->alter("technologies", function (Table $table) {
            $table->dropColumn("parent_id");
        });
    }
}
