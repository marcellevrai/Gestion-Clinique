<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\Departements;
use App\Models\Employe;
use CodeIgniter\HTTP\ResponseInterface;
use Illuminate\View\View;

class AdminAuthController extends BaseController
{
    public function login()
    {
        return View('admin/login');
    }
    public function handleLogin(){
        $email = $this->request->getPost('email');
        $motdepass = $this->request->getPost('password');
        $model = new AdminModel();
        $admin = $model->where('email', $email)->first();
        
        if ($admin && $admin['motdepass'] === $motdepass){
            session()->set([
                'admin_id' =>$admin['id'],
                'admin_nom' => $admin['nom'],
                'isadmin' => true
            ]);
            return redirect()->to('/admin/dashboard');
            }else{
                return redirect()->back()->with('error', 'Email ou mot de passe incorrect');
            }                
    }
    public function logout(){
        session()->destroy();
        return redirect()->to('/admin/login');
    }
    
    public function index()
    {
        $employe = new Employe();
        $departement = new Departements();

        $totalEmployes = $employe->countAll();
        $totalDepartements = $departement->countAll();

        $data = [
            'totalEmployes' => $totalEmployes,
            'totalDepartements' => $totalDepartements,
        ];     

        return view('admin/dashboard', $data);
    }
   
}
