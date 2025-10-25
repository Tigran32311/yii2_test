<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%books}}`.
 */
class m251021_213534_create_books_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%books}}', [
            'id' => $this->primaryKey(),
            'name'=>$this->string()->notNull(),
            'year_admission'=>$this->integer(),
            'description'=>$this->text(),
            'isbn'=>$this->string()->notNull(),
            'photo'=>$this->string(),
//            'user_id'=>$this->integer(),
        ]);

//        $this->createIndex(
//            '{{%idx-books-user_id}}',
//            '{{%books}}',
//            'user_id'
//        );
//
//        $this->addForeignKey(
//            'fk-books-user_id',
//            'books',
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
        $this->dropTable('{{%books}}');
    }
}
