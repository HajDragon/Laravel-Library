<?php

namespace App\Livewire;
use Livewire\Component;
use App\Models\Book as BookModel;
use Illuminate\Support\Facades\Storage; 

class Book extends Component
{
     public function render()
    {
        return view('livewire.book', 
            ['books' => BookModel::all()
            ]);
    }
}
