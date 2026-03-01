<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Student_model', 'student'); // alias
        $this->load->library('session');
        $this->load->helper(['url','form']);
    }

    public function index()
    {
        $data['students'] = $this->student->all();
        $this->load->view('students/index', $data);
    }

    public function create()
    {
        $this->load->view('students/create');
    }

    public function store()
    {
        $matricule = trim($this->input->post('matricule'));

        if ($this->student->exists_matricule($matricule)) {
            $this->session->set_flashdata('error', 'Matricule déjà utilisé !');
            redirect('students/create');
        }

        $data = [
            'matricule' => $matricule,
            'nom' => trim($this->input->post('nom')),
            'prenom' => trim($this->input->post('prenom')),
            'email' => trim($this->input->post('email')),
            'telephone' => trim($this->input->post('telephone')),
            'date_naissance' => $this->input->post('date_naissance') ?: null,
        ];

        $this->student->create($data);
        $this->session->set_flashdata('success', 'Étudiant ajouté avec Success');
        redirect('students');
    }

    public function edit($id)
    {
        $student = $this->student->find($id);
        if (!$student) show_404();

        $data['student'] = $student;
        $this->load->view('students/edit', $data);
    }

    public function update($id)
    {
        $student = $this->student->find($id);
        if (!$student) show_404();

        $matricule = trim($this->input->post('matricule'));

        if ($this->student->exists_matricule($matricule, $id)) {
            $this->session->set_flashdata('error', 'Matricule déjà utilisé !');
            redirect('students/edit/'.$id);
        }

        $data = [
            'matricule' => $matricule,
            'nom' => trim($this->input->post('nom')),
            'prenom' => trim($this->input->post('prenom')),
            'email' => trim($this->input->post('email')),
            'telephone' => trim($this->input->post('telephone')),
            'date_naissance' => $this->input->post('date_naissance') ?: null,
        ];

        $this->student->update($id, $data);
        $this->session->set_flashdata('success', 'Étudiant modifié avec Success');
        redirect('students');
    }

    public function delete($id)
    {
        $student = $this->student->find($id);
        if (!$student) show_404();

        $this->student->delete($id);
        $this->session->set_flashdata('success', 'Étudiant supprimé avec Success ');
        redirect('students');
    }
}
