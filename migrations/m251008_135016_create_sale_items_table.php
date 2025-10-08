<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%sale_items}}`.
 */
class m251008_135016_create_sale_items_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('sale_items', [
            'id' => $this->primaryKey(),
            'sale_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull(),
            'price' => $this->decimal(10,2)->notNull()
        ]);
        
        $this->addForeignKey(
        'fk-sale_items-sale_id',
        'sale_items',
        'sale_id',
        'sales',
        'id',
        'CASCADE'
         );

        $this->addForeignKey(
            'fk-sale_items-product_id',
            'sale_items',
            'product_id',
            'products',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('sale_items');
    }
}
