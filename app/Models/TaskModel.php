<?php
namespace App\Models;
use CodeIgniter\Model;  
class taskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'date_final'];
}