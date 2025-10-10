<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Reports\UserReportService;
use App\Services\Reports\LoginHistoryService;


class ReportsController  extends Controller
{
    protected $service;

    public function __construct(UserReportService $serviceRptuser, LoginHistoryService $serviceRptlogin)
    {
        $this->serviceRptuser = $serviceRptuser;
        $this->serviceRptlogin = $serviceRptlogin;
    }
    
    /**
     * Genera el reporte de usuarios en el formato especificado (excel o pdf).
     */
    public function generate(Request $request, string $reporte, string $format)


    {   

        
        if(!isset($reporte)){
            abort(404, 'Reporte no encontrado.');
        }

        // Validar que el formato sea uno de los permitidos
        if (!in_array($format, ['excel', 'pdf'])) {
            abort(404, 'Formato de reporte no válido.');
        }


        switch ($reporte) {
            case 'users':
                // Aquí se delega la generación del reporte de usuarios
                return $this->serviceRptuser->generateReport($format, $request->all());
                
            case 'historyLogin':
                // Aquí se delega la generación del reporte de historial de login
                return $this->serviceRptlogin->generateReport($format, $request->all());
                
            default:
                abort(404, 'Reporte no encontrado.');
        }
        // Delegar la lógica de generación al servicio
        
    }
}