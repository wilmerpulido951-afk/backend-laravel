<?php

namespace App\Services\Reports; 

use App\Exports\Reports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Auth\LoginHistory;
use App\Models\User;
use InvalidArgumentException; // Clase para manejar errores de formato

class LoginHistoryService
{
    

   public function getUsersData(array $filters = [])
    {



         $query= LoginHistory::select('id', 'user_id', 'ip_address', 'logged_in_at','user_agent')
                ->with(['user:id,username,email'])
                ->orderBy('logged_in_at', 'desc');



        if (!empty($filters['desde'])) {
            $query->whereDate('logged_in_at', '>=', $filters['desde']);
        }

        if (!empty($filters['hasta'])) {
            $query->whereDate('logged_in_at', '<=', $filters['hasta']);
        }

        
        return $query->get();
    }



    public function generateReport(string $format, array $filters = [])
    {
     
        
        switch (strtolower($format)) {
            
            case 'excel':
                return $this->exportUsersExcel($filters);
            case 'pdf':
                return $this->exportUsersPdf($filters);
            default:
                throw new InvalidArgumentException("Formato de reporte '$format' no soportado.");
        }
    }

    // --- MÉTODOS PRIVADOS DE EXPORTACIÓN ---

    /**
     * Exporta los usuarios a un archivo Excel.
     */
    private function exportUsersExcel($filters = [])
    {
        $users = $this->getUsersData($filters);
        
    // La clase UsersExport debe usar FromView o FromCollection para manejar los datos.
    $response = Excel::download(new UsersExport($users), 'usuarios.xlsx');
    // BinaryFileResponse (from the Excel download) doesn't provide withHeaders(); set headers directly
        $response->headers->set('Content-Disposition', 'attachment; filename="usuarios.xlsx"');
        $response->headers->set('Access-Control-Expose-Headers', 'Content-Disposition');
        return $response;
        
    }

    /**
     * Exporta los usuarios a un archivo PDF.
     */
    private function exportUsersPdf($filters = [])
    {

      
        $users = $this->getUsersData($filters);
        
        
        // Pasamos la variable como 'usuarios' para coincidir con la vista Blade.
        $pdf = Pdf::loadView('Reports.RptLoginHistory', ['usuarios' => $users,'tipoFile' => 'pdf']); 

        $response = $pdf->download('loginHistoryusuarios.pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="loginHistoryusuarios.pdf"');
        $response->headers->set('Access-Control-Expose-Headers', 'Content-Disposition');
        return $response;
    }
}