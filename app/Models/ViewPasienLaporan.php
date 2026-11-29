<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewPasienLaporan extends Model
{
    public $timestamps = false;

    protected $connection = 'mysql_laporan';

    protected $table = 'vw_pasien_laporan';

    protected $primaryKey = 'pasien_id';

    protected $guarded = ['*'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'usia_tahun' => 'integer',
        ];
    }
}
