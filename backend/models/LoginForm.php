<?php

namespace backend\models;

use yii\base\Model;
use Yii;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    public function rules()
    {
        return [
            [['username','password'],'required'],
        ];
    }

    public function login()
    {
        if ($this->validate()) {
            if ($this->username === 'admin' && $this->password === '123') {
                $user = User::findIdentity(1);
                return Yii::$app->user->login($user);
            } else {
                $this->addError('password','Incorrect username or password');
            }
        }
        return false;
    }
}
