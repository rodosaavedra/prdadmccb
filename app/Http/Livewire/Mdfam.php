<?php

namespace App\Http\Livewire;

use Livewire\Component;


class Mdfam extends Component
{
    public $mdfams, $mdFamCfam, $mdFamDfam;
    public $updateMode = false;
    public function render()
    {
        $this->mdfams = Mdfam::all();
        return view('livewire.mdfam');
    }

    private function resetInputFields(){
        $this->mdFamDfam = '';

    }
    public function store()
    {
        $validatedDate = $this->validate([
            'mdFamDfam' => 'required',
           // 'email' => 'required',
        ]);
        Mdfam::create($validatedDate);

        session()->flash('message', 'Users Created Successfully.');

        $this->resetInputFields();

        $this->emit('userStore'); // Close model to using to jquery
    }
    public function edit($id)
    {
        $this->updateMode = true;
        $mdfam = Mdfam::where('mdFamCfam',$id)->first();
        $this->mdFamCfam = $id;
        $this->mdFamDfam = $mdfam->mdFamDfam;
       // $this->email = $mdfam->email;
     }
    public function cancel()
    {
        $this->updateMode = false;
        $this->resetInputFields();
    }
    public function update()
    {
        $validatedDate = $this->validate([
            'mdFamDfam' => 'required',
          //  'email' => 'required',
        ]);
        if ($this->mdFamCfam) {
            $user = Mdfam::find($this->mdFamCfam);
            $user->update([
                'mdFamDfam' => $this->mdFamDfam,
               // 'email' => $this->email,
            ]);
            $this->updateMode = false;
            session()->flash('message', 'Users Updated Successfully.');
            $this->resetInputFields();
        }
    }
    public function delete($id)
    {
        if($id){
            Mdfam::where('mdFamCfam',$id)->delete();
            session()->flash('message', 'Users Deleted Successfully.');
        }
    }
}
