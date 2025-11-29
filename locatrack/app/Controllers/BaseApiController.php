<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController
{
    protected $modelName = '';
    protected $format = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $row = $this->model->find($id);
        return $row ? $this->respond($row) : $this->failNotFound();
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if (!$this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        return $this->respondCreated(['id' => $this->model->getInsertID()]);
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if (!$this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        return $this->respond(['msg' => 'Updated']);
    }

    public function delete($id = null)
    {
        return $this->model->delete($id)
            ? $this->respondDeleted(['id' => $id])
            : $this->failNotFound();
    }
}