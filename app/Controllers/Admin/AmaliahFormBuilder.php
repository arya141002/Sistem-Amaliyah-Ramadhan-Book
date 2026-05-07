<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AmaliahFormBuilder extends BaseController
{
    public function index()
    {
        $data['title'] = 'Form Builder - Amaliah Ramadhan';
        $db = \Config\Database::connect();
        $data['formElements'] = $db->table('amaliah_form_elements')->orderBy('order_position', 'ASC')->get()->getResultArray();
        return view('admin/amaliah_form_builder', $data);
    }

    public function saveElement()
    {
        $element_type = $this->request->getVar('element_type');
        $label = $this->request->getVar('label');
        $category = $this->request->getVar('category');
        $required = $this->request->getVar('required') ? 1 : 0;
        $options = $this->request->getVar('options');
        $placeholder = $this->request->getVar('placeholder');
        
        // Prepare data for insertion
        $data = [
            'element_type' => $element_type,
            'label' => $label,
            'category' => $category,
            'required' => $required,
            'options' => $options ? json_encode(explode("\n", $options)) : null,
            'placeholder' => $placeholder,
            'order_position' => $this->getNextOrderPosition(),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $db = \Config\Database::connect();
        $result = $db->table('amaliah_form_elements')->insert($data);
        
        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Elemen form berhasil ditambahkan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal menambahkan elemen form'
            ]);
        }
    }

    public function updateOrder()
    {
        $elements = $this->request->getVar('elements');
        
        if ($elements) {
            $db = \Config\Database::connect();
            foreach ($elements as $index => $elementId) {
                $db->table('amaliah_form_elements')
                    ->where('id', $elementId)
                    ->update(['order_position' => $index + 1]);
            }
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Urutan elemen berhasil diperbarui'
            ]);
        }
        
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Gagal memperbarui urutan elemen'
        ]);
    }

    public function deleteElement($id)
    {
        $db = \Config\Database::connect();
        $result = $db->table('amaliah_form_elements')->where('id', $id)->delete();
        
        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Elemen form berhasil dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal menghapus elemen form'
            ]);
        }
    }

    public function getElements()
    {
        $db = \Config\Database::connect();
        $elements = $db->table('amaliah_form_elements')->orderBy('order_position', 'ASC')->get()->getResultArray();
        return $this->response->setJSON($elements);
    }

    private function getNextOrderPosition()
    {
        $db = \Config\Database::connect();
        $result = $db->table('amaliah_form_elements')->selectMax('order_position')->get()->getRow();
        return $result ? $result->order_position + 1 : 1;
    }
}