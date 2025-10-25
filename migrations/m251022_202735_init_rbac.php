<?php

use yii\db\Migration;
use yii\rbac\PhpManager;
class m251022_202735_init_rbac extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        $rule = new \app\rbac\UserTypeRule;
        $auth->add($rule);

        $crud = $auth->createPermission('crud');
        $crud->description = 'CRUD';
        $auth->add($crud);

        $subscribe = $auth->createPermission('subscribe');
        $subscribe->description = 'subscribe';
        $auth->add($subscribe);

        $admin = $auth->createRole('admin');
        $admin->ruleName = $rule->name;
        $auth->add($admin);
        $auth->addChild($admin, $crud);

        $user = $auth->createRole('user');
        $user->ruleName = $rule->name;
        $auth->add($user);
        $auth->addChild($user, $subscribe);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m251022_202735_init_rbac cannot be reverted.\n";
        $auth = Yii::$app->authManager;
        $auth->removeAll();
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251022_202735_init_rbac cannot be reverted.\n";

        return false;
    }
    */
}
