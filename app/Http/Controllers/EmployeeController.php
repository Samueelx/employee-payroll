<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::orderBy('created_at', 'desc')->paginate(10);
        return response()->json([
            'success' => true,
            'data' => $employees->items(),
            'pagination' => [
                'current_page' => $employees->currentPage(),
                'last_page' => $employees->lastPage(),
                'per_page' => $employees->perPage(),
                'total' => $employees->total()
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:employees,email',
                'phone' => 'nullable|string|max:12',
                'employee_id' => 'required|string|unique:employees,employee_id|max:50',
                'basic_salary' => 'required|numeric|min:0',
                'hire_date' => 'required|date',
                'department' => 'nullable|string|max:100',
                'status' => 'required|in:active,inactive',
            ]);

            $employee = Employee::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Employee created successfully',
                'data' => $employee
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return response()->json([
            'success' => true,
            'data' => $employee
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        try {
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => ['required', 'email', Rule::unique('employees')->ignore($employee->id)],
                'phone' => 'nullable|string|max:12',
                'employee_id' => ['required', 'string', Rule::unique('employees')->ignore($employee->id), 'max:50'],
                'basic_salary' => 'required|numeric|min:0',
                'hire_date' => 'required|date',
                'department' => 'nullable|string|max:100',
                'status' => 'required|in:active,inactive',
            ]);

            $employee->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'Employee updated successfully',
                'data' => $employee->fresh()
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed!',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted succcessfully',
        ]);
    }

    /**
     * payroll info for all employees.
     * @return \Illuminate\Http\JsonResponse
     */
    public function payroll()
    {
        $employees = Employee::where('status', 'active')->get();
        $payrollData = $employees->map(function ($employee) {
            return [
                'employee_id' => $employee->id,
                'employee_code' => $employee->employee_id,
                'full_name' => $employee->full_name,
                'department' => $employee->department,
                'gross_salary' => $employee->basic_salary,
                'deductions' => [
                    'shif' => $employee->shif_deduction,
                    'housing_levy' => $employee->housing_levy_deduction,
                    'paye' => $employee->paye_deduction,
                    'total' => $employee->total_deductions
                ],
                'net_salary' => $employee->net_salary
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $payrollData,
            'summary' => [
                'total_employees' => $employees->count(),
                'total_gross_salary' => $employees->sum('basic_salary'),
                'total_deductions' => $employees->sum(function ($emp) {
                    return $emp->total_deductions; }),
                'total_net_salary' => $employees->sum(function ($emp) {
                    return $emp->net_salary; })
            ]
        ]);
    }

    public function showPayroll(Employee $employee){
               $payrollData = [
            'employee_id' => $employee->id,
            'employee_code' => $employee->employee_id,
            'full_name' => $employee->full_name,
            'email' => $employee->email,
            'department' => $employee->department,
            'hire_date' => $employee->hire_date->format('Y-m-d'),
            'gross_salary' => $employee->basic_salary,
            'deductions' => [
                'shif' => [
                    'amount' => $employee->shif_deduction,
                    'description' => 'Social Health Insurance Fund'
                ],
                'housing_levy' => [
                    'amount' => $employee->housing_levy_deduction,
                    'rate' => '1.5%',
                    'description' => 'Housing Levy (1.5% of basic salary)'
                ],
                'paye' => [
                    'amount' => $employee->paye_deduction,
                    'rate' => '30%',
                    'description' => 'Pay As You Earn Tax (30% of basic salary)'
                ],
                'total' => $employee->total_deductions
            ],
            'net_salary' => $employee->net_salary
        ];

        return response()->json([
            'success' => true,
            'data' => $payrollData
        ]);
    }
}
