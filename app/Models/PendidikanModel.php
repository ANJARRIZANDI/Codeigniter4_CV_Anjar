<?php namespace App\Models;

use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table = 'pendidikan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['biodata_id', 'institusi', 'jurusan', 'tahun_mulai', 'tahun_selesai', 'keterangan'];
}