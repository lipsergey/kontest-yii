<?PHP
namespace backend\models;

use yii\web\IdentityInterface;

class User implements IdentityInterface
{
    public $id;
    public $username;

    public static function findIdentity($id)
    {
        if ($id == 1) {
            $user = new self();
            $user->id = 1;
            $user->username = 'admin';
            return $user;
        }
        return null;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }
}
