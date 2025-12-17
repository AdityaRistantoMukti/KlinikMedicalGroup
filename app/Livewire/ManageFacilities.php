<?php

namespace App\Livewire;

use App\Models\Facility;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManageFacilities extends Component
{
    use WithFileUploads;

    public $facilities;
    public $title, $description, $image, $order;
    public $editingId = null;
    public $isEditing = false;
    public $showSuccessModal = false;

    public function mount()
    {
        $this->loadFacilities();
    }

    public function loadFacilities()
    {
        $this->facilities = Facility::orderBy('order')->get();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditing = false;
    }

    public function edit($id)
    {
        $facility = Facility::find($id);
        $this->editingId = $id;
        $this->title = $facility->title;
        $this->description = $facility->description;
        $this->order = $facility->order;
        $this->image = null;
        $this->isEditing = true;
        $this->dispatch('scroll-to-form');
    }

    public function save()
    {
        $this->validate([
            'title' => 'required',
            'description' => 'required',
            'order' => 'required|integer',
        ]);

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'order' => $this->order,
        ];

        if ($this->image) {
            $data['image_path'] = $this->image->store('assets/fasilitas', 'public');
        }

        if ($this->isEditing) {
            Facility::find($this->editingId)->update($data);
        } else {
            Facility::create($data);
        }

        $this->resetForm();
        $this->loadFacilities();
        $this->showSuccessModal = true;
    }

    public function delete($id)
    {
        Facility::find($id)->delete();
        $this->loadFacilities();
        session()->flash('message', 'Fasilitas berhasil dihapus.');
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
        return view('livewire.manage-facilities');
    }
}