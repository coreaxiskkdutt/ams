<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\BookIssueModel;
use App\Models\UserModel;

class Library extends BaseController
{
    public function books()
    {
        $books = (new BookModel())->orderBy('title', 'ASC')->findAll();
        return view('admin/library/books', [
            'books' => $books,
            'title' => 'Manage Books',
        ]);
    }

    public function bookCreate()
    {
        $data['title'] = 'Add Book';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'title'          => 'required|min_length[2]|max_length[255]',
                'author'         => 'required|max_length[255]',
                'isbn'           => 'permit_empty|max_length[50]',
                'publisher'      => 'permit_empty|max_length[255]',
                'edition'        => 'permit_empty|max_length[50]',
                'category'       => 'permit_empty|max_length[100]',
                'quantity'       => 'required|integer|greater_than[0]',
                'shelf_location' => 'permit_empty|max_length[50]',
            ];

            if ($this->validate($rules)) {
                $qty = $this->request->getPost('quantity');
                (new BookModel())->save([
                    'title'          => $this->request->getPost('title'),
                    'author'         => $this->request->getPost('author'),
                    'isbn'           => $this->request->getPost('isbn'),
                    'publisher'      => $this->request->getPost('publisher'),
                    'edition'        => $this->request->getPost('edition'),
                    'category'       => $this->request->getPost('category'),
                    'quantity'       => $qty,
                    'available'      => $qty,
                    'shelf_location' => $this->request->getPost('shelf_location'),
                ]);

                return redirect()->to('/admin/library/books')->with('success', 'Book added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/library/book_form', $data);
    }

    public function bookEdit($id)
    {
        $model = new BookModel();
        $book = $model->find($id);
        if (!$book) {
            return redirect()->to('/admin/library/books')->with('error', 'Book not found');
        }

        $data['book'] = $book;
        $data['title'] = 'Edit Book';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'title'          => 'required|min_length[2]|max_length[255]',
                'author'         => 'required|max_length[255]',
                'isbn'           => 'permit_empty|max_length[50]',
                'publisher'      => 'permit_empty|max_length[255]',
                'edition'        => 'permit_empty|max_length[50]',
                'category'       => 'permit_empty|max_length[100]',
                'quantity'       => 'required|integer|greater_than[0]',
                'shelf_location' => 'permit_empty|max_length[50]',
            ];

            if ($this->validate($rules)) {
                $qty = $this->request->getPost('quantity');
                $issued = $book['quantity'] - $book['available'];
                $newAvailable = $qty - $issued;
                if ($newAvailable < 0) {
                    $newAvailable = 0;
                }

                $model->update($id, [
                    'title'          => $this->request->getPost('title'),
                    'author'         => $this->request->getPost('author'),
                    'isbn'           => $this->request->getPost('isbn'),
                    'publisher'      => $this->request->getPost('publisher'),
                    'edition'        => $this->request->getPost('edition'),
                    'category'       => $this->request->getPost('category'),
                    'quantity'       => $qty,
                    'available'      => $newAvailable,
                    'shelf_location' => $this->request->getPost('shelf_location'),
                ]);

                return redirect()->to('/admin/library/books')->with('success', 'Book updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/library/book_form', $data);
    }

    public function bookDelete($id)
    {
        $model = new BookModel();
        $book = $model->find($id);
        if (!$book) {
            return redirect()->to('/admin/library/books')->with('error', 'Book not found');
        }

        (new BookIssueModel())->where('book_id', $id)->delete();
        $model->delete($id);

        return redirect()->to('/admin/library/books')->with('success', 'Book deleted successfully');
    }

    public function issues()
    {
        $issues = (new BookIssueModel())
            ->select('book_issues.*, books.title as book_title, books.author, users.first_name, users.last_name, users.username')
            ->join('books', 'books.id = book_issues.book_id')
            ->join('users', 'users.id = book_issues.user_id')
            ->orderBy('book_issues.created_at', 'DESC')
            ->findAll();

        return view('admin/library/issues', [
            'issues' => $issues,
            'title'  => 'Book Issues',
        ]);
    }

    public function issueCreate()
    {
        $data['title'] = 'Issue Book';
        $data['books'] = (new BookModel())->where('available >', 0)->orderBy('title', 'ASC')->findAll();
        $data['users'] = (new UserModel())->whereIn('role', ['student', 'staff'])->orderBy('first_name', 'ASC')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'book_id'    => 'required|integer',
                'user_id'    => 'required|integer',
                'issue_date' => 'required|valid_date',
                'due_date'   => 'required|valid_date',
            ];

            if ($this->validate($rules)) {
                $bookModel = new BookModel();
                $book = $bookModel->find($this->request->getPost('book_id'));
                if ($book && $book['available'] > 0) {
                    (new BookIssueModel())->save([
                        'book_id'    => $this->request->getPost('book_id'),
                        'user_id'    => $this->request->getPost('user_id'),
                        'issue_date' => $this->request->getPost('issue_date'),
                        'due_date'   => $this->request->getPost('due_date'),
                        'status'     => 'issued',
                    ]);

                    $bookModel->update($book['id'], [
                        'available' => $book['available'] - 1,
                    ]);

                    return redirect()->to('/admin/library/issues')->with('success', 'Book issued successfully');
                }

                return redirect()->back()->withInput()->with('error', 'Book not available');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/library/issue_form', $data);
    }

    public function issueReturn($id)
    {
        $issueModel = new BookIssueModel();
        $issue = $issueModel->find($id);
        if (!$issue || $issue['status'] === 'returned') {
            return redirect()->to('/admin/library/issues')->with('error', 'Invalid issue record');
        }

        $data['issue'] = $issue;
        $data['title'] = 'Return Book';

        if ($this->request->getMethod() === 'POST') {
            $returnDate = $this->request->getPost('return_date') ?: date('Y-m-d');
            $fineAmount = $this->request->getPost('fine_amount') ?: 0;

            $issueModel->update($id, [
                'return_date' => $returnDate,
                'status'      => 'returned',
                'fine_amount' => $fineAmount,
            ]);

            $bookModel = new BookModel();
            $book = $bookModel->find($issue['book_id']);
            if ($book) {
                $bookModel->update($book['id'], [
                    'available' => $book['available'] + 1,
                ]);
            }

            return redirect()->to('/admin/library/issues')->with('success', 'Book returned successfully');
        }

        $issueModel2 = new BookIssueModel();
        $issueDetail = $issueModel2
            ->select('book_issues.*, books.title as book_title, books.author, users.first_name, users.last_name')
            ->join('books', 'books.id = book_issues.book_id')
            ->join('users', 'users.id = book_issues.user_id')
            ->where('book_issues.id', $id)
            ->first();

        $data['issue'] = $issueDetail;

        return view('admin/library/return_form', $data);
    }

    public function issueDelete($id)
    {
        $issueModel = new BookIssueModel();
        $issue = $issueModel->find($id);
        if (!$issue) {
            return redirect()->to('/admin/library/issues')->with('error', 'Issue record not found');
        }

        if ($issue['status'] === 'issued') {
            $bookModel = new BookModel();
            $book = $bookModel->find($issue['book_id']);
            if ($book) {
                $bookModel->update($book['id'], ['available' => $book['available'] + 1]);
            }
        }

        $issueModel->delete($id);
        return redirect()->to('/admin/library/issues')->with('success', 'Issue record deleted');
    }
}
