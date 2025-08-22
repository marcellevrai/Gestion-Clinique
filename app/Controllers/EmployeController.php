<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Departements;
use App\Models\Employe;
use CodeIgniter\HTTP\ResponseInterface;

class EmployeController extends BaseController
{
    public function create()
    {
        $departement = new Departements();
        $data['departements'] = $departement->findAll();
        return view('employes/create', $data);
    }

    public function store()
    {
        $employe = new Employe();
        $data = [
            'nom'  => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'email' => $this->request->getPost('email'),
            'departement_id' => $this->request->getPost('departement_id'),
        ];

        $employe->insert($data);

        return redirect()->to('/employes/create')->with('success', 'employé enregistré avec succès');
    }

    public function index()
    {
        $model = new Employe();
        $departement = new Departements();

        $recherche = $this->request->getGet('search');
        $employes = $model->EmployerDepartement($recherche);
        $departements = $departement->findAll();

        $data = [
            'employes' => $employes,
            'search' => $recherche,
            'departements' => $departements
        ];

        return view('employes/index', $data);
    }

    public function delete($id)
    {
        $model = new Employe();
        $model->delete($id);
        return redirect()->to('/employes/liste')->with('success', 'Employé supprimé avec succès');
    }

    public function update($id){
        $model = new Employe();
        

        $data = [
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'email' => $this->request->getPost('email'),
            'departement_id' =>$this->request->getPost('departement_id'),
        ];

        $model->update($id,$data);

        return redirect()->to(base_url('employes/liste'))->with('success', 'Employe modifié avec succes');
    }

}
