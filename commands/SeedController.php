<?php

namespace app\commands;

use yii\console\Controller;
use app\models\User;
use Yii;

class SeedController extends Controller
{
    public function actionAdmin()
    {
        $admin = new User();
        $admin->name = "admin";
        $admin->email = "admin@gmail.com";
        $admin->password = Yii::$app->getSecurity()->generatePasswordHash("password");
        $admin->user_type = "admin";

        if($admin->save())
        {
            echo "success";
        }else
        {
            foreach($admin->getErrors() as $error)
            {
                echo $error[0]." ";
            }
        }
    }

    public function actionUser()
    {
        $user = new User();
        $user->name = "user";
        $user->email = "user@gmail.com";
        $user->password = Yii::$app->getSecurity()->generatePasswordHash("password");
        $user->user_type = "user";

        if($user->save())
        {
            echo "success";
        }else
        {
            foreach($user->getErrors() as $error)
            {
                echo $error[0]." ";
            }
        }
    }
}
