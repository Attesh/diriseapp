<?php

namespace App\Imports;

use App\Models\Category;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;

class ImportJobCategory implements ToModel, WithCustomCsvSettings, WithStartRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    use Importable;
     public function toCollection(Collection $collection)
    {
        //
    }
    public function startRow(): int
    {
        return 2;
    }

     public function getCsvSettings(): array
    {
        # Define your custom import settings for only this class
        return [
            'input_encoding' => 'UTF-8'
        ];
    }

    public function model(array $row)
    {
        // dd($row[0]);
        if(isset($row[0])) {
            Category::create([
                'title' => $row[0],
                'parent_id' => 18016,
                'vendor_category' => 11,
                'status' => 'active',
            ]);
        }

    }

}
