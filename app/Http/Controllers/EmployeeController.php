<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function getAllEmployees(): JsonResponse
    {
        $employees = Employee::all();

        return ApiResponse::success($employees);
    }

    public function getEmployeeById(int $employeeId): JsonResponse
    {
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return ApiResponse::error(404, 'Employee not found');
        }

        return ApiResponse::success($employee);
    }

    public function createEmployee(Request $request): JsonResponse
    {
        $validated = $this->validateEmployee($request);

        $employee = Employee::create($validated);

        return ApiResponse::success(
            $employee,
            201,
            'Employee created successfully',
        );
    }

    public function updateEmployee(int $employeeId, Request $request): JsonResponse
    {
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return ApiResponse::error(404, 'Employee not found');
        }

        $validated = $this->validateEmployee($request, $employeeId);

        $employee->update($validated);

        return ApiResponse::success($employee);
    }

    public function destroy(int $employeeId): JsonResponse|Response
    {
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return ApiResponse::error(404, 'Employee not found');
        }

        $employee->delete();

        return response()->noContent();
    }

    private function validateEmployee(
        Request $request, 
        ?int $employeeId = null
    ): array {
        return $request->validate([
            'employee_name' => ['required', 'string', 'max:255'],
            'employee_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('EmployeeTbl', 'employee_code')
                ->ignore($employeeId, 'employee_id')
            ],
            'gender' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'position_id' => ['required', 'integer', 'exists:PositionTbl,position_id'],
        ]);
    }

}
