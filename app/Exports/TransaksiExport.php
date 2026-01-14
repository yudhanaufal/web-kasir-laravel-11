<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TransaksiExport implements FromView
{
    public $data;
    public $startDate;
    public $endDate;

    public function __construct($data, $startDate, $endDate)
    {
        $this->data = $data;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function view(): View
    {
        return view('exports.transaksi', [
            'laporan' => $this->data,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate
        ]);
    }
}
