<?php

namespace App\Models;

use Database\Factories\FermerSallesFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['room', 'reason', 'created_by'])]
class FermerSalles extends Model
{
    /** @use HasFactory<FermerSallesFactory> */
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'fermer_salles';
}
