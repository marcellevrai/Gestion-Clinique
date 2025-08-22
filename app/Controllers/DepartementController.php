<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Departements;
use CodeIgniter\HTTP\ResponseInterface;

class DepartementController extends BaseController
{
    public function index()
    {
        $model = new Departements();
        $data['departements'] = $model->findAll();
    
        return view('departements/index', $data);
    }

    public function store(){
        $model = new Departements();
        $model->insert([
            'nom' => $this->request->getPost('nom'),
        ]);
        return redirect()->to('/departement/create')->with('success', 'departement ajouter avec succes');
    }

    public function delete($id){
        $model= new Departements();
        $model->delete($id);

        return redirect()->to('/departement/create')->with('success', 'departement supprimé avec succes');

    }
}
