<?php

namespace App\Models;

use CodeIgniter\Model;

class ResponseModel extends Model
{
    protected $table = 'responses';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'survey_id',
        'answers'
    ];
}