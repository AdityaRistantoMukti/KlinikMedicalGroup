<?php

namespace App\Livewire;

use App\Models\Certificate;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManageCertificates extends Component
{
    use WithFileUploads;

    public $certificates;
    public $title, $description, $image, $order;
    public $editingId = null;
    public $isEditing = false;
    public $showSuccessModal = false;

    public function mount()
    {
        $this->loadCertificates();
    }

    public function loadCertificates()
    {
        $this->certificates = Certificate::orderBy('order')->get();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditing = false;
    }

    public function edit($id)
    {
        $certificate = Certificate::find($id);
        $this->editingId = $id;
        $this->title = $certificate->title;
        $this->description = $certificate->description;
        $this->order = $certificate->order;
        $this->image = null;
        $this->isEditing = true;
        $this->dispatch('scroll-to-form');
    }

    public function save()
    {
        $this->validate([
            'title' => 'required',
            'order' => 'required|integer',
        ]);

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'order' => $this->order,
        ];

        if ($this->image) {
            $data['image_path'] = $this->image->store('assets/sertifikat', 'public');
        }

        if ($this->isEditing) {
            Certificate::find($this->editingId)->update($data);
        } else {
            Certificate::create($data);
        }

        $this->resetForm();
        $this->loadCertificates();
        $this->showSuccessModal = true;
    }

    public function delete($id)
    {
        Certificate::find($id)->delete();
        $this->loadCertificates();
        session()->flash('message', 'Sertifikat berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->title = '';
        $this->description = '';
        $this->order = 0;
        $this->image = null;
        $this->editingId = null;
        $this->isEditing = false;
        $this->showSuccessModal = false;
    }

    public function closeModal()
    {
        $this->showSuccessModal = false;
    }

    public function render()
    {
        return view('livewire.manage-certificates');
    }
}