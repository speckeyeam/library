<?php

namespace App\Controllers;

use App\Models\BookModel;

class Books extends BaseController
{
    public function index()
    {
        $model = new BookModel();
        $data = [
            'books' => $model->findAll(),
        ];
        return view('books/index', $data);
    }

    public function create()
    {   
        return view('books/create');
    }

public function store()
{
    $model = new BookModel();

    $data = [
        'title' => $this->request->getPost('title'),
        'author' => $this->request->getPost('author'),
        'genre' => $this->request->getPost('genre'),
        'year' => $this->request->getPost('year'),
    ];

    $rules = [
        'title' => 'required',
        'author' => 'required',
        'year' => 'required|integer',
    ];

    if (! $this->validateData($data, $rules)) {
        return view('books/create', [
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $model->save([
        'title' => $this->request->getPost('title'),
        'author' => $this->request->getPost('author'),
        'genre' => $this->request->getPost('genre'),
        'year' => $this->request->getPost('year'),
    ]);

    return redirect()->to('/books')->with('success', 'Book successfully added.');
}

public function edit($id)
{
    $model = new BookModel();

    $book = $model->find($id);

    if (! $book) {
        return redirect()->to('/books')->with('error', 'Book not found.');
    }

    return view('books/edit', [
        'book' => $book,
    ]);
}

public function update($id)
{
    $model = new BookModel();

    $data = [
        'title' => $this->request->getPost('title'),
        'author' => $this->request->getPost('author'),
        'genre' => $this->request->getPost('genre'),
        'year' => $this->request->getPost('year'),
    ];

    $rules = [
        'title' => 'required',
        'author' => 'required',
        'year' => 'required|integer',
    ];

    if (! $this->validateData($data, $rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $model->update($id, $data);

    return redirect()->to('/books')->with('success', 'Book successfully updated.');
}

public function delete($id)
{
    $model = new BookModel();
    echo "deleted";
    $book = $model->find($id);
    if (! $book) {
        return redirect()->to('/books')->with('error', 'Book not found.');
    }

    $model->delete($id);

    return redirect()->to('/books')->with('success', 'Book successfully deleted.');
}
}