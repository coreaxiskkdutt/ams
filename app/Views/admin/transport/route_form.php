<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/transport/routes') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Routes</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <?php $isEdit = isset($route); ?>
      <form method="post" action="<?= $isEdit ? base_url("admin/transport/routes/edit/{$route['id']}") : base_url('admin/transport/routes/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label small fw-semibold">Route Name</label><input type="text" name="route_name" class="form-control form-control-sm" value="<?= old('route_name', $isEdit ? $route['route_name'] : '') ?>"></div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Vehicle Number</label><input type="text" name="vehicle_number" class="form-control form-control-sm" value="<?= old('vehicle_number', $isEdit ? $route['vehicle_number'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Driver Name</label><input type="text" name="driver_name" class="form-control form-control-sm" value="<?= old('driver_name', $isEdit ? $route['driver_name'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Driver Phone</label><input type="text" name="driver_phone" class="form-control form-control-sm" value="<?= old('driver_phone', $isEdit ? $route['driver_phone'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select form-select-sm">
              <option value="active" <?= old('status', $isEdit ? $route['status'] : '') === 'active' ? 'selected' : '' ?>>Active</option>
              <option value="inactive" <?= old('status', $isEdit ? $route['status'] : '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
          </div>
          <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"><?= old('description', $isEdit ? $route['description'] : '') ?></textarea></div>
        </div>
        <div class="mt-4"><button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Add' ?> Route</button>
        <a href="<?= base_url('admin/transport/routes') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a></div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>
