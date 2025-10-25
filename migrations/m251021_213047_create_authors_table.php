<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%authors}}`.
 */
class m251021_213047_create_authors_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%authors}}', [
            'id' => $this->primaryKey(),
            'surname'=>$this->string()->notNull(),
            'name'=>$this->string()->notNull(),
            'second_name'=>$this->string()->notNull(),
//            'user_id'=>$this->integer(),
        ]);

//        $this->createIndex(
//            '{{%idx-authors-user_id}}',
//            '{{%authors}}',
//            'user_id'
//        );
//
//        $this->addForeignKey(
//            'fk-authors-user_id',
//            'authors',
//            'user_id',
//            'user',
//            'id',
//            'CASCADE'
//        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%authors}}');
    }
}
