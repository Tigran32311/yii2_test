<?php

use yii\db\Migration;

class m251021_221748_update_authors_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('authors','user_id',$this->integer());
        $this->addColumn('books','user_id',$this->integer());

        $this->createIndex(
            '{{%idx-books-user_id}}',
            '{{%books}}',
            'user_id'
        );

        $this->addForeignKey(
            'fk-books-user_id',
            'books',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            '{{%idx-authors-user_id}}',
            '{{%authors}}',
            'user_id'
        );

        $this->addForeignKey(
            'fk-authors-user_id',
            'authors',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m251021_221748_update_authors_table cannot be reverted.\n";
        $this->dropForeignKey(
            'fk-books-user_id',
            'books'
        );

        // drops index for column `author_id`
        $this->dropIndex(
            'idx-books-user_id',
            'books'
        );

        // drops foreign key for table `category`
        $this->dropForeignKey(
            'fk-authors-user_id',
            'authors'
        );

        // drops index for column `category_id`
        $this->dropIndex(
            'idx-authors-user_id',
            'authors'
        );
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251021_221748_update_authors_table cannot be reverted.\n";

        return false;
    }
    */
}
