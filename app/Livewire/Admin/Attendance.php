<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Attendance as ModelsAttendance;
use Illuminate\Support\Facades\Auth;

class Attendance extends Component
{
    public $status;
    public function render()
    {
        $attendances = ModelsAttendance::all();
        return view('livewire.admin.Attendance', compact('attendances'));
    }

      public function save(){
        $this->validate([
            'status'=>'required'
        ]);
        
        ModelsAttendance::create([
            'user_id'=> Auth::user()->id,
            'date'=>now()->toDateString(),
            'status'=>$this->status

        ]);
        session()->flash('message','berhasil tambah attendance');
    }

    public function delete($id)
    {
        ModelsAttendance::find($id)->delete();
        session()->flash('message','berhasil hapus attendance');
    }
}
