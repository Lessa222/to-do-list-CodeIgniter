<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\taskModel;
class TaskController extends BaseController
{
    protected $taskModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
    }

    public function index()
    {
        $data['tasks'] = $this->taskModel->findAll();
        return view('accueil', $data);
    }

    public function create()
    {
        return view('tasks/form');
    }
    public function edit($id)
    {
        $data['task'] = $this->taskModel->find($id);
        return view('tasks/edit', $data);
    }
    public function update($id)
    {
        $this->taskModel->update($id, [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'date_final' => $this->request->getPost('date_final'),
        ]);
        return redirect()->to('/');
    }   
    public function delete($id)
    {
        $this->taskModel->delete($id);
        return redirect()->to('/');
    }   

    public function store()
    {
        $this->taskModel->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'date_final' => $this->request->getPost('date_final'),
        ]);
        return redirect()->to('/');
    }
}