<?php

namespace App\Http\Controllers;

use Barryvdh\Snappy\Facades\SnappyPdf;

class DummyController extends Controller
{
    public function dummy()
    {
        $pdf = SnappyPdf::loadView('print.dummy.print-dummy', [])
            ->setPaper('a4')
            ->setOrientation('landscape')
            ->setOption('enable-local-file-access', true)
            ->setOption('margin-top', 5)
            ->setOption('margin-right', 5)
            ->setOption('margin-bottom', 10)
            ->setOption('margin-left', 5);
        // return $pdf->download('invoice.pdf');
        return $pdf->inline('aowkoaw.pdf');
    }
}
