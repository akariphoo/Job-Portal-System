<?php
namespace App\Repositories\Interfaces;

interface JobRepositoryInterface{
    public function getAll($paginate = 10);
    public function find($id);
    public function create(array $data);
    public function update($id,array $data);
    public function delete($id);
    public function changeStatus($id,$status);
}
