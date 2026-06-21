<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/library/books') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Books</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <?php $isEdit = isset($book); ?>
      <form method="post" action="<?= $isEdit ? base_url("admin/library/books/edit/{$book['id']}") : base_url('admin/library/books/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label small fw-semibold">Title</label><input type="text" name="title" class="form-control form-control-sm" value="<?= old('title', $isEdit ? $book['title'] : '') ?>"></div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Author</label><input type="text" name="author" class="form-control form-control-sm" value="<?= old('author', $isEdit ? $book['author'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">ISBN</label><input type="text" name="isbn" class="form-control form-control-sm" value="<?= old('isbn', $isEdit ? $book['isbn'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Publisher</label><input type="text" name="publisher" class="form-control form-control-sm" value="<?= old('publisher', $isEdit ? $book['publisher'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Edition</label><input type="text" name="edition" class="form-control form-control-sm" value="<?= old('edition', $isEdit ? $book['edition'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Category</label>
            <select name="category" class="form-select form-select-sm">
              <option value="">Select</option>
              <?php foreach (['Textbook','Reference','Journal','Magazine','Fiction','Non-Fiction','Research','General'] as $cat): ?>
              <option value="<?= $cat ?>" <?= old('category', $isEdit ? $book['category'] : '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2"><label class="form-label small fw-semibold">Quantity</label><input type="number" name="quantity" class="form-control form-control-sm" value="<?= old('quantity', $isEdit ? $book['quantity'] : '1') ?>"></div>
          <div class="col-md-2"><label class="form-label small fw-semibold">Shelf Location</label><input type="text" name="shelf_location" class="form-control form-control-sm" value="<?= old('shelf_location', $isEdit ? $book['shelf_location'] : '') ?>"></div>
        </div>
        <div class="mt-4">
          <button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Add' ?> Book</button>
          <a href="<?= base_url('admin/library/books') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>
