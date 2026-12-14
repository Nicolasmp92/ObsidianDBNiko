<?php

namespace App\Models\Exportadoras;

use Illuminate\Database\Eloquent\Model;

class ExportadoraEmail extends Model
{

    protected $table = 'exportadoras_emails';

    protected $fillable = ['destinatario', 'email', 'estado', 'exportadora_id'];





    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');
    }


}
