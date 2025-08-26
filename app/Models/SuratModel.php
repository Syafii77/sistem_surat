<?php namespace App\Models;

use CodeIgniter\Model;

class SuratModel extends Model
{
    protected $table      = 'surat';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nomor','perihal','tanggal','pengirim_penerima','jenis','keterangan','file_path'
    ];

    // soft deletes kalau mau
    protected $useSoftDeletes = true;

    // optional: validation rules
    protected $validationRules = [
        'nomor' => 'required|min_length[3]',
        'perihal' => 'required',
        'tanggal' => 'required|valid_date',
        'pengirim_penerima' => 'required',
        'jenis' => 'required|in_list[masuk,keluar]',
    ];
}
