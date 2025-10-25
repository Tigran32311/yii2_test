<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscribe}}`.
 */
class m251021_221329_create_subscribe_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subscribe}}', [
            'id' => $this->primaryKey(),
            'user_id'=>$this->integer(),
            'author_id'=>$this->integer(),
            'active'=>$this->boolean(),
            'created_at' => $this->dateTime()->defaultValue(Date('Y-m-d H:i:s')),
            'updated_at' => $this->dateTime()->defaultValue(Date('Y-m-d H:i:s')),
        ]);

        $this->createIndex(
            '{{%idx-subscribe-user_id}}',
            '{{%subscribe}}',
            'user_id'
        );

        $this->addForeignKey(
            'fk-subscribe-user_id',
            'subscribe',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );

        $this->createIndex(
            '{{%idx-subscribe-authors_id}}',
            '{{%subscribe}}',
            'author_id'
        );

        $this->addForeignKey(
            'fk-subscribe-authors_id',
            'subscribe',
            'author_id',
            'authors',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%subscribe}}');
    }
}
