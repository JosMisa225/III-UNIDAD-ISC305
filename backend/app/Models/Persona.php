<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Persona extends Model
{
    protected $table = 'personas';

    public function perfil()
    {
        return $this->hasOne(Perfil::class, 'persona_id');
    }
}