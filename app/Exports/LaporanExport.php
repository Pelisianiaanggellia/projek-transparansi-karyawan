<?
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data) {
        $this->data = $data;
    }

    public function collection() {
        // Mengubah data menjadi koleksi yang siap di-export ke Excel
        return $this->data->map(function($item) {
            return [
                $item->user->name ?? '-',
                $item->created_at->format('d-m-Y'),
                $item->keterangan ?? '-',
            ];
        });
    }

    public function headings(): array {
        return ['Nama Karyawan', 'Tanggal', 'Keterangan'];
    }
}
