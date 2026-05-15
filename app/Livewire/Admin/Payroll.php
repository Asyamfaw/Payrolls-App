<?php

namespace App\Livewire\Admin;

use App\Models\Employee;
use App\Models\Payroll as ModelsPayroll;
use Livewire\Component;

class Payroll extends Component
{

    public $editCheck = false;
    public $employee_id;
    public $period;
    public $allowance;
    public $idEdit;
    public $deduction;


    public function render()
    {
        $employees = Employee::all(); 
        $payrolls = ModelsPayroll::all();
        return view('livewire.admin.payroll', compact('payrolls','employees'));
    }
    public function destroy($id){
        $payroll = ModelsPayroll::find($id);
        $payroll->delete();
        session()->flash('message','berhasil menghapus data');
    }    
    public function edit($id){
        $payroll = ModelsPayroll::find($id);
        $this->employee_id = $payroll->employee_id;
        $this->period = $payroll->period;
        $this->allowance = $payroll->allowance;
        $this->deduction = $payroll->deduction;
        $this->idEdit = $payroll->id;
        $this->editCheck = true;
    }

    public function clear(){
        $this->employee_id = '';
        $this->period = '';
        $this->allowance = '';
        $this->deduction = '';
        $this->idEdit = '';
        $this->editCheck = false;
    }

    public function update($id){
        $payroll = ModelsPayroll::find($id);
        $validate = $this->validate([
            'employee_id'=>'required',
            'period'=>'required',
            'allowance'=>'required',
            'deduction'=>'required',
        ]);

        $employee = Employee::find($this->employee_id);
        $payroll->update([
            'employee_id'=> $this->employee_id,
            'period'=> $this->period,
            'allowance'=> $this->allowance,
            'deduction'=> $this->deduction,
            'net_salary' => $employee->salary + $this->allowance - $this->deduction
        ]);
        session()->flash('message','berhasil update data');
        $this->clear();
    }
    public function store(){
        $validate = $this->validate([
            'employee_id'=>'required',
            'period'=>'required',
            'allowance'=>'required',
            'deduction'=>'required',
        ]);

        $employee = Employee::find($this->employee_id);
        ModelsPayroll::create([
            'employee_id'=> $this->employee_id,
            'period'=> $this->period,
            'allowance'=> $this->allowance,
            'deduction'=> $this->deduction,
            'net_salary' => $employee->salary + $this->allowance - $this->deduction
        ]);
        session()->flash('message', 'berhasil menambah data');
    }
}
