<?php

namespace App\Imports;

use App\Models\Cargar;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\ValidationException;

class CargarImport implements ToModel , WithHeadingRow, WithValidation
{
    public $errors = [];
    
    public function rules(): array
    {
        return [
            'tiempo' => 'required|string',
            'nombre' => 'required|string',
            'id' => 'required|string',
            'estado' => 'required|string',
            'terminal' => 'required|string',
        ];
    }
    
    public function customValidationMessages()
    {
        return [
            'tiempo.required' => 'La columna tiempo es obligatoria',
            'nombre.required' => 'La columna nombre es obligatoria',
            'id.required' => 'La columna id es obligatoria',
            'estado.required' => 'La columna estado es obligatoria',
            'terminal.required' => 'La columna terminal es obligatoria',
        ];
    }
    
    public function model(array $row)
    {
        try {
            return new Cargar([
                'tiempo' => $row['tiempo'],
                'nombre' => $row['nombre'],
                'id_trabajador' => $row['id'],
                'codigo_pago' => $row['codigo'],
                'estado_trabajo' => $row['estado'],
                'nombre_terminal' => $row['terminal']
            ]);
        } catch (\Exception $e) {
            $this->errors[] = "Error procesando fila: " . $e->getMessage();
            return null;
        }
    }
}
