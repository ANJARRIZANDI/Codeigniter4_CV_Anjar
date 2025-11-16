<?php namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table = 'pengalaman';
    protected $primaryKey = 'id';
    protected $allowedFields = ['biodata_id', 'judul', 'deskripsi', 'tipe', 'tahun_mulai', 'tahun_selesai'];
}