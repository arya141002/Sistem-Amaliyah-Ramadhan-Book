<?php

namespace App\Models;

use CodeIgniter\Model;

class AmaliahFormData extends Model
{
    protected $table            = 'amaliah_form_data';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'amaliah_record_id',
        'field_name',
        'field_value',
        'field_type',
        'created_at',
        'updated_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'amaliah_record_id' => 'required|integer',
        'field_name' => 'required|string|max_length[100]',
        'field_value' => 'permit_empty|string'
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
    
    // Get all form data for a specific record
    public function getFormDataByRecordId($recordId)
    {
        return $this->where('amaliah_record_id', $recordId)->findAll();
    }
    
    // Get form data as associative array
    public function getFormDataAsArray($recordId)
    {
        $formData = $this->where('amaliah_record_id', $recordId)->findAll();
        $result = [];
        
        foreach ($formData as $data) {
            $result[$data['field_name']] = $data['field_value'];
        }
        
        return $result;
    }
}
