<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'first_name',
        'last_name',
        'email',
        'phone',
        'employee_id',
        'basic_salary',
        'hire_date',
        'department',
        'status',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'basic_salary' => 'decimal:2',
    ];

    /**Get full name */
    public function getFullNameAttribute(){
        return $this->first_name . ' ' . $this->last_name;
    }

    /**Calculate SHIF deductions at a flat rate of 500 */
    public function getShifDeductionAttribute(){
        return 500;
    }

    /**Housing Levy */
    public function getHousingLevyDeductionAttribute(){
        return $this->basic_salary * 0.015;
    }

    /**PAYE */
    public function getPayeDeductionAttribute(){
        return $this->basic_salary * 0.30;
    }

    /**Total deductions */
    public function getTotalDeductionsAttribute(){
        return $this->shif_deduction + $this->housing_levy_deduction + $this->paye_deduction;
    }

    /**Net Salary */
    public function getNetSalaryAttribute(){
        return $this->basic_salary - $this->total_deductions;
    }
}
