<?php

namespace App\Models;

use CodeIgniter\Model;

class SyaratModel extends Model
{
    protected $table = 'syarat'; // Nama tabel
    protected $primaryKey = 'id'; // Primary key

    // Kolom yang boleh diisi
    protected $allowedFields = ['kategori', 'persyaratan'];
}
