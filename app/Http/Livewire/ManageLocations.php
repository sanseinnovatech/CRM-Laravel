<?php

namespace App\Http\Livewire;

use App\Models\Location;
use Livewire\Component;

class ManageLocations extends Component
{

    private $locations;

    public $search;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $location;

    public $confirmingLocationAdd;

    public $confirmLocationDeletion  = false;
    public $confirmingLocationDeletion = false;

    protected $rules = [
        "location.name" => "required|string|max:255",
        "location.address" => "required|string|max:255",
        "location.telephone_number" => "required|string|min_digits:10|max_digits:10",
        "location.status" => "required|boolean",
    ];
    public function render()
    {
        $this->locations = Location::when($this->search, function ($query) {
            $query->where('name', 'like', '%'.$this->search.'%');
        })->paginate(10);

        return view('livewire.manage-locations', [
            'locations' => $this->locations,
        ]);
    }

    public function confirmLocationEdit(Location $location) {
        $this->location = $location;
        $this->confirmingLocationAdd= true;
    }
    public function confirmLocationDeletion($locationId)
    {
        $this->location = Location::findOrFail($locationId); // Load the location object
        $this->confirmingLocationDeletion = true; // Set the modal state
    }

    public function deleteLocation()
    {
        if ($this->location) {
            $this->location->delete();
            $this->reset('location', 'confirmingLocationDeletion'); // Reset modal and location
            session()->flash('message', 'Location deleted successfully.');
        } else {
            session()->flash('error', 'Failed to delete location.');
        }
    }


    public function saveLocation() {
        $this->validate();

        if (isset($this->location->id)) {
            $this->location->save();
        } else {
            Location::create(
                [
                    'name' => $this->location['name'],
                    'address' => $this->location['address'],
                    'telephone_number' => $this->location['telephone_number'],
                    'status' => $this->location['status'],
                ]
            );
        }

        $this->confirmingLocationAdd = false;
        $this->location = null;
    }

    public function confirmLocationAdd() {
        $this->confirmingLocationAdd = true;
    }

}
