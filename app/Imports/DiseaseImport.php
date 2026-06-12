<?php

namespace App\Imports;

use App\Models\Disease;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DiseaseImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
     {
        return new Disease([
            'disease_name' => $row['disease_name'],
            'category_id' => $row['category_id'],
            'secondary_symptom' => $row['secondary_symptom'],
            'tertiary_symptom' => $row['tertiary_symptom'] ,
            'duration' => $row['duration'] ,
            'progression' => $row['progression'],
            'intensity' => $row['intensity'],

            'alcohol_use' => isset($row['alcohol_use']) ? strtolower($row['alcohol_use']) : 'no',
            'smoking' => isset($row['smoking']) ? strtolower($row['smoking']) : 'no',
            'hypertens' => isset($row['hypertens']) ? strtolower($row['hypertens']) : 'no',
            'diabetes' => isset($row['diabetes']) ? strtolower($row['diabetes']) : 'no',

            'diet_type' => $row['diet_type'],
            'probability' => $row['probability'] ,
            'reason' => $row['reason'] ,
        ]);
    }
}
