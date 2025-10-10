<?php

namespace App\Services\Reports\Base;


class RptFilters
{
    // Aquí puedes definir propiedades y métodos comunes para los filtros de los reportes.
    // Por ejemplo, podrías tener métodos para validar fechas, estados, etc.

    /**
     * Valida que una fecha esté en el formato correcto (YYYY-MM-DD).
     */
    public function validateDate($date)
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    // Otros métodos comunes de filtro pueden ir aquí...
}

