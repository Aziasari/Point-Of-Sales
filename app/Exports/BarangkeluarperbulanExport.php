<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BarangKeluarPerBulanExport implements FromView
{
    protected $details, $month, $year;

    public function __construct($details, $month, $year)
    {
        $this->details = $details;
        $this->month = $month;
        $this->year = $year;
    }

    public function view(): View
    {
        return view('exports.barangkeluarperbulan', [
            'groupedDetails' => $this->details,
            'month' => $this->month,
            'year' => $this->year
        ]);
    }
}