<?php
namespace app\model;

use support\Model;

class User extends Model
{
    protected $table = 'users';
    protected $hidden = ['password'];
    public $timestamps = true;

    public static function findByEmail($email)
    {
        return static::where('email', $email)->first();
    }

    public function verifyPassword($password)
    {
        return password_verify($password, $this->password);
    }
}
