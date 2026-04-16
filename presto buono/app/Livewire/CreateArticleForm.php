<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;
use App\Models\Category;

class CreateArticleForm extends Component
{
    public $title;
    public $description;
    public $price;
    public $category_id;

    protected $rules = [
        'title' => 'required|min:3',
        'description' => 'required|min:5',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
    ];

    public function store()
    {
        $this->validate();

        Article::create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'user_id' => auth()->id(),
        ]);

        session()->flash('success', 'Annuncio creato con successo!');

        $this->reset();
    }

    public function render()
    {
        return view('livewire.create-article-form', [
            'categories' => Category::all()
        ]);
    }
}