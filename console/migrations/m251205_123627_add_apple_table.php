<?php

use yii\db\Migration;

class m251205_123627_add_apple_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%apple}}', [
            'id' => $this->primaryKey(),
            'color' => $this->string(20)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'fallen_at' => $this->integer()->null(),
            'eaten_percent' => $this->decimal(5,2)->defaultValue(0),
            'status' => $this->smallInteger()->notNull()->defaultValue(1),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%apple}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251205_123627_add_apple_table cannot be reverted.\n";

        return false;
    }
    */
}
