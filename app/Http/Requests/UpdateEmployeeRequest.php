<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function rules()
    {
        $id = $this->route('employee')->id;

        return [
            'employee_pin'     => 'required|numeric|unique:employees,employee_pin,' . $id,
            'first_name'       => 'required|string',
            'middle_initial'   => 'nullable|string|max:5',
            'last_name'        => 'required|string',
            'name_extension'   => 'nullable|string|max:50',
            'position'         => 'nullable|string|max:150',
            'employment_status'=> 'nullable|string|max:150',
            'sup_first_name'     => 'required|string',
            'sup_middle_initial' => 'nullable|string|max:5',
            'sup_last_name'      => 'required|string',
            'sup_name_extension' => 'nullable|string|max:50',
        ];
    }

    public function authorize() { return true; }
}
