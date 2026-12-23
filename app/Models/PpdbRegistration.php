<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbRegistration extends Model
{
    protected $table = 'spmb_registrations';

    protected $fillable = [
        'user_id', 'registration_number', 'nisn', 'nik', 'full_name', 'birth_place',
        'birth_date', 'gender', 'religion', 'origin_school', 'address', 'father_name',
        'father_job', 'mother_name', 'mother_job', 'whatsapp_number', 'registration_path',
        'doc_kk_path', 'doc_akta_path', 'doc_ijazah_path', 'doc_photo_path', 'agreement',
        'status', 'admin_notes',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'agreement' => 'boolean'];
    }
}