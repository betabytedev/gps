<?php namespace App\Imports;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CompaniesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Company([
            'name' => $row['company_name'] ?? null,
            'type' => $row['type'] ?? null,
            'address' => $row['address'] ?? null,
            'pincode' => $row['pin_code'] ?? null,
            'person_name' => $row['person_name'] ?? null,
            'contact_number' => $row['contact_number'] ?? null,
            'account_holder_name' => $row['account_holder_name'] ?? null,
            'account_number' => $row['account_number'] ?? null,
            'bank_name' => $row['bank_name'] ?? null,
            'ifsc_code' => $row['ifsc_code'] ?? null,
            'branch_name' => $row['branch_name'] ?? null,
            'status' => $row['status'] ?? 1,
        ]);
    }
}
