<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/hostel/rooms') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Rooms</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <?php $isEdit = isset($room); ?>
      <form method="post" action="<?= $isEdit ? base_url("admin/hostel/rooms/edit/{$room['id']}") : base_url('admin/hostel/rooms/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label small fw-semibold">Room Number</label><input type="text" name="room_number" class="form-control form-control-sm" value="<?= old('room_number', $isEdit ? $room['room_number'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Floor</label><input type="number" name="floor" class="form-control form-control-sm" value="<?= old('floor', $isEdit ? $room['floor'] : '1') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Capacity</label><input type="number" name="capacity" class="form-control form-control-sm" value="<?= old('capacity', $isEdit ? $room['capacity'] : '2') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Rent per Month (₹)</label><input type="number" step="0.01" name="rent_per_month" class="form-control form-control-sm" value="<?= old('rent_per_month', $isEdit ? $room['rent_per_month'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select form-select-sm">
              <option value="available" <?= old('status', $isEdit ? $room['status'] : '') === 'available' ? 'selected' : '' ?>>Available</option>
              <option value="maintenance" <?= old('status', $isEdit ? $room['status'] : '') === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
              <option value="full" <?= old('status', $isEdit ? $room['status'] : '') === 'full' ? 'selected' : '' ?>>Full</option>
            </select>
          </div>
          <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"><?= old('description', $isEdit ? $room['description'] : '') ?></textarea></div>
        </div>
        <div class="mt-4"><button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Add' ?> Room</button>
        <a href="<?= base_url('admin/hostel/rooms') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a></div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>
