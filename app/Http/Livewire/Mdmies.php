<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Mdmie;

class Mdmies extends Component
{
    use WithPagination;
    public $mdmies, $mdMieCmie, $mdMieCPer, $mdMieNmie, $mdMieEciv, $mdMieDir, $mdMieTelf, $mdMieCI, $mdMieSexo,
        $mdMieFnac, $mdMieLnac, $mdMieFConv, $mdMieLConv, $mdMieFBau, $mdMieLBau, $mdMieHabLen, $mdMieBauES,
        $mdMieClas, $mdMieCfam, $mdMieObs, $mdMieBaja, $mdMieEmail, $mdMieParen;
    public $isModalOpen = 0;

    public function render()
    {
        $mdmies = Mdmie::orderBy('mdMieCmie','asc')->paginate(10);
        return view('livewire.mdmie', compact('mdmies'));
    }
    public function create()
    {
        $this->resetCreateForm();
        $this->openModalPopover();
    }

    public function openModalPopover()
    {
        $this->isModalOpen = true;
    }

    public function closeModalPopover()
    {
        $this->isModalOpen = false;
    }
    private function resetCreateForm()
    {
        $this->mdMieCmie = '';
        $this->mdMieCPer = '';
        $this->mdMieNmie = ' ';
        $this->mdMieEciv = ' ';
        $this->mdMieDir = ' ';
        $this->mdMieTelf = ' ';
        $this->mdMieCI = ' ';
        $this->mdMieSexo = ' ';
        $this->mdMieFnac = ' ';
        $this->mdMieLnac = ' ';
        $this->mdMieFConv = ' ';
        $this->mdMieLConv = ' ';
        $this->mdMieFBau = ' ';
        $this->mdMieLBau = ' ';
        $this->mdMieHabLen = ' ';
        $this->mdMieBauES = ' ';
        $this->mdMieClas = ' ';
        $this->mdMieCfam = ' ';
        $this->mdMieObs = ' ';
        $this->mdMieBaja = ' ';
        $this->mdMieEmail = ' ';
        $this->mdMieParen = ' ';
    }
    public function store()
    {
        /*$this->validate([
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required',
        ]);*/

        Mdmie::updateOrCreate(['id' => $this->mdMieCmie], [
            'mdMieCPer' => $this->mdMieCPer,
            'mdMieNmie' => $this->mdMieNmie,
            'mdMieEciv' => $this->mdMieEciv,
            'mdMieDir' => $this->mdMieDir,
            'mdMieTelf' => $this->mdMieTelf,
            'mdMieCI' => $this->mdMieCI,
            'mdMieSexo' => $this->mdMieSexo,
            'mdMieFnac' => $this->mdMieFnac,
            'mdMieLnac' => $this->mdMieLnac,
            'mdMieFConv' => $this->mdMieFConv,
            'mdMieLConv' => $this->mdMieLConv,
            'mdMieFBau' => $this->mdMieFBau,
            'mdMieLBau' => $this->mdMieLBau,
            'mdMieHabLen' => $this->mdMieHabLen,
            'mdMieBauES' => $this->mdMieBauES,
            'mdMieClas' => $this->mdMieClas,
            'mdMieCfam' => $this->mdMieCfam,
            'mdMieObs' => $this->mdMieObs,
            'mdMieBaja' => $this->mdMieBaja,
            'mdMieEmail' => $this->mdMieEmail,
            'mdMieParen' => $this->mdMieParen,

        ]);

        session()->flash('message', $this->mdMieCmie ? 'Membresia updated.' : 'Membresia created.');

        $this->closeModalPopover();
        $this->resetCreateForm();
    }
    public function edit($id)
    {
        $mdmies = Mdmie::findOrFail($id);
        $this->mdMieCmie = $id;
        $this->mdMieCPer=$mdmies->mdMieCper;
        $this->mdMieNmie = $mdmies->mdMieNmie;
        $this->mdMieEciv = $mdmies->mdMieEciv;
        $this->mdMieDir = $mdmies->mdMieDir;
        $this->mdMieTelf = $mdmies->mdMieTelf;
        $this->mdMieCI = $mdmies->mdMieCI;
        $this->mdMieSexo = $mdmies->mdMieSexo;
        $this->mdMieFnac = $mdmies->mdMieFnac;
        $this->mdMieLnac = $mdmies->mdMieLnac;
        $this->mdMieFConv = $mdmies->mdMieFConv;
        $this->mdMieLConv = $mdmies->mdMieLConv;
        $this->mdMieFBau = $mdmies->mdMieFBau;
        $this->mdMieLBau = $mdmies->mdMieLBau;
        $this->mdMieHabLen = $mdmies->mdMieHabLen;
        $this->mdMieBauES = $mdmies->mdMieBauES;
        $this->mdMieClas = $mdmies->mdMieClas;
        $this->mdMieCfam = $mdmies->mdMieCfam;
        $this->mdMieObs = $mdmies->mdMieObs;
        $this->mdMieBaja = $mdmies->mdMieBaja;
        $this->mdMieEmail = $mdmies->mdMieEmail;
        $this->mdMieParen = $mdmies->mdMieParen;

        $this->openModalPopover();
    }

    public function delete($id)
    {
        Mdmie::find($id)->delete();
        session()->flash('message', 'Membresia deleted.');
    }
}
