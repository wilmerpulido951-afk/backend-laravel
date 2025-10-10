<?php

namespace App\Exports\Reports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Collection;

class UsersExport implements FromView
{
    private $users;

    public function __construct(Collection $users)
    {
        $this->users = $users;
    }

    public function view(): View
    {
        // Reutilizamos la misma vista Blade para el Excel, 
        // ¡asegurando que la variable sea '$usuarios'!
        return view('Reports.RptUsers', [
            'usuarios' => $this->users
            ,'tipoFile' => 'excel'
        ]);
    }
}