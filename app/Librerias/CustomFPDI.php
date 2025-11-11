<?php

namespace App\Librerias;

use setasign\Fpdi\Fpdi;

class CustomFPDI extends Fpdi
{
    public $addTableHeader;

    // Personaliza el encabezado
    public function Header()
    {
        // Título del documento
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, utf8_decode('Listado de Pacientes Generales'), 0, 1, 'C');
        $this->Ln(5); // Espacio adicional

        // Encabezado de la tabla
        if (is_callable($this->addTableHeader)) {
            call_user_func($this->addTableHeader, $this);
        }
    }
}